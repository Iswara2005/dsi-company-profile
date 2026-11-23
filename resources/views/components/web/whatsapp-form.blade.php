{{-- Props: number (nomor WhatsApp tanpa tanda +), companyName, groups (array kelompok: title; jadi pilihan "Bidang yang ditanyakan"). Form tidak dikirim ke server: isinya disusun menjadi pesan lalu membuka WhatsApp di tab baru --}}
@props(['number', 'companyName', 'groups'])

<form x-data="whatsappForm(@js($number), @js($companyName))"
      @submit.prevent="send()"
      {{ $attributes }}>

    {{-- Nama --}}
    <div>
        <label for="wa-name" class="block text-sm font-semibold text-brand-black">
            Nama <span class="text-brand-red">*</span>
        </label>
        <div class="mt-2 flex border border-neutral-300 bg-white transition-colors focus-within:border-brand-red focus-within:ring-1 focus-within:ring-brand-red">
            <span class="flex w-12 shrink-0 items-center justify-center border-r border-neutral-300 text-neutral-500">
                <x-ui.icon name="user" class="h-5 w-5" />
            </span>
            <input id="wa-name" type="text" x-model="name" required maxlength="80" autocomplete="name"
                   placeholder="Nama Anda"
                   class="w-full bg-transparent px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 focus:outline-none">
        </div>
    </div>

    {{-- Bidang yang ditanyakan (opsional) --}}
    <div class="mt-6">
        <label for="wa-topic" class="block text-sm font-semibold text-brand-black">Bidang yang ditanyakan</label>
        <div class="relative mt-2">
            <select id="wa-topic" x-model="topic"
                    class="w-full appearance-none border border-neutral-300 bg-white px-4 py-3 pr-11 text-sm text-brand-black focus:border-brand-red focus:outline-none focus:ring-1 focus:ring-brand-red">
                <option value="">Pilih (opsional)</option>
                @foreach ($groups as $group)
                    <option value="{{ $group['title'] }}">{{ $group['title'] }}</option>
                @endforeach
                <option value="Lainnya">Lainnya</option>
            </select>
            <x-ui.icon name="chevron-down" stroke="2" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-neutral-500" />
        </div>
    </div>

    {{-- Pesan --}}
    <div class="mt-6">
        <label for="wa-message" class="block text-sm font-semibold text-brand-black">
            Pesan <span class="text-brand-red">*</span>
        </label>
        <textarea id="wa-message" x-model="message" required rows="5" maxlength="1000"
                  placeholder="Sebutkan produk yang dicari, jumlah, dan kebutuhan Anda"
                  class="mt-2 w-full resize-y border border-neutral-300 bg-white px-4 py-3 text-sm text-brand-black placeholder:text-neutral-400 focus:border-brand-red focus:outline-none focus:ring-1 focus:ring-brand-red"></textarea>
    </div>

    <x-ui.button type="submit" size="lg" class="mt-8 w-full gap-2">
        <x-ui.icon name="chat" class="h-5 w-5" />
        Kirim via WhatsApp
    </x-ui.button>

    <p class="mt-3 text-xs leading-relaxed text-neutral-500">
        Anda akan diarahkan ke WhatsApp. Pesan terkirim setelah Anda menekan tombol kirim di sana.
    </p>
</form>