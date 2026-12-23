@php($months = \App\Http\Controllers\Admin\MonthlyNewsExportController::months())

@if ($months->isNotEmpty())
    <details class="monthly-news" style="margin: 0.5rem 0.75rem 1rem;">
        <summary style="cursor: pointer; font-size: 0.875rem; font-weight: 600; padding: 0.5rem 0.75rem; list-style: none; display: flex; align-items: center; gap: 0.5rem;">
            <x-filament::icon icon="heroicon-o-arrow-down-tray" style="width: 1.25rem; height: 1.25rem;" />
            <span style="flex: 1;">Monthly News Downloads</span>
            <x-filament::icon icon="heroicon-m-chevron-down" style="width: 1rem; height: 1rem;" />
        </summary>

        <ul style="max-height: 18rem; overflow-y: auto; margin-top: 0.25rem;">
            @foreach ($months as $ym => $total)
                @php($label = \Illuminate\Support\Carbon::createFromFormat('!Y-m', $ym)->format('F Y'))
                <li class="monthly-news-row" style="display: flex; align-items: center; justify-content: space-between; padding: 0.25rem 0.5rem 0.25rem 2.25rem; font-size: 0.875rem; border-radius: 0.5rem;">
                    <span>{{ $label }} <span style="opacity: 0.6;">({{ $total }})</span></span>
                    <span style="display: flex; align-items: center; gap: 0.25rem;">
                        <x-filament::icon-button
                            icon="heroicon-o-document-arrow-down"
                            size="sm"
                            tag="a"
                            :href="route('admin.news-export.pdf', $ym)"
                            :label="'Download ' . $label . ' news as PDF'"
                            :tooltip="'Download ' . $label . ' (PDF)'"
                        />
                        <x-filament::icon-button
                            icon="heroicon-o-table-cells"
                            size="sm"
                            color="gray"
                            tag="a"
                            :href="route('admin.news-export', $ym)"
                            :label="'Download ' . $label . ' news as CSV'"
                            :tooltip="'Download ' . $label . ' (CSV)'"
                        />
                    </span>
                </li>
            @endforeach
        </ul>
    </details>

    <style>
        .monthly-news summary::-webkit-details-marker { display: none; }
        .monthly-news[open] summary svg:last-child { transform: rotate(180deg); }
        .monthly-news-row:hover { background: rgba(128, 128, 128, 0.12); }
    </style>
@endif
