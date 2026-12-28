<?php

namespace App\Providers;

use App\Katalog\Katalog;
use App\Katalog\PembangunKatalog;
use App\Katalog\SumberDatabase;
use App\Katalog\SumberJson;
use App\Katalog\SumberKatalog;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class KatalogServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SumberKatalog::class, fn ($app) => match (config('teratai.katalog.sumber')) {
            'db' => new SumberDatabase($app['db']->connection('admin')),
            default => new SumberJson(database_path('data/katalog-db.json')),
        });

        $this->app->singleton(PembangunKatalog::class, fn () => new PembangunKatalog(
            config('katalog'),
            config('konten-produk', []),
            config('teratai.katalog.foto_base', ''),
            config('teratai.katalog.foto_pola', '{id}.{ext}'),
            config('teratai.katalog.foto_pola_kecil', ''),
        ));

        $this->app->singleton(Katalog::class, fn ($app) => new Katalog(
            $app->make(SumberKatalog::class),
            $app->make(PembangunKatalog::class),
            $app['cache.store'],
            config('teratai.katalog.cache_detik', 600),
        ));
    }

    public function boot(): void
    {
        // Pengaman: 'jam' yang ditulis sebagai satu jadwal (tanpa kurung luar) dibaca sebagai daftar,
        // dan baris jadwal yang tidak lengkap diabaikan, supaya salah ketik tidak menjatuhkan website.
        config(['teratai.outlet' => array_map(function (array $o) {
            $jam = $o['jam'] ?? [];
            if (is_array($jam) && isset($jam['hari'])) {
                $jam = [$jam];
            }
            $o['jam'] = array_values(array_filter(is_array($jam) ? $jam : [], fn ($j) => is_array($j) && isset($j['hari'], $j['buka'], $j['tutup'])));
            foreach ($o['jam'] as &$j) {
                $j['schema_hari'] = (array) ($j['schema_hari'] ?? []);
            }

            return $o;
        }, (array) config('teratai.outlet', []))]);

        // Musim aktif tersedia di semua view sebagai $musimAktif.
        View::share('musimAktif', array_key_exists(config('teratai.musim'), config('teratai.musim_daftar')) ? config('teratai.musim') : 'reguler');
    }
}
