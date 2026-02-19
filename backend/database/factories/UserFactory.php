<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userRole = $this->faker->randomElement(['Pembeli', 'Penjual']);
        return [
            'UserNama' => $this->faker->name,
            'UserNamaToko' => $userRole === 'Penjual' ? $this->faker->company : null,
            'UserRole' => $userRole,
            'UserSellerStatus' => $userRole === 'Penjual' ? $this->faker->randomElement(['Aktif', 'Nonaktif', 'None']) : 'None',
            'UserEmail' => $this->faker->unique()->safeEmail,
            'UserPassword' => bcrypt('password'),
            'UserNomorTelepon' => $this->faker->phoneNumber,
            'UserAlamat' => $this->faker->address,
            'UserGambar' => $this->faker->imageUrl(200, 200, 'people', true),
        ];
    }
}
