<?php

namespace App\Http\Controllers;

use App\Models\JenisHafalan;
use App\Models\Pembina;
use App\Models\Santri;
use App\Models\Setoran;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = Auth::user();

        $stats = [
            'users' => User::count(),
            'santri' => Santri::count(),
            'pembina' => Pembina::count(),
            'setoran' => Setoran::count(),
            'jenis_hafalan' => JenisHafalan::count(),
        ];

        $baseQuery = Setoran::with(['santri.user', 'pembina.user', 'jenisHafalan'])->latest('tanggal')->latest();

        if ($user->isSantri() && $user->santri) {
            $baseQuery->where('santri_id', $user->santri->id);
        }

        $recentSetoran = $baseQuery->take(6)->get();

        return view('dashboard', [
            'stats' => $stats,
            'recentSetoran' => $recentSetoran,
            'user' => $user,
        ]);
    }
}
