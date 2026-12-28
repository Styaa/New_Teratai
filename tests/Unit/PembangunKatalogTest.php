<?php

namespace Tests\Unit;

use App\Katalog\PembangunKatalog;
use App\Katalog\Produk;
use App\Katalog\SumberJson;
use Tests\TestCase;

class PembangunKatalogTest extends TestCase
{
    /** @return list<Produk> */
    private function katalog(): array
    {
        $baris = (new SumberJson(database_path('data/katalog-db.json')))->baris();

        return app(PembangunKatalog::class)->bangun($baris);
    }

    private function cari(string $slug): Produk
    {
        return collect($this->katalog())->firstWhere('slug', $slug);
    }

    public function test_satu_rasa_satu_produk_dengan_kemasan_sebagai_varian(): void
    {
        $tampil = collect($this->katalog())->where('tampil', true);
        $this->assertCount(1, $tampil->where('nama', 'Nastar'));

        $nastar = $this->cari('nastar');
        $kemasan = array_column($nastar->varian, 'harga', 'nama');
        $this->assertSame(30000, $kemasan['Mika']);
        $this->assertSame(90000, $kemasan['Toples Bulat']);
        $this->assertSame(100000, $kemasan['Toples Segi 8'], 'Nastar Bulat (Segi 8) disatukan ke Nastar');
        $this->assertArrayNotHasKey('Toples Tabung Kecil', $kemasan, 'kemasan dengan tampil = 0 tidak ikut');
        $this->assertTrue($nastar->best);
        $this->assertSame('mulai Rp 30.000', $nastar->labelHarga());
    }

    public function test_slug_unik(): void
    {
        $slug = array_map(fn ($p) => $p->slug, $this->katalog());
        $this->assertSame(count($slug), count(array_unique($slug)));
    }

    public function test_tidak_menampilkan_tester_bonus_atau_harga_nol(): void
    {
        foreach (collect($this->katalog())->where('tampil', true) as $p) {
            $this->assertDoesNotMatchRegularExpression('/tester|bonus/i', $p->nama);
            foreach ($p->varian as $v) {
                $this->assertTrue($v['harga'] === null || $v['harga'] > 0, $p->nama);
            }
        }
    }

    public function test_chiffon_digabung_dengan_pilihan_rasa(): void
    {
        $c = $this->cari('chiffon-cake-20-cm');
        $rasa = array_column($c->varian, 'nama');
        sort($rasa);
        $this->assertSame(['Coklat', 'Keju', 'Pandan'], $rasa);
        $this->assertSame(65000, $c->hargaMulai());
    }

    public function test_alergen_dari_komposisi(): void
    {
        $this->assertSame(['gluten', 'telur', 'susu', 'kacang'], PembangunKatalog::deteksiAlergen('Mente: Tepung, Gula, Mentega, Telur'));
        $this->assertNotContains('kacang', PembangunKatalog::deteksiAlergen('Keju: Mentega, Roombutter, Susu'));
    }

    public function test_file_katalog_tidak_berisi_data_reseller(): void
    {
        $this->assertStringNotContainsStringIgnoringCase('reseller', file_get_contents(database_path('data/katalog-db.json')));
    }

    public function test_pola_foto_bisa_folder_per_produk(): void
    {
        $baris = [[
            'id' => 15, 'nama' => 'Belinjo Keju', 'kemasan' => 'Mika', 'harga' => 30000, 'deskripsi' => null,
            'komposisi' => 'Tepung', 'best' => 0, 'tampil' => 1, 'gambar' => ['43.png', '44.png'], 'varian' => null, 'terjual' => 1,
        ]];
        $polos = (new PembangunKatalog(config('katalog'), [], 'https://contoh.test/image/products'))->bangun($baris)[0];
        $this->assertSame('https://contoh.test/image/products/43.png', $polos->foto[0]['src']);

        $folder = (new PembangunKatalog(config('katalog'), [], 'https://contoh.test/image/products', '{kue_id}/{id}.{ext}'))->bangun($baris)[0];
        $this->assertSame('https://contoh.test/image/products/15/43.png', $folder->foto[0]['src']);
        $this->assertSame('https://contoh.test/image/products/15/44.png', $folder->foto[1]['src']);

        $teratai = (new PembangunKatalog(config('katalog'), [], 'https://contoh.test/image/products', '{kue_id}/normal/{id}.{ext}', '{kue_id}/small/{id}.{ext}'))->bangun($baris)[0];
        $this->assertSame('https://contoh.test/image/products/15/normal/43.png', $teratai->foto[0]['src']);
        $this->assertSame('https://contoh.test/image/products/15/small/43.png', $teratai->foto[0]['src_kecil']);
        $this->assertSame($polos->foto[0]['src'], $polos->foto[0]['src_kecil'], 'tanpa pola kecil memakai foto besar');

        $tanpaBase = (new PembangunKatalog(config('katalog'), []))->bangun($baris)[0];
        $this->assertNull($tanpaBase->foto[0]['src'], 'tanpa KATALOG_FOTO_BASE tetap placeholder');
    }

    public function test_hanya_baris_tampil_1_yang_masuk_website(): void
    {
        $baris = (new SumberJson(database_path('data/katalog-db.json')))->baris();
        $idTampil = array_column(array_filter($baris, fn ($b) => (bool) $b['tampil']), 'id');
        $idTersembunyi = array_column(array_filter($baris, fn ($b) => ! $b['tampil']), 'id');

        foreach ($this->katalog() as $p) {
            $this->assertTrue($p->tampil);
            foreach ($p->varian as $v) {
                $this->assertContains($v['kue_id'], $idTampil, "{$p->nama} ({$v['nama']}) berasal dari baris tampil = 1");
                $this->assertNotContains($v['kue_id'], $idTersembunyi);
            }
        }
    }
}
