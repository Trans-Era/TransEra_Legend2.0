<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tableau de bord (protégé par le middleware "auth" dans routes/web.php).
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.home.index', [
            'lastReservation' => $user->getLastReservation(),
            'penultimateReservation' => $user->getPenultimateReservation(),
        ]);
    }
}
