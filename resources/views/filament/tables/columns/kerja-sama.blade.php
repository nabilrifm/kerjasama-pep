@php
    $record = $getRecord() ?? $record ?? null;
@endphp

<div class="flex flex-col gap-1 px-3 py-3 min-w-[280px] whitespace-nowrap">
    @if ($record)
        @if ($record->jenisPerjanjianMaster?->nama)
            <div class="text-xs font-medium text-gray-500 dark:text-gray-400">
                {{ $record->jenisPerjanjianMaster->nama }}
            </div>
        @endif

        @if ($record->mitra?->nama_mitra)
            <div class="text-sm font-medium text-gray-950 dark:text-white">
                {{ $record->mitra->nama_mitra }}
            </div>
        @endif
    @endif
</div>
