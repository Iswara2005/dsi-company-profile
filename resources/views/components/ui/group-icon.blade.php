{{-- Props: name (nama ikon bawaan di x-ui.icon), image (link ikon unggahan, opsional). Jika image diisi, ikon tampil sebagai bentuk satu warna yang mengikuti warna teks sekitarnya (currentColor), sehingga ikon unggahan ikut berubah warna seperti ikon bawaan. Ukuran lewat class, mis. class="h-6 w-6" --}}
@props(['name' => 'squares', 'image' => null])

@if ($image)
    <span aria-hidden="true"
          {{ $attributes->merge(['class' => 'inline-block shrink-0 bg-current']) }}
          style="-webkit-mask: url('{{ $image }}') center / contain no-repeat; mask: url('{{ $image }}') center / contain no-repeat;"></span>
@else
    <x-ui.icon :name="$name" {{ $attributes }} />
@endif