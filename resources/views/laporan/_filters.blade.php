{{-- Generic filter bar for Laporan Akademik/Keuangan report pages.
     $fields: list of filter keys to render (subset of tahun, prodi, angkatan,
     status_mhsw, krs_status, akun, daterange, ringkasan).
     $tahunOptions/$prodiOptions/$statusMhswOptions/$akunOptions: [value => label]. --}}
<form method="GET" class="bg-white rounded-xl p-card-padding elevation-1 border border-outline-variant mb-gutter">
    <div class="flex flex-wrap items-end gap-4">
        @if (in_array('tahun', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Tahun Akademik</label>
                <select name="tahun_id" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
                    <option value="">Semua Tahun</option>
                    @foreach ($tahunOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('tahun_id') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if (in_array('prodi', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Program Studi</label>
                <select name="prodi_id" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
                    <option value="">Semua Prodi</option>
                    @foreach ($prodiOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('prodi_id') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if (in_array('angkatan', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Angkatan (Tahun Masuk)</label>
                <input type="text" name="angkatan" value="{{ request('angkatan') }}" placeholder="cth. 2023" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm w-32">
            </div>
        @endif

        @if (in_array('status_mhsw', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status Mahasiswa</label>
                <select name="status_mhsw_id" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
                    <option value="">Semua Status</option>
                    @foreach ($statusMhswOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('status_mhsw_id') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if (in_array('krs_status', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Status KRS</label>
                <select name="krs_status" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
                    <option value="">Semua</option>
                    <option value="sudah" @selected(request('krs_status') === 'sudah')>Sudah KRS</option>
                    <option value="belum" @selected(request('krs_status') === 'belum')>Belum KRS</option>
                </select>
            </div>
        @endif

        @if (in_array('akun', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Akun Biaya</label>
                <select name="akun_id" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
                    <option value="">Pilih Akun...</option>
                    @foreach ($akunOptions as $value => $label)
                        <option value="{{ $value }}" @selected(request('akun_id') == $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if (in_array('daterange', $fields, true))
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" value="{{ request('tgl_mulai') }}" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
            </div>
            <div>
                <label class="block font-label-sm text-label-sm text-on-surface-variant mb-1">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" value="{{ request('tgl_selesai') }}" class="rounded-lg border border-outline-variant px-3 py-2 font-body-sm text-body-sm">
            </div>
        @endif

        @if (in_array('ringkasan', $fields, true))
            <div>
                <label class="inline-flex items-center gap-2 font-body-sm text-body-sm text-on-surface-variant">
                    <input type="checkbox" name="ringkasan" value="1" @checked(request('ringkasan')) class="rounded border-outline-variant">
                    Tampilkan ringkasan saja
                </label>
            </div>
        @endif

        <button type="submit" class="px-5 py-2.5 rounded-lg bg-secondary text-white font-label-md text-label-md elevation-1 hover:elevation-2 transition-all">Terapkan Filter</button>
    </div>
</form>
