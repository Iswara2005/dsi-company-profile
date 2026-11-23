<?php

namespace Tests\Unit;

use App\Helpers\TitleHelper;
use Tests\TestCase;

class TitleHelperTest extends TestCase
{
    public function test_teks_di_dalam_penanda_dimerahkan(): void
    {
        $this->assertSame(
            'Mitra <span class="text-brand-red">Solusi Teknologi</span> Anda',
            (string) TitleHelper::highlight('Mitra [[Solusi Teknologi]] Anda'),
        );
    }

    public function test_tanpa_penanda_kata_terakhir_dimerahkan(): void
    {
        $this->assertSame(
            'Galeri <span class="text-brand-red">Kami</span>',
            (string) TitleHelper::highlight('Galeri Kami'),
        );
    }

    public function test_tanda_baca_di_akhir_tidak_ikut_dimerahkan(): void
    {
        $this->assertSame(
            'Siap <span class="text-brand-red">bekerja</span>?',
            (string) TitleHelper::highlight('Siap bekerja?'),
        );
    }

    public function test_html_pada_judul_di_escape(): void
    {
        $html = (string) TitleHelper::highlight('<script>alert(1)</script> [[Aman]]');

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
    }
}
