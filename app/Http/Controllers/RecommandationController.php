<?php

namespace App\Http\Controllers;

use App\Models\Critere;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecommandationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $idUser = $user->id_user;

        // Crée les 2 critères automatiquement s'ils n'existent pas encore dans CRITERE
        $critereAuteur = Critere::firstOrCreate(
            ['type_critere' => 'auteur'],
            ['libelle' => 'Auteurs lus ou mis en favoris']
        );
        $critereGenre = Critere::firstOrCreate(
            ['type_critere' => 'genre'],
            ['libelle' => 'Genres choisis, lus ou mis en favoris']
        );

        // 1. Livres déjà dans la liste de lecture (LIRE) à exclure (RG13 / X1)
        $livresDansListe = DB::table('LIRE')
            ->where('id_user', $idUser)
            ->pluck('id_livre')
            ->all();

        // 2. Livres lus ou mis en favoris pour identifier les auteurs et genres appréciés
        $livresAimes = array_unique(array_merge(
            $livresDansListe,
            DB::table('FAVORISER')->where('id_user', $idUser)->pluck('id_livre')->all()
        ));

        // 3. Auteurs appréciés
        $auteursAimes = empty($livresAimes)
            ? []
            : DB::table('ECRIRE')->whereIn('id_livre', $livresAimes)->pluck('id_auteur')->unique()->all();

        // 4. Genres appréciés (CHOISIR + genres des livres lus/favoris)
        $genresChoisis = DB::table('CHOISIR')->where('id_user', $idUser)->pluck('id_genre')->all();
        $genresDesLivres = empty($livresAimes)
            ? []
            : DB::table('CLASSER')->whereIn('id_livre', $livresAimes)->pluck('id_genre')->all();
        $genresAimes = array_unique(array_merge($genresChoisis, $genresDesLivres));

        // 5. Livres candidats (importés ou déposés acceptés, hors liste de lecture)
        $candidatsQuery = Livre::with(['auteurs', 'genres'])
            ->where(function ($query) {
                $query->whereHas('livreImporte')
                    ->orWhereHas('livreDepose', function ($q) {
                        $q->where('statut_depot', 'accepte');
                    });
            });

        if (!empty($livresDansListe)) {
            $candidatsQuery->whereNotIn('id_livre', $livresDansListe);
        }

        $candidats = $candidatsQuery->get();

        // 6. Préparation des recommandations (CIF : 1 seul critère par livre)
        $now = now();
        $rowsToInsert = [];

        foreach ($candidats as $livre) {
            $matchAuteur = $livre->auteurs->pluck('id_auteur')->intersect($auteursAimes)->count();
            $matchGenre = $livre->genres->pluck('id_genre')->intersect($genresAimes)->count();

            if ($matchAuteur > 0) {
                $rowsToInsert[] = [
                    'id_user' => $idUser,
                    'id_livre' => $livre->id_livre,
                    'id_critere' => $critereAuteur->id_critere,
                    'score' => $matchAuteur * 10,
                    'date_reco' => $now,
                ];
            } elseif ($matchGenre > 0) {
                $rowsToInsert[] = [
                    'id_user' => $idUser,
                    'id_livre' => $livre->id_livre,
                    'id_critere' => $critereGenre->id_critere,
                    'score' => $matchGenre * 5,
                    'date_reco' => $now,
                ];
            }
        }

        DB::transaction(function () use ($idUser, $rowsToInsert) {
            DB::table('RECOMMANDER')->where('id_user', $idUser)->delete();

            foreach (array_chunk($rowsToInsert, 500) as $chunk) {
                DB::table('RECOMMANDER')->insert($chunk);
            }
        });

        // 7. Récupération des recommandations triées par score + métadonnées (couverture, auteurs, genres)
        $rows = DB::table('RECOMMANDER')
            ->join('LIVRE', 'RECOMMANDER.id_livre', '=', 'LIVRE.id_livre')
            ->leftJoin('LIVRE_IMPORTE', 'LIVRE.id_livre', '=', 'LIVRE_IMPORTE.id_livre')
            ->join('CRITERE', 'RECOMMANDER.id_critere', '=', 'CRITERE.id_critere')
            ->where('RECOMMANDER.id_user', $idUser)
            ->select(
                'LIVRE.*',
                'LIVRE_IMPORTE.id_archive',
                'CRITERE.type_critere',
                'CRITERE.libelle as critere_libelle',
                'RECOMMANDER.score'
            )
            ->orderByDesc('RECOMMANDER.score')
            ->get();

        $livreIds = $rows->pluck('id_livre')->all();

        $auteursParLivre = empty($livreIds)
            ? collect()
            : DB::table('ECRIRE')
                ->join('AUTEUR', 'ECRIRE.id_auteur', '=', 'AUTEUR.id_auteur')
                ->whereIn('ECRIRE.id_livre', $livreIds)
                ->select('ECRIRE.id_livre', 'AUTEUR.nom')
                ->get()
                ->groupBy('id_livre');

        $genresParLivre = empty($livreIds)
            ? collect()
            : DB::table('CLASSER')
                ->join('GENRE', 'CLASSER.id_genre', '=', 'GENRE.id_genre')
                ->whereIn('CLASSER.id_livre', $livreIds)
                ->select('CLASSER.id_livre', 'GENRE.libelle')
                ->get()
                ->groupBy('id_livre');

        $recommandations = $rows->map(function ($row) use ($auteursParLivre, $genresParLivre) {
            $row->auteurs_noms = ($auteursParLivre[$row->id_livre] ?? collect())->pluck('nom')->all();
            $row->genres_labels = ($genresParLivre[$row->id_livre] ?? collect())->pluck('libelle')->all();

            return $row;
        });

        return view('recommandations.index', compact('recommandations'));
    }
}