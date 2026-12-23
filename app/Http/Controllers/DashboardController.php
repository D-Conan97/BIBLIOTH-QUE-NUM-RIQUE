<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $idUser = $user->id_user;
        $isAdmin = $user->administrateur()->exists();

        if ($isAdmin) {
            $stats = [
                'total_livres' => DB::table('LIVRE')->count(),
                'livres_importes' => DB::table('LIVRE_IMPORTE')->count(),
                'depots_en_attente' => DB::table('LIVRE_DEPOSE')->where('statut_depot', 'en_attente')->count(),
                'total_utilisateurs' => DB::table('UTILISATEUR')->count(),
            ];

            $depotsRecents = DB::table('LIVRE_DEPOSE')
                ->join('LIVRE', 'LIVRE_DEPOSE.id_livre', '=', 'LIVRE.id_livre')
                ->join('UTILISATEUR', 'LIVRE_DEPOSE.id_deposant', '=', 'UTILISATEUR.id_user')
                ->select(
                    'LIVRE.id_livre',
                    'LIVRE.titre',
                    'LIVRE_DEPOSE.statut_depot',
                    'LIVRE_DEPOSE.date_depot',
                    'UTILISATEUR.prenom',
                    'UTILISATEUR.nom'
                )
                ->orderByDesc('LIVRE_DEPOSE.date_depot')
                ->limit(8)
                ->get();

            return view('dashboard.index', [
                'isAdmin' => true,
                'stats' => $stats,
                'depotsRecents' => $depotsRecents,
            ]);
        }

        $stats = [
            'a_lire' => DB::table('LIRE')->where('id_user', $idUser)->where('statut_lecture', 'a_lire')->count(),
            'en_cours' => DB::table('LIRE')->where('id_user', $idUser)->where('statut_lecture', 'en_cours')->count(),
            'lu' => DB::table('LIRE')->where('id_user', $idUser)->where('statut_lecture', 'lu')->count(),
            'favoris' => DB::table('FAVORISER')->where('id_user', $idUser)->count(),
            'recommandations' => DB::table('RECOMMANDER')->where('id_user', $idUser)->count(),
            'mes_depots' => DB::table('LIVRE_DEPOSE')->where('id_deposant', $idUser)->count(),
        ];

        $mesDepots = DB::table('LIVRE_DEPOSE')
            ->join('LIVRE', 'LIVRE_DEPOSE.id_livre', '=', 'LIVRE.id_livre')
            ->where('LIVRE_DEPOSE.id_deposant', $idUser)
            ->select('LIVRE.id_livre', 'LIVRE.titre', 'LIVRE_DEPOSE.statut_depot', 'LIVRE_DEPOSE.date_depot', 'LIVRE_DEPOSE.motif_refus')
            ->orderByDesc('LIVRE_DEPOSE.date_depot')
            ->limit(6)
            ->get();

        return view('dashboard.index', [
            'isAdmin' => false,
            'stats' => $stats,
            'mesDepots' => $mesDepots,
        ]);
    }
}