@php
    $val = $record?->file_dokumen_final ?? null;
    $url = null;
    if ($val) {
        if (is_array($val) && count($val) > 0) {
            $val = array_values($val)[0];
        } elseif (is_string($val) && str_starts_with($val, '[') && str_ends_with($val, ']')) {
            $decoded = json_decode($val, true);
            if (is_array($decoded) && count($decoded) > 0) {
                $val = array_values($decoded)[0];
            }
        }
        $url = asset('storage/' . ltrim((string) $val, '/'));
        if (str_ends_with(strtolower((string) $val), '.pdf')) {
            $url .= '#view=FitH';
        }
    }
@endphp

<div class="w-full flex flex-col items-center justify-center bg-gray-100 dark:bg-gray-800 rounded-xl p-2 border border-gray-200 dark:border-gray-700" style="width: 100%; min-height: 700px; height: 78vh;">
    @if ($url)
        <iframe src="{{ $url }}" class="w-full rounded-lg border-0 bg-white shadow-sm" style="width: 100%; min-height: 680px; height: 100%;" allow="autoplay"></iframe>
    @else
        <div class="flex flex-col items-center justify-center py-16 text-gray-500 dark:text-gray-400 text-center">
            <svg class="w-12 h-12 mb-3 text-gray-400 dark:text-gray-500 stroke-current" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12l-3-3m0 0l-3 3m3-3v6m-1.5-15H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
            </svg>
            <p class="text-base font-semibold text-gray-700 dark:text-gray-300">Dokumen Tidak Tersedia</p>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">File dokumen final belum diunggah atau tidak ditemukan.</p>
        </div>
    @endif
</div>
