<?php

namespace App\Http\Controllers;

use App\Models\Barkel;
use App\Models\Barmas;
use App\Models\Data;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $todayBarang = Data::whereDate('created_at', Carbon::today())->count();
        $totalBarang = Data::count();
        $todayBarmas = Barmas::whereDate('created_at', Carbon::today())->count();
        $totalBarmas = Barmas::count();
        $todayBarkel = Barkel::whereDate('created_at', Carbon::today())->count();
        $totalBarkel = Barkel::count();
        $barangStokMin = Data::whereColumn('stok', '<=', 'stok_min')->get();
        $dataBrg = Data::all();
        $user = Auth::user();
        return view ('admin.dashboard', compact(
            'user',
            'barangStokMin',
            'todayBarang',
            'totalBarang',
            'todayBarmas',
            'totalBarmas',
            'todayBarkel',
            'totalBarkel',
        ));
    }

    public function ownerDashboard()
    {
        $barangStokMin = Data::whereColumn('stok', '<=', 'stok_min')->get();
        return view('owner.dashboard',compact('barangStokMin'));
    }
}
