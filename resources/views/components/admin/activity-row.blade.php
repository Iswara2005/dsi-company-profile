{{-- Props: log (ActivityLog dengan relasi user). Satu baris tabel riwayat: waktu, admin, aksi, keterangan, dan isi perubahan sebelum/sesudah bila ada --}}
@props(['log'])

<tr class="align-top">
    <td class="whitespace-nowrap px-6 py-4">
        <p class="font-semibold text-brand-black">{{ $log->created_at->format('H:i') }}</p>
        <p class="mt-0.5 text-xs text-neutral-500">{{ $log->created_at->locale('id')->diffForHumans() }}</p>
    </td>

    <td class="whitespace-nowrap px-6 py-4">
        <span class="inline-flex items-center gap-2 font-semibold text-brand-black">
            <x-ui.icon name="user" class="h-6 w-6 text-neutral-400" />
            {{ $log->user?->name ?? 'Sistem' }}
        </span>
    </td>

    <td class="px-6 py-4">
        <x-ui.badge :variant="$log->action->badge()" class="gap-1 whitespace-nowrap">
            <x-ui.icon :name="$log->action->icon()" stroke="2.5" class="h-3 w-3" />
            {{ $log->action->title() }}
        </x-ui.badge>
    </td>

    <td class="px-6 py-4">
        <p class="text-neutral-700">
            {{ ucfirst($log->action->label()) }} {{ $log->subject_label }}
            @if ($log->subject_name)
                <span class="font-semibold text-brand-black">{{ $log->subject_name }}</span>
            @endif
        </p>

        @if ($log->action->isAuth() && $log->origin)
            <p class="mt-1 text-sm text-neutral-500">{{ $log->origin }}</p>
        @endif

        @if ($log->changed_fields)
            <p class="mt-1 text-sm text-neutral-500">Bagian yang diubah: {{ implode(', ', $log->changed_fields) }}</p>
        @endif

        @if ($log->change_details)
            <div x-data="{ open: false }" class="mt-2">
                <button type="button" @click="open = ! open"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-red transition hover:text-brand-red-dark">
                    <span :class="{ 'rotate-90': open }" class="inline-flex transition-transform">
                        <x-ui.icon name="chevron-right" stroke="2.5" class="h-3.5 w-3.5" />
                    </span>
                    Lihat isi perubahan
                </button>

                <div x-show="open" x-cloak class="mt-3 space-y-4 rounded-lg border border-neutral-200 bg-neutral-50/70 p-3">
                    @foreach ($log->change_details as $detail)
                        <div class="space-y-1.5">
                            <p class="text-xs font-bold uppercase tracking-wide text-neutral-500">{{ $detail['label'] }}</p>
                            <p class="break-words rounded-md bg-red-100 px-3 py-2 text-sm text-red-900">
                                <span class="font-semibold">Sebelum:</span> {{ $detail['before'] }}
                            </p>
                            <p class="break-words rounded-md bg-green-100 px-3 py-2 text-sm text-green-900">
                                <span class="font-semibold">Sesudah:</span> {{ $detail['after'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </td>
</tr>