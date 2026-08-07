<?php
    $record = $getRecord();
    $statusHistories = $record ? $record->statusHistories()->get() : collect();
    $activities = $record ? $record->activities()->get() : collect();
    
    $mappedActivities = $activities->map(function ($activity) {
        return (object) [
            'is_activity' => true,
            'status_lama' => 'Ditandatangani',
            'status_baru' => 'Implementasi',
            'nama_kegiatan' => $activity->nama_kegiatan,
            'tanggal' => $activity->tanggal_kegiatan ?: $activity->created_at,
            'memo' => $activity->deskripsi,
            'tindak_lanjut' => null,
            'dokumen_file' => $activity->dokumen,
            'created_at' => $activity->created_at,
        ];
    });

    $histories = $statusHistories->concat($mappedActivities)->sortByDesc('created_at')->values();
    
    $getActionInfo = function($history) {
        if (isset($history->is_activity) && $history->is_activity) {
            return [
                'action_sentence' => 'Kegiatan Implementasi: ' . ($history->nama_kegiatan ?? 'Pelaksanaan Kerja Sama'),
                'status_label' => 'Implementasi',
                'icon' => 'heroicon-o-play',
                'color' => 'success',
            ];
        }

        $old = $history->status_lama;
        $new = $history->status_baru;
        
        if (empty($old) || $new === 'Proses Pembahasan') {
            return [
                'action_sentence' => 'Menginisiasi usulan kerja sama',
                'status_label' => 'Proses Inisiasi',
                'icon' => 'heroicon-o-plus',
                'color' => 'gray',
            ];
        } elseif ($new === 'Proses Penandatanganan') {
            return [
                'action_sentence' => 'Menyertakan hasil pembahasan dan melanjutkan ke proses penandatanganan',
                'status_label' => 'Proses Pembahasan',
                'icon' => 'heroicon-o-chat-bubble-left-right',
                'color' => 'warning',
            ];
        } elseif (str_contains($new ?? '', 'Draft')) {
            $isAwal = str_contains($new, 'Awal') || $new === 'Draft 1';
            return [
                'action_sentence' => $isAwal ? 'Mengunggah dokumen draf kerja sama awal' : 'Mengunggah perbaikan dokumen draf kerja sama',
                'status_label' => 'Proses Penandatanganan',
                'icon' => $isAwal ? 'heroicon-o-document-plus' : 'heroicon-o-document-duplicate',
                'color' => 'indigo',
            ];
        } elseif ($old === 'Proses Penandatanganan' && in_array($new, ['Ditandatangani', 'Implementasi'])) {
            return [
                'action_sentence' => 'Menyelesaikan proses penandatanganan dan mengunggah dokumen final',
                'status_label' => $new,
                'icon' => 'heroicon-o-document-check',
                'color' => ($new === 'Ditandatangani' ? 'info' : 'success'),
            ];
        } elseif (in_array($old, ['Ditandatangani', 'Implementasi']) || in_array($new, ['Ditandatangani', 'Implementasi'])) {
            return [
                'action_sentence' => 'Melaksanakan dan mencatatkan kegiatan implementasi kerja sama',
                'status_label' => $new ?? 'Implementasi',
                'icon' => 'heroicon-o-check-circle',
                'color' => ($new === 'Ditandatangani' ? 'info' : 'success'),
            ];
        }
        
        return [
            'action_sentence' => 'Memperbarui status kerja sama menjadi ' . $new,
            'status_label' => str_replace('Proses ', '', $new ?? 'Kerja Sama'),
            'icon' => 'heroicon-o-clock',
            'color' => 'gray',
        ];
    };
