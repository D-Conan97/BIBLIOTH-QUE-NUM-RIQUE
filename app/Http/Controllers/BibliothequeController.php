<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BibliothequeController extends Controller
{
    // Affiche la liste de lecture (LIRE) et les favoris (FAVORISER)
    public function index(Request $request): View
    {
        $idUser = $request->user()->id_user;

            $listeLecture = DB::table('LIRE')
        ->join('LIVRE', 'LIRE.id_livre', '=', 'LIVRE.id_livre')
        ->leftJoin('LIVRE_IMPORTE', 'LIVRE.id_livre', '=', 'LIVRE_IMPORTE.id_livre')
        ->leftJoin('LIVRE_DEPOSE', 'LIVRE.id_livre', '=', 'LIVRE_DEPOSE.id_livre')
        ->where('LIRE.id_user', $idUser)
        ->select('LIVRE.*', 'LIRE.statut_lecture', 'LIVRE_IMPORTE.id_archive', 'LIVRE_DEPOSE.cover_url')
        ->get();

    $favoris = DB::table('FAVORISER')
        ->join('LIVRE', 'FAVORISER.id_livre', '=', 'LIVRE.id_livre')
        ->leftJoin('LIVRE_IMPORTE', 'LIVRE.id_livre', '=', 'LIVRE_IMPORTE.id_livre')
        ->leftJoin('LIVRE_DEPOSE', 'LIVRE.id_livre', '=', 'LIVRE_DEPOSE.id_livre')
        ->where('FAVORISER.id_user', $idUser)
        ->select('LIVRE.*', 'FAVORISER.date_fav', 'LIVRE_IMPORTE.id_archive', 'LIVRE_DEPOSE.cover_url')
        ->orderByDesc('FAVORISER.date_fav')
        ->get();
        return view('bibliotheque.index', compact('listeLecture', 'favoris'));
    }

    // Garantit la contrainte d'inclusion (I1, I2, I3) : le livre doit être dans CONSULTER
    private function ensureConsulted(int $idUser, int $idLivre): void
    {
        DB::table('CONSULTER')->updateOrInsert(
            ['id_user' => $idUser, 'id_livre' => $idLivre],
            ['date_consult' => now()]
        );
    }

    // Ajouter ou retirer des favoris (FAVORISER)
    public function toggleFavori(Request $request, int $id): RedirectResponse
    {
        $idUser = $request->user()->id_user;
        Livre::findOrFail($id);

        $exists = DB::table('FAVORISER')
            ->where('id_user', $idUser)
            ->where('id_livre', $id)
            ->exists();

        if ($exists) {
            DB::table('FAVORISER')
                ->where('id_user', $idUser)
                ->where('id_livre', $id)
                ->delete();

            return back()->with('successMsg', 'Livre retiré des favoris.');
        }

        DB::transaction(function () use ($idUser, $id) {
            $this->ensureConsulted($idUser, $id);

            DB::table('FAVORISER')->insert([
                'id_user' => $idUser,
                'id_livre' => $id,
                'date_fav' => now(),
            ]);
        });

        return back()->with('successMsg', 'Livre ajouté aux favoris.');
    }

    // Ajouter / modifier le statut de lecture (LIRE) + contrainte X1 (supprime de RECOMMANDER)
    public function setStatutLecture(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'statut_lecture' => ['required', 'in:a_lire,en_cours,lu'],
        ]);

        $idUser = $request->user()->id_user;
        Livre::findOrFail($id);

        DB::transaction(function () use ($request, $idUser, $id) {
            $this->ensureConsulted($idUser, $id);

            DB::table('LIRE')->updateOrInsert(
                ['id_user' => $idUser, 'id_livre' => $id],
                ['statut_lecture' => $request->input('statut_lecture')]
            );

            // Règle X1 / RG13 : un livre dans la liste de lecture n'est plus recommandé
            DB::table('RECOMMANDER')
                ->where('id_user', $idUser)
                ->where('id_livre', $id)
                ->delete();
        });

        return back()->with('successMsg', 'Statut de lecture mis à jour.');
    }
public function removeLecture(Request $request, int $id): RedirectResponse
{
    DB::table('LIRE')
        ->where('id_user', $request->user()->id_user)
        ->where('id_livre', $id)
        ->delete();

    return back()->with('successMsg', 'Livre retiré de votre liste de lecture.');
}

public function removeFavori(Request $request, int $id): RedirectResponse
{
    DB::table('FAVORISER')
        ->where('id_user', $request->user()->id_user)
        ->where('id_livre', $id)
        ->delete();

    return back()->with('successMsg', 'Livre retiré des favoris.');
}
    // Enregistrer la dernière date de téléchargement (TELECHARGER - RG11)
    public function telecharger(Request $request, int $id): RedirectResponse
    {
        $idUser = $request->user()->id_user;
        $livre = Livre::findOrFail($id);

        DB::transaction(function () use ($idUser, $id) {
            $this->ensureConsulted($idUser, $id);

            DB::table('TELECHARGER')->updateOrInsert(
                ['id_user' => $idUser, 'id_livre' => $id],
                ['date_telech' => now()]
            );
        });

        if ($livre->fichier_url) {
            return redirect()->away($livre->fichier_url);
        }

        return back()->with('successMsg', 'Téléchargement enregistré.');
    }
}