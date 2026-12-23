<?php

namespace App\Http\Controllers;

use App\Models\Auteur;
use App\Models\Genre;
use App\Models\Livre;
use App\Models\LivreDepose;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $query = Livre::with(['auteurs', 'genres', 'livreImporte', 'livreDepose'])
            ->where(function ($q) {
                $q->whereDoesntHave('livreDepose')
                    ->orWhereHas('livreDepose', function ($sub) {
                        $sub->where('statut_depot', 'accepte');
                    });
            });

        // Filtre recherche (titre ou résumé)
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->where(function ($q) use ($search) {
                $q->where('titre', 'like', "%{$search}%")
                    ->orWhere('resume', 'like', "%{$search}%");
            });
        }

        // Filtre genre
        if ($request->filled('genre') && (int) $request->input('genre') > 0) {
            $genreId = (int) $request->input('genre');
            $query->whereHas('genres', function ($q) use ($genreId) {
                $q->where('GENRE.id_genre', $genreId);
            });
        }

        // Filtre langue
        if ($request->filled('langue')) {
            $query->where('langue', $request->input('langue'));
        }

        // Filtre "Mes genres préférés"
        if ($request->boolean('preferences') && auth()->check()) {
            $prefIds = auth()->user()->genresChoisis()->pluck('GENRE.id_genre');
            $query->whereHas('genres', function ($q) use ($prefIds) {
                $q->whereIn('GENRE.id_genre', $prefIds);
            });
        }

        $livres = $query->orderByDesc('date_ajout')->paginate(12)->withQueryString();
        $genres = Genre::visibles()->orderBy('libelle')->get();

        return view('livres.index', compact('livres', 'genres'));
    }

    public function create(): View
    {
        $genres = Genre::visibles()->orderBy('libelle')->get();
        $auteurs = Auteur::all();

        return view('livres.create', compact('genres', 'auteurs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->administrateur()->exists()) {
            return back()->withErrors(['depot' => 'Un administrateur ne peut pas déposer de livre.']);
        }

        $data = $request->validate([
            'titre' => ['required', 'string', 'max:255'],
            'resume' => ['nullable', 'string'],
            'langue' => ['nullable', 'string', 'max:50'],
            'annee_publication' => ['nullable', 'integer', 'min:1000', 'max:' . date('Y')],
            'fichier_pdf' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'genres' => ['nullable', 'array'],
            'genres.*' => ['integer', 'exists:GENRE,id_genre'],
            'nouveau_genre' => ['nullable', 'string', 'max:100'],
            'utiliser_mon_nom' => ['nullable', 'boolean'],
            'auteur_libre' => ['nullable', 'string', 'max:150'],
        ]);

        $genresIds = $data['genres'] ?? [];
        if (!empty($data['nouveau_genre'])) {
            $genre = Genre::firstOrCreate(['libelle' => trim($data['nouveau_genre'])]);
            $genresIds[] = $genre->id_genre;
        }

        if (empty($genresIds)) {
            return back()
                ->withErrors(['genres' => 'Choisissez au moins un genre ou saisissez un nouveau genre.'])
                ->withInput();
        }

        $auteursIds = [];
        if ($request->boolean('utiliser_mon_nom')) {
            $moi = Auteur::firstOrCreate(
                ['id_user' => $user->id_user],
                ['nom' => trim($user->prenom . ' ' . $user->nom)]
            );
            $auteursIds[] = $moi->id_auteur;
        }

        if (!empty($data['auteur_libre'])) {
            $nomAutre = trim($data['auteur_libre']);
            $autre = Auteur::firstOrCreate(
                ['nom' => $nomAutre, 'id_user' => null],
                ['nom' => $nomAutre, 'id_user' => null]
            );
            $auteursIds[] = $autre->id_auteur;
        }

        if (empty($auteursIds)) {
            return back()
                ->withErrors(['auteur_libre' => 'Cochez votre nom ou saisissez un nom d’auteur.'])
                ->withInput();
        }

        // Stockage dans storage/app/public/... (pense à lancer : php artisan storage:link)
        $pdfPath = $request->file('fichier_pdf')->store('livres/pdf', 'public');
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('livres/covers', 'public');
        }

        $livre = Livre::create([
            'titre' => $data['titre'],
            'resume' => $data['resume'] ?? null,
            'langue' => $data['langue'] ?? 'fr',
            'annee_publication' => $data['annee_publication'] ?? null,
            'format' => 'PDF',
            'fichier_url' => asset('storage/' . $pdfPath),
            'date_ajout' => now(),
        ]);

        LivreDepose::create([
            'id_livre' => $livre->id_livre,
            'cover_url' => $coverPath, // ex. "livres/covers/abc123.jpg"
            'date_depot' => now(),
            'statut_depot' => 'en_attente',
            'id_deposant' => $user->id_user,
        ]);

        $livre->genres()->sync(array_unique($genresIds));
        $livre->auteurs()->sync(array_unique($auteursIds));

        return redirect()->route('livres.index')
            ->with('successMsg', 'Livre déposé avec son PDF. Il sera visible après validation.');
    }
  public function destroyDepot(Request $request, int $id): RedirectResponse
{
    $user = $request->user();

    $depot = LivreDepose::with('livre')
        ->where('id_livre', $id)
        ->where('id_deposant', $user->id_user)
        ->firstOrFail();

    DB::transaction(function () use ($depot) {
        $livre = $depot->livre;

        if (!empty($depot->cover_url)) {
            $coverPath = parse_url($depot->cover_url, PHP_URL_PATH) ?: $depot->cover_url;
            $coverRel = ltrim(preg_replace('#^/?storage/#', '', $coverPath), '/');
            Storage::disk('public')->delete($coverRel);
        }

        if (!empty($livre?->fichier_url)) {
            $pdfPath = parse_url($livre->fichier_url, PHP_URL_PATH) ?: $livre->fichier_url;
            $pdfRel = ltrim(preg_replace('#^/?storage/#', '', $pdfPath), '/');
            Storage::disk('public')->delete($pdfRel);
        }

        if ($livre) {
            $livre->genres()->detach();
            $livre->auteurs()->detach();
            $livre->delete();
        } else {
            $depot->delete();
        }
    });

    return redirect()
        ->route('livres.index')
        ->with('successMsg', 'Votre dépôt a bien été retiré.');
}
    public function show($id): View
    {
        $livre = Livre::with(['genres', 'auteurs', 'livreImporte', 'livreDepose'])->findOrFail($id);

        $estFavori = false;
        $statutLecture = null;

        if (Auth::check()) {
            $idUser = Auth::user()->id_user;

            DB::table('CONSULTER')->updateOrInsert(
                ['id_user' => $idUser, 'id_livre' => $livre->id_livre],
                ['date_consult' => now()]
            );

            $estFavori = DB::table('FAVORISER')
                ->where('id_user', $idUser)
                ->where('id_livre', $livre->id_livre)
                ->exists();

            $statutLecture = DB::table('LIRE')
                ->where('id_user', $idUser)
                ->where('id_livre', $livre->id_livre)
                ->value('statut_lecture');
        }

        return view('livres.show', compact('livre', 'estFavori', 'statutLecture'));
    }

    // Autorise l'administrateur ou le lecteur qui a déposé le livre
    private function autoriserModification(Livre $livre): void
    {
        $user = auth()->user();
        $estDeposant = $livre->livreDepose
            && (int) $livre->livreDepose->id_deposant === (int) $user->id_user;

        abort_unless($estDeposant || $user->administrateur()->exists(), 403);
    }

    public function edit($id): View
    {
        $livre = Livre::with(['genres', 'auteurs', 'livreDepose'])->findOrFail($id);
        $this->autoriserModification($livre);
        $livreGenreIds = $livre->genres->pluck('id_genre')->all();

        $genres = Genre::visibles()
            ->when(!empty($livreGenreIds), function ($q) use ($livreGenreIds) {
                $q->orWhereIn('id_genre', $livreGenreIds);
            })
            ->orderBy('libelle')
            ->get();

        $auteurs = Auteur::all();

        return view('livres.edit', compact('livre', 'genres', 'auteurs'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $livre = Livre::with('livreDepose')->findOrFail($id);
        $this->autoriserModification($livre);
        $isAdmin = $request->user()->administrateur()->exists();

        $regles = [
            'titre' => 'required|string|max:255',
            'resume' => 'nullable|string',
            'langue' => 'nullable|string|max:50',
            'annee_publication' => 'nullable|integer|min:1000|max:' . date('Y'),
            'genres' => 'nullable|array',
            'genres.*' => 'integer|exists:GENRE,id_genre',
            'auteurs' => 'nullable|array',
            'auteurs.*' => 'integer|exists:AUTEUR,id_auteur',
        ];

        // Seul l'administrateur peut changer le format et l'adresse du fichier
        if ($isAdmin) {
            $regles['format'] = 'nullable|string|max:50';
            $regles['fichier_url'] = 'nullable|string|max:255';
        }

        // La couverture ne concerne que les livres déposés
        if ($livre->livreDepose) {
            $regles['cover'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
        }

        $data = $request->validate($regles);

        $ancienneCover = $livre->livreDepose?->cover_url;
        $nouvelleCover = $request->hasFile('cover') && $livre->livreDepose
            ? $request->file('cover')->store('livres/covers', 'public')
            : null;

        DB::transaction(function () use ($livre, $data, $request, $isAdmin, $nouvelleCover) {
            $livre->update(collect($data)->except(['genres', 'auteurs', 'cover'])->all());
            $livre->genres()->sync($request->input('genres', []));
            $livre->auteurs()->sync($request->input('auteurs', []));

            if ($nouvelleCover) {
                $livre->livreDepose->update(['cover_url' => $nouvelleCover]);
            }

            // Une modification par le déposant repasse par la modération
            if (! $isAdmin) {
                $livre->livreDepose->update([
                    'statut_depot' => 'en_attente',
                    'id_moderateur' => null,
                    'date_decision' => null,
                    'motif_refus' => null,
                ]);
            }
        });

        // Supprime l'ancienne image une fois la nouvelle enregistrée
        if ($nouvelleCover && $ancienneCover) {
            $chemin = parse_url($ancienneCover, PHP_URL_PATH) ?: $ancienneCover;
            Storage::disk('public')->delete(ltrim(preg_replace('#^/?storage/#', '', $chemin), '/'));
        }

        $message = $isAdmin
            ? 'Livre mis à jour avec succès.'
            : 'Livre mis à jour. Il sera de nouveau visible après validation.';

        return redirect()->route('livres.show', $livre->id_livre)->with('successMsg', $message);
    }

    public function destroy($id): RedirectResponse
    {
        $livre = Livre::findOrFail($id);
        $livre->genres()->detach();
        $livre->auteurs()->detach();
        $livre->delete();

        return redirect()->route('livres.index')->with('successMsg', 'Livre supprimé avec succès');
    }
}