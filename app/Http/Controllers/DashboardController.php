<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = Kamar::query();

        if ($request->filled('lantai')) {
            $query->where('lantai', $request->string('lantai'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $kamars = $query
            ->orderBy('nomor_kamar')
            ->take(6)
            ->get();

        return view('dashboard', [
            'kamars' => $kamars,
            'selectedLantai' => $request->string('lantai')->toString(),
            'selectedStatus' => $request->string('status')->toString(),
        ]);
    }
}
