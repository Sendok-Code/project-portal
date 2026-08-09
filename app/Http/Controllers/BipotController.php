<?php

namespace App\Http\Controllers;

use App\Http\Requests\Bipot\StoreBipotRequest;
use App\Http\Requests\Bipot\UpdateBipotRequest;
use App\Models\Bipot;
use App\Models\BipotNama;
use App\Models\GradeIPK;
use App\Models\Prodi;
use App\Models\Program;
use App\Models\StatusAwal;
use App\Models\StatusMhsw;
use App\Models\Tahun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BipotController extends Controller
{
    public function index(Request $request): View
    {
        $bipot = Bipot::query()
            ->with(['prodi', 'program'])
            ->where('NA', 'N')
            ->when($request->filled('Tahun'), fn ($q) => $q->where('Tahun', $request->string('Tahun')))
            ->orderByDesc('Tahun')
            ->orderBy('Nama')
            ->paginate(25)
            ->withQueryString();

        return view('bipot.index', [
            'bipot' => $bipot,
            'tahun' => Tahun::orderByDesc('TahunID')->get(),
            'prodi' => Prodi::orderBy('Nama')->get(),
            'program' => Program::orderBy('Nama')->get(),
        ]);
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('bipot.index');
    }

    public function store(StoreBipotRequest $request): RedirectResponse
    {
        $bipot = DB::transaction(function () use ($request) {
            $bipot = new Bipot($request->validated());
            $bipot->BIPOTID = Bipot::nextId();
            $bipot->save();

            return $bipot;
        });

        return redirect()->route('bipot.show', $bipot)->with('status', 'Skema biaya berhasil ditambahkan.');
    }

    public function show(Bipot $bipot): View
    {
        $bipot->load(['prodi', 'program', 'items.bipotNama']);

        return view('bipot.show', [
            'bipot' => $bipot,
            'bipotNama' => BipotNama::where('NA', 'N')->orderBy('Nama')->get(),
            'statusMhsw' => StatusMhsw::where('NA', 'N')->orderBy('Nama')->get(),
            'statusAwal' => StatusAwal::where('NA', 'N')->orderBy('Nama')->get(),
            'gradeIPK' => GradeIPK::where('NA', 'N')->get(),
        ]);
    }

    public function edit(Bipot $bipot): RedirectResponse
    {
        return redirect()->route('bipot.index');
    }

    public function update(UpdateBipotRequest $request, Bipot $bipot): RedirectResponse
    {
        $bipot->update($request->validated());

        return redirect()->route('bipot.show', $bipot)->with('status', 'Skema biaya berhasil diperbarui.');
    }

    public function destroy(Bipot $bipot): RedirectResponse
    {
        $bipot->update(['NA' => 'Y']);

        return redirect()->route('bipot.index')->with('status', 'Skema biaya berhasil dinonaktifkan.');
    }
}
