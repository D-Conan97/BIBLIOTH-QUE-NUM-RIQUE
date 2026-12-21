<?php

namespace App\Http\Controllers;

use App\Models\LivreDepose;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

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

    public function accepter(Request $request, int $id): RedirectResponse
    {
        $this->checkAdmin($request);

        $depot = LivreDepose::findOrFail($id);
        $depot->update([
            'statut_depot' => 'accepte',
            'id_moderateur' => $request->user()->id_user,
            'date_decision' => now(),
            'motif_refus' => null,
        ]);

        return back()->with('successMsg', 'Livre accepté et publié dans le catalogue.');
    }

    public function refuser(Request $request, int $id): RedirectResponse
    {
        $this->checkAdmin($request);

        $request->validate([
            'motif_refus' => ['required', 'string', 'max:500'],
        ]);

        $depot = LivreDepose::findOrFail($id);
        $depot->update([
            'statut_depot' => 'refuse',
            'id_moderateur' => $request->user()->id_user,
            'date_decision' => now(),
            'motif_refus' => $request->input('motif_refus'),
        ]);

        return back()->with('successMsg', 'Livre refusé avec motif enregistré.');
    }
}