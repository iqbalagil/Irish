<?php

namespace Tests\Feature;

use App\Models\ProductData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductPaginationTest extends TestCase
{
    use RefreshDatabase;

    // The view migration uses MySQL-only SQL (CREATE OR REPLACE VIEW / CURDATE), so skip it on SQLite.
    protected function migrateFreshUsing()
    {
        $paths = array_values(array_map(
            fn (string $path) => substr($path, strlen(base_path()) + 1),
            array_filter(
                glob(database_path('migrations/*_*.php')),
                fn (string $path) => !str_contains($path, 'create_v_ringkasan_penjualan_view'),
            ),
        ));

        $seeder = $this->seeder();
        $options = array_merge(
            ['--drop-views' => $this->shouldDropViews(), '--drop-types' => $this->shouldDropTypes()],
            $seeder ? ['--seeder' => $seeder] : ['--seed' => $this->shouldSeed()]
        );

        return array_merge($options, ['--path' => $paths]);
    }

    private function seedProducts(int $count, string $category = 'Dress'): void
    {
        for ($i = 1; $i <= $count; $i++) {
            ProductData::create([
                'nama_produk' => "Outfit {$i}",
                'kategori' => $category,
                'deskripsi' => "Deskripsi outfit {$i}",
                'harga' => 100000 + $i * 1000,
                'stok' => 5,
                'foto' => "asset/home-asset/item-{$i}.png",
                'status_pengajuan' => 'disetujui',
            ]);
        }
    }

    public function test_products_endpoint_returns_paginated_payload(): void
    {
        $this->seedProducts(10, 'Dress');
        $this->seedProducts(2, 'Outer');

        $response = $this->getJson('/api/products?page=2&per_page=8');

        $response->assertStatus(200)
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('meta.per_page', 8)
            ->assertJsonPath('meta.total', 12)
            ->assertJsonCount(4, 'data')
            ->assertJsonStructure([
                'data' => [['id', 'name', 'category', 'description', 'price', 'stock', 'image']],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
                'categories',
            ]);
    }

    public function test_products_endpoint_filters_by_query_and_category(): void
    {
        $this->seedProducts(3, 'Dress');
        ProductData::create([
            'nama_produk' => 'Jacket Denim',
            'kategori' => 'Outer',
            'deskripsi' => 'Denim biru',
            'harga' => 250000,
            'stok' => 3,
            'foto' => 'asset/home-asset/denim.png',
            'status_pengajuan' => 'disetujui',
        ]);

        $response = $this->getJson('/api/products?q=denim&category=Outer&per_page=8');

        $response->assertStatus(200)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Jacket Denim');
    }

    public function test_products_endpoint_clamps_out_of_range_per_page_and_page(): void
    {
        $this->seedProducts(3, 'Dress');

        $zeroPerPage = $this->getJson('/api/products?per_page=0&page=0');
        $zeroPerPage->assertStatus(200)
            ->assertJsonPath('meta.per_page', 1)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonCount(1, 'data');

        $hugePerPage = $this->getJson('/api/products?per_page=999&page=99');
        $hugePerPage->assertStatus(200)
            ->assertJsonPath('meta.per_page', 50)
            ->assertJsonPath('meta.total', 3);
    }
}
