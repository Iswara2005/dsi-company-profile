@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-admin.welcome-banner :name="auth()->user()->name" :date="$today" :company="config('company.name')" />

    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $stat)
            <x-admin.stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :hint="$stat['hint']" />
        @endforeach
    </div>

    <div class="mt-8">
        <x-admin.page-header title="Riwayat Aktivitas"
                             description="Catatan otomatis login, logout, dan siapa yang menambah, mengubah, atau menghapus data." />
    </div>

    <div class="mt-6">
        <x-admin.filter-dropdown :label="$active ? $tabs[$active] : 'Semua aktivitas'"
                                 :count="$active ? ($counts[$active] ?? 0) : $counts['all']">
            <x-admin.filter-option :href="route('admin.dashboard')" :active="! $active" :count="$counts['all']">
                Semua aktivitas
            </x-admin.filter-option>

            @foreach ($tabs as $value => $title)
                <x-admin.filter-option :href="route('admin.dashboard', ['action' => $value])"
                                       :active="$active === $value" :count="$counts[$value] ?? 0">
                    {{ $title }}
                </x-admin.filter-option>
            @endforeach
        </x-admin.filter-dropdown>
    </div>

    <x-admin.card flush class="mt-6">
        @if ($logs->isEmpty())
            <x-admin.empty-state icon="clock" title="Belum ada aktivitas"
                                 description="Login, logout, dan perubahan konten lewat panel admin akan tercatat di sini." />
        @else
            <x-admin.table :headers="['Waktu', 'Admin', 'Aksi', 'Keterangan']" :last-right="false">
                @foreach ($groups as $day => $dayLogs)
                    <tr class="bg-neutral-50/70">
                        <td colspan="4" class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-neutral-500">
                            {{ $day }} · {{ $dayLogs->count() }} aktivitas
                        </td>
                    </tr>

                    @foreach ($dayLogs as $log)
                        <x-admin.activity-row :log="$log" />
                    @endforeach
                @endforeach
            </x-admin.table>

            <x-admin.pagination :paginator="$logs" />
        @endif
    </x-admin.card>
@endsection