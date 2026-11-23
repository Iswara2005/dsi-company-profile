{{-- Props: name (wajib), label, current (URL gambar saat ini, untuk halaman edit), hint, fit (cover|contain; contain untuk ikon agar tidak terpotong), accept (jenis file yang bisa dipilih). Pratinjau gambar tampil sebelum diunggah (Alpine). Atribut lain (required, dll.) diteruskan ke <input> --}}
@props(['name', 'label' => null, 'current' => null, 'hint' => null, 'fit' => 'cover', 'accept' => 'image/jpeg,image/png,image/webp'])

<div class="space-y-2"
     x-data="{
         preview: @js($current),
         pick(e) {
             const file = e.target.files[0];
             this.preview = file ? URL.createObjectURL(file) : @js($current);
         },
     }">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-brand-black">{{ $label }}</label>
    @endif

    <div class="flex items-start gap-4">
        <div class="h-24 w-32 shrink-0 overflow-hidden rounded-lg border border-dashed border-neutral-300 bg-neutral-50">
            <img x-show="preview" :src="preview" alt="Pratinjau foto"
                 class="h-full w-full {{ $fit === 'contain' ? 'object-contain p-3' : 'object-cover' }}">
            <div x-show="! preview" class="flex h-full w-full items-center justify-center text-neutral-300">
                <x-ui.icon name="photo" class="h-8 w-8" />
            </div>
        </div>

        <div class="min-w-0 flex-1 pt-1">
            <input type="file" id="{{ $name }}" name="{{ $name }}" accept="{{ $accept }}"
                   @change="pick($event)"
                   {{ $attributes->merge(['class' => 'block w-full cursor-pointer text-sm text-neutral-500 file:mr-4 file:cursor-pointer file:rounded-md file:border-0 file:bg-neutral-100 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-brand-black file:transition hover:file:bg-neutral-200']) }}>
            @if ($hint)
                <p class="mt-2 text-xs text-neutral-400">{{ $hint }}</p>
            @endif
        </div>
    </div>

    @error($name)
        <p class="flex items-center gap-1.5 text-sm text-red-600">
            <x-ui.icon name="exclamation-circle" class="h-4 w-4" />
            {{ $message }}
        </p>
    @enderror
</div>