?>
<div class="px-4 py-4" style="padding: 1rem;">
    @if($histories->isEmpty())
        <div class="flex flex-col items-center justify-center p-6 text-center">
            <div class="p-3 mb-4 bg-gray-100 rounded-full dark:bg-gray-800" style="width: 3rem; height: 3rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <x-filament::icon icon="heroicon-o-clock" class="text-gray-500 dark:text-gray-400" style="width: 1.5rem; height: 1.5rem;" />
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada riwayat perubahan status.</p>
        </div>
    @else
        <div style="display: flex; flex-direction: column; max-width: 100%; margin-top: 0.5rem;">
            @foreach($histories as $history)
                @php 
                    $info = $getActionInfo($history); 
                    $date = $history->tanggal ? \Carbon\Carbon::parse($history->tanggal) : $history->created_at;
                @endphp
                <div style="display: flex; gap: 1rem; position: relative; margin-bottom: 2rem;" class="group last:!mb-0">
                    <!-- Left column: Circular Icon + Vertical bar -->
                    <div style="display: flex; flex-direction: column; align-items: center; width: 2.5rem; flex-shrink: 0;">
                        <div style="flex-shrink: 0;">
                            <x-filament::badge :color="$info['color']" class="rounded-full" style="border-radius: 9999px !important; padding: 0 !important; min-width: 0 !important; width: 2.5rem !important; height: 2.5rem !important; display: flex !important; align-items: center !important; justify-content: center !important; box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);">
                                <x-filament::icon :icon="$info['icon']" style="width: 1.25rem; height: 1.25rem;" />
                            </x-filament::badge>
                        </div>
                        @if(!$loop->last)
                            <div class="bg-gray-200 dark:bg-gray-700" style="width: 2px; flex-grow: 1; margin-top: 0.35rem; margin-bottom: -1.65rem; min-height: 2.5rem;"></div>
                        @endif
                    </div>

                    <!-- Right column: Content (Header + Activity Card) -->
                    <div style="flex-grow: 1; padding-top: 0.1rem; min-width: 0;">
                        <!-- Header row with Action sentence on left and Status badge on right -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 0.5rem; width: 100%;">
                            <div style="flex: 1; min-width: 0;">
                                <h3 class="font-bold text-gray-900 dark:text-white" style="font-size: 0.95rem; margin: 0; line-height: 1.4;">
                                    {{ $info['action_sentence'] }}
                                </h3>
                                <p class="text-gray-500 dark:text-gray-400" style="font-size: 0.8rem; margin: 0; margin-top: 0.2rem;">
                                    {{ $date->locale('id')->translatedFormat('d F Y') }}
                                </p>
                            </div>
                            <div style="flex-shrink: 0; margin-top: 0.05rem;">
                                <x-filament::badge :color="$info['color']">
                                    {{ $info['status_label'] }}
                                </x-filament::badge>
                            </div>
                        </div>

                        <!-- Detail Card Box (The Activity Card) -->
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700" style="padding: 1rem; margin-top: 0.6rem;">
                            <div class="text-gray-400 dark:text-gray-400 font-semibold uppercase tracking-wider" style="font-size: 0.7rem; margin-bottom: 0.75rem; letter-spacing: 0.05em;">
                                DETAIL AKTIVITAS
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                                <!-- Memo Row -->
                                @if($history->memo)
                                <div style="display: flex; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                                    <span class="text-gray-500 dark:text-gray-400 font-medium" style="width: 7.5rem; font-size: 0.85rem; flex-shrink: 0; padding-top: 0.2rem;">
                                        {{ (isset($history->is_activity) && $history->is_activity) ? 'Deskripsi' : 'Memo' }}
                                    </span>
                                    <div style="flex: 1 1 200px;">
                                        <div class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-700 rounded-lg shadow-2xs" style="padding: 0.5rem 0.75rem; font-size: 0.85rem; line-height: 1.5; width: 100%;">
                                            {{ $history->memo }}
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Tindak Lanjut Row -->
                                @if($history->tindak_lanjut)
                                <div style="display: flex; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                                    <span class="text-gray-500 dark:text-gray-400 font-medium" style="width: 7.5rem; font-size: 0.85rem; flex-shrink: 0; padding-top: 0.2rem;">
                                        Tindak Lanjut
                                    </span>
                                    <div style="flex: 1 1 200px;">
                                        <div class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-700 rounded-lg shadow-2xs" style="padding: 0.5rem 0.75rem; font-size: 0.85rem; line-height: 1.5; width: 100%;">
                                            {{ $history->tindak_lanjut }}
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <!-- Dokumen Pendukung Row -->
                                @if(!empty($history->dokumen_file) && is_array($history->dokumen_file))
                                <div style="display: flex; align-items: flex-start; gap: 1rem; flex-wrap: wrap;">
                                    <span class="text-gray-500 dark:text-gray-400 font-medium" style="width: 7.5rem; font-size: 0.85rem; flex-shrink: 0; padding-top: 0.2rem;">
                                        Dokumen Pendukung
                                    </span>
                                    <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; flex: 1 1 200px;">
                                        @foreach($history->dokumen_file as $index => $file)
                                            <a href="{{ Storage::url($file) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-primary-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-primary-500 dark:bg-gray-900 dark:text-primary-400 dark:border-gray-600 dark:hover:bg-gray-800 shadow-2xs transition" style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;">
                                                <x-filament::icon icon="heroicon-o-document-text" style="width: 1rem; height: 1rem;" />
                                                <span>Lihat Dokumen {{ count($history->dokumen_file) > 1 ? '#' . ($index + 1) : '' }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
