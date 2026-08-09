{{-- Generic tabular renderer for report output. $columns: list of header
     labels. $rows: list of rows, each a list of cell values (string/number).
     $summary (optional): a single footer row, same shape as $rows. --}}
<div class="bg-white rounded-xl elevation-1 border border-outline-variant overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low">
                    @foreach ($columns as $col)
                        <th class="py-3 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider whitespace-nowrap">{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($rows as $row)
                    <tr class="hover:bg-surface-container-lowest transition-colors">
                        @foreach ($row as $cell)
                            <td class="py-3 px-6 font-body-sm text-body-sm whitespace-nowrap">{{ $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ count($columns) }}" class="py-10 px-6 text-center font-body-sm text-body-sm text-on-surface-variant">Tidak ada data untuk filter yang dipilih.</td></tr>
                @endforelse
            </tbody>
            @if (! empty($summary))
                <tfoot>
                    <tr class="bg-surface-container-low font-medium">
                        @foreach ($summary as $cell)
                            <td class="py-3 px-6 font-label-sm text-label-sm whitespace-nowrap">{{ $cell }}</td>
                        @endforeach
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
