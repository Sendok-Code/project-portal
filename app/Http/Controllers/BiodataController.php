<?php

namespace App\Http\Controllers;

use App\Http\Requests\Biodata\UpdateBiodataRequest;
use App\Http\Requests\Biodata\UpdateOrtuRequest;
use App\Models\Agama;
use App\Models\Hidup;
use App\Models\PendidikanOrtu;
use App\Models\Propinsi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Self-service biodata + parent-data edit — this data is normally entered
 * once during PMB (admission) and converted into the Mhsw record via
 * MahasiswaBaruController, but students need a way to correct it afterward
 * (address changes, a typo, etc) without going through staff.
 */
class BiodataController extends Controller
{
    public function edit(): View
    {
        $mhsw = Auth::guard('mhsw')->user();

        $biodataWilayah = $this->matchWilayah($mhsw->Propinsi, $mhsw->Kota);
        $ortuWilayah = $this->matchWilayah($mhsw->PropinsiOrtu, $mhsw->KotaOrtu);

        return view('biodata.edit', [
            'mhsw' => $mhsw,
            'agama' => Agama::where('NA', 'N')->orderBy('Nama')->get(),
            'pendidikanOrtu' => PendidikanOrtu::where('NA', 'N')->orderBy('Nama')->get(),
            'hidup' => Hidup::where('NA', 'N')->orderBy('Nama')->get(),
            'propinsiOptions' => Propinsi::where('NA', 'N')->select('PropinsiID', 'NamaPropinsi')->distinct()->orderBy('NamaPropinsi')->get(),

            'biodataPropinsiId' => $biodataWilayah['propinsiId'],
            'biodataDaerahId' => $biodataWilayah['daerahId'],
            'biodataKabupatenOptions' => $this->kabupatenOptions($biodataWilayah['propinsiId']),

            'ortuPropinsiId' => $ortuWilayah['propinsiId'],
            'ortuDaerahId' => $ortuWilayah['daerahId'],
            'ortuKabupatenOptions' => $this->kabupatenOptions($ortuWilayah['propinsiId']),
        ]);
    }

    public function updateBiodata(UpdateBiodataRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        $data = $this->resolveWilayah($request->validated(), 'PropinsiID', 'DaerahID', 'Propinsi', 'Kota');
        $mhsw->update($data);

        return back()->with('status', 'Biodata berhasil diperbarui.');
    }

    public function updateOrtu(UpdateOrtuRequest $request): RedirectResponse
    {
        $mhsw = Auth::guard('mhsw')->user();
        $data = $this->resolveWilayah($request->validated(), 'PropinsiOrtuID', 'DaerahOrtuID', 'PropinsiOrtu', 'KotaOrtu');
        $mhsw->update($data);

        return back()->with('status', 'Data orang tua berhasil diperbarui.');
    }

    /**
     * Kabupaten/kota options for one province — the mhsw biodata form's
     * cascading select fetches this on Propinsi `change`.
     */
    public function kabupaten(string $propinsiId): JsonResponse
    {
        return response()->json($this->kabupatenOptions($propinsiId));
    }

    /**
     * @return array<int, array{value: string, label: string}>
     */
    private function kabupatenOptions(?string $propinsiId): array
    {
        if (blank($propinsiId)) {
            return [];
        }

        return Propinsi::where('PropinsiID', $propinsiId)->where('NA', 'N')
            ->orderBy('NamaDaerah')
            ->get(['DaerahID', 'NamaDaerah'])
            ->map(fn ($row) => ['value' => $row->DaerahID, 'label' => $row->NamaDaerah])
            ->all();
    }

    /**
     * The stored Propinsi/Kota text (entered once at PMB) is matched
     * back to a PropinsiID/DaerahID so the edit form can pre-select the
     * dropdowns. Best-effort: an exact province+kabupaten match wins; if
     * only the province name matches, the kabupaten select just opens
     * unselected rather than guessing wrong.
     *
     * @return array{propinsiId: ?string, daerahId: ?string}
     */
    private function matchWilayah(?string $namaPropinsi, ?string $namaDaerah): array
    {
        if (blank($namaPropinsi)) {
            return ['propinsiId' => null, 'daerahId' => null];
        }

        if (filled($namaDaerah)) {
            $exact = Propinsi::whereRaw('LOWER(NamaPropinsi) = LOWER(?)', [$namaPropinsi])
                ->whereRaw('LOWER(NamaDaerah) = LOWER(?)', [$namaDaerah])
                ->first();

            if ($exact) {
                return ['propinsiId' => $exact->PropinsiID, 'daerahId' => $exact->DaerahID];
            }
        }

        $provinceOnly = Propinsi::whereRaw('LOWER(NamaPropinsi) = LOWER(?)', [$namaPropinsi])->first();

        return ['propinsiId' => $provinceOnly->PropinsiID ?? null, 'daerahId' => null];
    }

    /**
     * Resolve a submitted PropinsiID/DaerahID pair to the actual
     * NamaPropinsi/NamaDaerah text before writing into Mhsw's plain-text
     * Propinsi/Kota (or Ortu-equivalent) columns — keeps old and new data
     * in the same format, no schema change needed.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function resolveWilayah(array $data, string $propinsiKey, string $daerahKey, string $propinsiField, string $kotaField): array
    {
        if (filled($data[$propinsiKey] ?? null) && filled($data[$daerahKey] ?? null)) {
            $propinsi = Propinsi::where('PropinsiID', $data[$propinsiKey])->where('DaerahID', $data[$daerahKey])->first();
            if ($propinsi) {
                $data[$propinsiField] = $propinsi->NamaPropinsi;
                $data[$kotaField] = $propinsi->NamaDaerah;
            }
        }

        unset($data[$propinsiKey], $data[$daerahKey]);

        return $data;
    }
}
