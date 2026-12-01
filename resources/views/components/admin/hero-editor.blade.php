{{-- Props: page (kunci di config/admin.php 'page_heroes'), hero (model PageHero), content (array hero untuk gambaran, dari PageHeroService::content). Kartu hero dengan form sendiri, dipakai halaman yang isinya bukan satu form (Tentang Kami, Layanan, Galeri). Atribut lain (mis. class) diteruskan ke <form> --}}
@props(['page', 'hero', 'content'])

<form method="POST" action="{{ route('admin.page-heroes.update', $page) }}" enctype="multipart/form-data" {{ $attributes }}>
    @csrf
    @method('PUT')

    <x-admin.card title="Bagian Utama (Hero)" description="Foto besar dengan judul di bagian paling atas halaman. Tulisan di hero selalu berwarna putih.">
        <div class="space-y-6">
            <x-admin.hero-fields :hero="$hero" :content="$content"
                                 :button-hint="'Opsional. Tombol mengarah ke halaman '.config('admin.page_heroes.'.$page.'.button_target').'. Kosongkan jika hero tanpa tombol.'" />

            <div class="flex justify-end">
                <x-ui.button type="submit">Simpan Hero</x-ui.button>
            </div>
        </div>
    </x-admin.card>
</form>