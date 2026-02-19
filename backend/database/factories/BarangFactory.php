<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Barang>
 */
class BarangFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $kategoris = [
            'Elektronik',
            'Fashion & Pakaian',
            'Makanan & Minuman',
            'Kesehatan & Kecantikan',
            'Hobi & Olahraga',
            'Rumah Tangga',
            'Buku & Alat Tulis',
            'Otomotif',
            'Mainan & Bayi',
            'Peralatan Kantor'
        ];

        return [
            'UserID' => User::factory(),
            'BarangNama' => $this->faker->words(3, true),
            'BarangKategori' => $this->faker->randomElement($kategoris),
            'BarangHarga' => $this->faker->numberBetween(10000, 1000000),
            'BarangStok' => $this->faker->numberBetween(0, 100),
            'BarangGambar' => $this->faker->imageUrl(640, 480, 'products', true),
            'BarangDeskripsi' => $this->faker->sentence(10),
            'BarangValidasiAdmin' => $this->faker->randomElement(['Pending', 'Accepted', 'Declined']),
        ];
    }
}
