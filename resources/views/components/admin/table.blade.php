{{-- Props: headers (array teks judul kolom), lastRight (bawaan true: kolom terakhir rata kanan untuk tombol Aksi; isi false jika kolom terakhir berisi teks), sortable (opsional: URL penyimpan urutan; jika diisi, baris <tr data-id="..." draggable="true"> bisa digeser dengan cursor dan urutan tersimpan otomatis). Baris (<tr>) diisi lewat slot --}}
@props(['headers', 'sortable' => null, 'lastRight' => true])

<div @if ($sortable) x-data="sortableRows" @dragstart="start($event)" @dragover.prevent="over($event)" @drop.prevent @dragend="end()" @endif>
    @if ($sortable)
        <form method="POST" action="{{ $sortable }}" class="hidden">
            @csrf
            @method('PUT')
            <div data-inputs></div>
        </form>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
            <thead class="border-b border-neutral-100 bg-neutral-50/70">
                <tr>
                    @foreach ($headers as $header)
                        <th scope="col" class="px-6 py-3 text-xs font-semibold uppercase tracking-wider text-neutral-500 {{ $loop->last && $lastRight ? 'text-right' : '' }}">{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>