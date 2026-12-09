@extends('layouts.public')

@section('title', 'Kontak | '.config('company.name'))
@section('description', Str::limit((string) $contact['hero']['description'], 160))
@section('og_image', (string) $contact['hero']['image'])

@section('content')

<x-web.hero :hero="$contact['hero']" />


<x-web.section id="kontak">

    {{-- Informasi kontak: tiga kartu sejajar --}}
    <ul class="grid gap-4 md:grid-cols-3">
        <x-web.contact-row icon="map-pin" label="Alamat" :href="$contact['maps_url']" :external="true">
            {{ $contact['address'] }}
        </x-web.contact-row>

        <x-web.contact-row icon="phone" label="Telepon" :href="'tel:'.$contact['phone_link']">
            {{ $contact['phone'] }}
        </x-web.contact-row>

        @if ($contact['email'])
            <x-web.contact-row icon="envelope" label="Email" :href="'mailto:'.$contact['email']">
                {{ $contact['email'] }}
            </x-web.contact-row>
        @endif
    </ul>

    {{-- Form pesan (dikirim lewat WhatsApp) dan peta lokasi: tinggi keduanya otomatis sama --}}
    <div class="mt-12 grid gap-8 lg:grid-cols-2">

        <div class="border border-t-4 border-neutral-200 border-t-brand-red bg-white p-8 sm:p-10">
            <p class="text-xs font-bold uppercase tracking-widest text-brand-red">Kirim pesan</p>

            <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-brand-black">Tulis kebutuhan Anda</h2>

            <p class="mt-3 text-neutral-600">Isi form berikut, pesan akan langsung terbuka di WhatsApp kami.</p>

            <x-web.whatsapp-form
                class="mt-8"
                :number="$contact['whatsapp_number']"
                :company-name="config('company.name')"
                :groups="$businessGroups" />
        </div>

        <div class="relative min-h-[22rem] overflow-hidden border border-t-4 border-neutral-200 border-t-brand-red bg-neutral-100">
            <iframe src="{{ $contact['maps_embed_url'] }}"
                    title="Peta lokasi {{ config('company.name') }}"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="absolute inset-0 h-full w-full"></iframe>
        </div>
    </div>
</x-web.section>

@endsection