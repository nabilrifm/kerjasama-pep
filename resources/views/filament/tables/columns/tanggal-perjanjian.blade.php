@php
    $record = $getRecord() ?? $record ?? null;
    $start = $record?->tanggal_perjanjian ? \Carbon\Carbon::parse($record->tanggal_perjanjian)->locale('id')->translatedFormat('d F Y') : null;
    $end = $record?->tanggal_berakhir ? \Carbon\Carbon::parse($record->tanggal_berakhir)->locale('id')->translatedFormat('d F Y') : null;
@endphp

<div class="px-3 py-3 text-sm text-gray-950 dark:text-white whitespace-nowrap">
    @if ($start && $end)
        {{ $start }} - {{ $end }}
    @elseif ($start)
        {{ $start }} - &mdash;
    @elseif ($end)
        &mdash; - {{ $end }}
    @else
        &mdash;
    @endif
</div>
