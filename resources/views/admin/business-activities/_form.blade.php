@csrf

{{-- ===== 1. Informasi dasar ===== --}}
<x-admin.card title="Informasi Layanan" description="Kelompok, judul, dan deskripsi yang tampil di halaman Bidang Usaha.">
    <div class="space-y-6">
        @isset($preview)
            <x-admin.section-preview label="Layanan yang sedang Anda edit: {{ $preview['title'] }} (tampilan kartu di website, berubah setelah disimpan)">
                <div class="mx-auto w-[34rem] max-w-full p-6">
                    <x-web.service-card
                        :title="$preview['title']"
                        href="#"
                        :image="$preview['cover_thumb']">
                        {{ $preview['short'] }}
                    </x-web.service-card>
                </div>
            </x-admin.section-preview>
        @endisset

        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.select name="group_slug" label="Kelompok" :options="$groups"
                         :value="old('group_slug', $activity->group_slug ?? '')"
                         placeholder="Pilih kelompok" required />

            <x-ui.input name="title" label="Judul Layanan" :value="old('title', $activity->title ?? '')"
                        placeholder="mis. Perdagangan Besar Piranti Lunak" required />
        </div>

        <x-ui.textarea name="short" label="Deskripsi Singkat" rows="3"
                       :value="old('short', $activity->short ?? '')"
                       hint="Tampil di kartu pada halaman daftar layanan. Maksimal 255 karakter." required />

        <x-ui.textarea name="description" label="Deskripsi Lengkap" rows="8"
                       :value="old('description', $activity->description ?? '')"
                       hint="Tampil di halaman detail. Pisahkan paragraf dengan satu baris kosong." required />
    </div>
</x-admin.card>

{{-- ===== 2. Foto ===== --}}
<x-admin.card title="Foto Layanan" description="Foto pada kartu layanan dan di bagian atas halaman detail.">
    <div class="space-y-3">
        <x-ui.file-upload name="image" label="Foto"
                          :current="isset($activity) ? $activity->image_url : null"
                          hint="Opsional. Format JPG, PNG, atau WebP, maksimal 2 MB. Jika kosong, website memakai foto kelompok." />

        @if (isset($activity) && $activity->image)
            <x-ui.checkbox name="remove_image" label="Hapus foto ini dan pakai foto kelompok"
                           :checked="(bool) old('remove_image', false)" />
        @endif
    </div>
</x-admin.card>

{{-- ===== 3. Isi halaman detail ===== --}}
<x-admin.card title="Halaman Detail" description="Isi tambahan yang tampil di halaman detail layanan.">
    <div class="space-y-6">
        <x-admin.scope-editor name="scope" :rows="old('scope', $activity->scope ?? [])" />

        <x-ui.checkbox name="show_steps" label="Tampilkan langkah konsultasi IoT di halaman detail (bagian \"Cara Kami Membantu\")"
                       :checked="(bool) old('show_steps', $activity->show_steps ?? false)" />
    </div>
</x-admin.card>

<div class="flex items-center justify-end gap-3">
    <x-ui.button :href="route('admin.business-activities.index')" variant="secondary">Kembali</x-ui.button>
    <x-ui.button type="submit">Simpan</x-ui.button>
</div>