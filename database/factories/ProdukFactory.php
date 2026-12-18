<?php

namespace Database\Factories;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Produk>
 */
class ProdukFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_produk' => fake()->words(2, true),
            'harga' => fake()->numberBetween(10000, 10000000),
            'stok' => fake()->numberBetween(0, 100),
        ];
    }
}