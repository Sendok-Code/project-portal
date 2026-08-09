<?php

namespace App\Http\Controllers;

use App\Models\Khs;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KhsController extends Controller
{
    public function index(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $khs = Khs::where('MhswID', $mhsw->MhswID)
            ->where('NA', 'N')
            ->orderBy('TahunID')
            ->get();

        return view('khs.index', [
            'khs' => $khs,
            'ipk' => $mhsw->IPK,
            'totalSks' => $mhsw->TotalSKS,
            'mhsw' => $mhsw,
        ]);
    }

    public function show(Khs $khs): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        if ($khs->MhswID !== $mhsw->MhswID) {
            throw new AuthorizationException;
        }

        $khs->load(['krs.mataKuliah', 'krs.dosen', 'tahun']);

        return view('khs.show', compact('khs', 'mhsw'));
    }
}
