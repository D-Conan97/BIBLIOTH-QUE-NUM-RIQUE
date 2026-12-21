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
use Illuminate\View\View;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $query = Livre::with(['auteurs', 'genres', 'livreImporte'])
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
        $coverUrl = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('livres/covers', 'public');
            $coverUrl = asset('storage/' . $coverPath);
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
            'date_depot' => now(),
            'statut_depot' => 'en_attente',
            'id_deposant' => $user->id_user,
        ]);

        $livre->genres()->sync(array_unique($genresIds));
        $livre->auteurs()->sync(array_unique($auteursIds));

        // Si tu veux afficher la couverture déposée dans les vues sans toucher au SQL :
        // garde $coverUrl en session ou ajoute une colonne cover_url sur LIVRE si tu peux modifier la BDD.
        if ($coverUrl) {
            session()->flash('last_cover_url', $coverUrl);
        }

        return redirect()->route('livres.index')
            ->with('successMsg', 'Livre déposé avec son PDF. Il sera visible après validation.');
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

    public function edit($id): View
    {
        $livre = Livre::with(['genres', 'auteurs'])->findOrFail($id);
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
        $livre = Livre::findOrFail($id);

        $request->validate([
            'titre' => 'required|string|max:255',
            'resume' => 'nullable|string',
            'langue' => 'nullable|string|max:50',
            'annee_publication' => 'nullable|integer',
            'format' => 'nullable|string|max:50',
            'fichier_url' => 'nullable|string|max:255',
        ]);

        $livre->update([
            'titre' => $request->input('titre'),
            'resume' => $request->input('resume'),
            'langue' => $request->input('langue'),
            'annee_publication' => $request->input('annee_publication'),
            'format' => $request->input('format'),
            'fichier_url' => $request->input('fichier_url'),
        ]);

        $livre->genres()->sync($request->input('genres', []));
        $livre->auteurs()->sync($request->input('auteurs', []));

        return redirect()->route('livres.index')->with('successMsg', 'Livre mis à jour avec succès');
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