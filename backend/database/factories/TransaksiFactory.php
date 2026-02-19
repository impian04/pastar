<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Barang;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaksi>
 */
class TransaksiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jumlah = $this->faker->numberBetween(1, 10);
        $harga = $this->faker->numberBetween(10000, 100000);
        
        // Generate invoice number
        $year = date('Y');
        $month = date('m');
        $random = $this->faker->unique()->numberBetween(1, 99999);
        $invoiceNumber = sprintf('INV/%s/%s/%05d', $year, $month, $random);

        return [
            'UserID' => User::factory(),
            'BarangID' => Barang::factory(),
            'TransaksiNomorInvoice' => $invoiceNumber,
            'TransaksiStatus' => $this->faker->randomElement(['Pending', 'Progress', 'Selesai', 'Ternilai']),
            'TransaksiJumlah' => $jumlah,
            'TransaksiTotalHarga' => $harga * $jumlah,
            'TransaksiAlamatPengiriman' => $this->faker->address,
            'TransaksiNamaPenerima' => $this->faker->name,
            'TransaksiTeleponPenerima' => $this->faker->phoneNumber,
            'TransaksiTipePembayaran' => $this->faker->randomElement(['Transfer Bank', 'COD', 'E-Wallet']),
            'TransaksiGambarBuktiPembayaran' => $this->faker->imageUrl(640, 480, 'business', true),
            'TransaksiKomentar' => $this->faker->sentence(10),
            'TransaksiRating' => $this->faker->numberBetween(1, 5),
        ];
    }
}
