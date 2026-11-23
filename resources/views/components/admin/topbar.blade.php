{{-- Props: companyName. Bar atas khusus HP (tersembunyi di desktop); tombol menu mengirim event 'toggle-sidebar' ke <x-admin.sidebar>. x-data kosong wajib ada agar Alpine aktif di dalam elemen ini --}}
@props(['companyName'])

<header x-data class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-neutral-200 bg-white px-4 lg:hidden">
    <button type="button" @click="$dispatch('toggle-sidebar')" aria-label="Buka menu" class="-ml-2 rounded-md p-2 text-brand-black hover:bg-neutral-100">
        <x-ui.icon name="menu" stroke="2" class="h-6 w-6" />
    </button>
    <img src="{{ asset('images/logo.png') }}" alt="Logo {{ $companyName }}" class="h-9 w-auto">
    <span class="w-10" aria-hidden="true"></span>
</header>