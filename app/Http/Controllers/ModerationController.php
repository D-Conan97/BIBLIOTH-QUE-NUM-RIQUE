<?php

namespace App\Http\Controllers;

use App\Models\LivreDepose;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ModerationController extends Controller
{
    private function checkAdmin(Request $request): void
    {
        if (!$request->user() || !$request->user()->administrateur()->exists()) {
            abort(403, 'Accès réservé aux administrateurs.');
        }
    }

    public function index(Request $request): View
    {
        $this->checkAdmin($request);

        $depots = LivreDepose::with(['livre.genres', 'livre.auteurs', 'deposant'])
            ->where('statut_depot', 'en_attente')
            ->orderBy('date_depot')
            ->get();

        return view('moderation.index', compact('depots'));
    }
    public function show(int $id): View
    {
        $depot = LivreDepose::with(['livre.auteurs', 'livre.genres', 'deposant'])
            ->where('id_livre', $id)
            ->firstOrFail();

        return view('moderation.show', compact('depot'));
        }

      
public function voirPdf(int $id): BinaryFileResponse
{
    $depot = LivreDepose::with('livre')
        ->where('id_livre', $id)
        ->firstOrFail();

    $fichierUrl = $depot->livre?->fichier_url;
    abort_unless($fichierUrl, 404, 'Fichier introuvable.');

    $path = parse_url($fichierUrl, PHP_URL_PATH) ?: $fichierUrl;
    $cheminRelatif = ltrim(preg_replace('#^/?storage/#', '', $path), '/');
    
    abort_unless(Storage::disk('public')->exists($cheminRelatif), 404, 'Fichier PDF absent sur le disque.');

    return response()->file(Storage::disk('public')->path($cheminRelatif), [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="'.basename($cheminRelatif).'"',
    ]);
}

   
   public function accepter(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $this->checkAdmin($request);
        $depot = LivreDepose::where('id_livre', $id)->firstOrFail();

        DB::transaction(function () use ($request, $depot) {
            $depot->update([
                'statut_depot' => 'accepte',
                'id_moderateur' => $request->user()?->id_user,
                'date_decision' => now(),
                'motif_refus' => null,
            ]);
        });

        $message = 'Le livre déposé a été accepté et publié.';

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => $message,
                'redirect' => route('moderation.index'),
            ]);
        }

        return redirect()
            ->route('moderation.index')
            ->with('successMsg', $message);
    }

    public function refuser(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'motif_refus' => ['required', 'string', 'max:1000'],
        ], [
            'motif_refus.required' => 'Le motif de refus est obligatoire.',
        ]);

        $this->checkAdmin($request);
        $depot = LivreDepose::where('id_livre', $id)->firstOrFail();

        DB::transaction(function () use ($request, $depot, $validated) {
            $depot->update([
                'statut_depot' => 'refuse',
                'id_moderateur' => $request->user()?->id_user,
                'date_decision' => now(),
                'motif_refus' => trim($validated['motif_refus']),
            ]);
        });

        $message = 'Le livre déposé a été refusé.';

        if ($request->expectsJson()) {
            return response()->json([
                'status' => 'ok',
                'message' => $message,
                'redirect' => route('moderation.index'),
            ]);
        }

        return redirect()
            ->route('moderation.index')
            ->with('successMsg', $message);
    }
}