<?php

namespace App\Http\Controllers;

use App\Http\Requests\Wisuda\StoreWisudaRequest;
use App\Http\Requests\Wisuda\UpdateWisudaRequest;
use App\Models\Alumni;
use App\Models\Khs;
use App\Models\Mhsw;
use App\Models\Wisuda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WisudaController extends Controller
{
    public function index(Request $request): View
    {
        $wisuda = Wisuda::query()
            ->where('NA', 'N')
            ->when($request->filled('TahunID'), fn ($q) => $q->where('TahunID', $request->string('TahunID')))
            ->withCount('wisudawan')
            ->orderByDesc('TglWisuda')
            ->paginate(25)
            ->withQueryString();

        return view('wisuda.index', compact('wisuda'));
    }

    /**
     * The create/edit forms are modals on the index page, not separate
     * pages — these routes just redirect there for anyone who navigates in.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('wisuda.index');
    }

    public function store(StoreWisudaRequest $request): RedirectResponse
    {
        $wisuda = DB::transaction(function () use ($request) {
            $wisuda = new Wisuda($request->validated());
            $wisuda->WisudaID = Wisuda::nextId();
            $wisuda->save();

            return $wisuda;
        });

        return redirect()->route('wisuda.show', $wisuda)->with('status', 'Periode wisuda berhasil ditambahkan.');
    }

    public function show(Wisuda $wisuda): View
    {
        $wisuda->load(['wisudawan.mahasiswa']);

        return view('wisuda.show', compact('wisuda'));
    }

    public function edit(Wisuda $wisuda): RedirectResponse
    {
        return redirect()->route('wisuda.index');
    }

    public function update(UpdateWisudaRequest $request, Wisuda $wisuda): RedirectResponse
    {
        $wisuda->update($request->validated());

        return redirect()->route('wisuda.show', $wisuda)->with('status', 'Periode wisuda berhasil diperbarui.');
    }

    public function destroy(Wisuda $wisuda): RedirectResponse
    {
        $wisuda->update(['NA' => 'Y']);

        return redirect()->route('wisuda.index')->with('status', 'Periode wisuda berhasil dinonaktifkan.');
    }

    /**
     * "PRC Alumni" batch: for every validated wisudawan in this period,
     * create their Alumni profile (if not already present) and transition
     * them from student to alumnus. Mirrors legacy `baa/wisuda.prosesalumni.php`.
     */
    public function prosesAlumni(Wisuda $wisuda): RedirectResponse
    {
        $wisudawanValid = $wisuda->wisudawan()->where('Valid', 'Y')->get();
        abort_if($wisudawanValid->isEmpty(), 422, 'Belum ada wisudawan yang tervalidasi pada periode ini.');

        $diproses = 0;

        DB::transaction(function () use ($wisudawanValid, &$diproses) {
            foreach ($wisudawanValid as $w) {
                if (! Alumni::where('MhswID', $w->MhswID)->exists()) {
                    $mhsw = Mhsw::find($w->MhswID);
                    $alumni = new Alumni([
                        'MhswID' => $w->MhswID,
                        'Gelar' => $mhsw->prodi->Gelar ?? '',
                    ]);
                    $alumni->save();
                    $diproses++;
                }

                Mhsw::where('MhswID', $w->MhswID)->update(['StatusMhswID' => 'L', 'Keluar' => 'Y']);
                Khs::where('MhswID', $w->MhswID)->update(['StatusMhswID' => 'L']);
            }
        });

        return back()->with('status', "Proses alumni selesai. {$diproses} alumni baru dibuat dari {$wisudawanValid->count()} wisudawan tervalidasi.");
    }
}
