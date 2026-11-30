<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'firstname' => fake()->firstName(),
            'lastname'  => fake()->lastName(),
            // we replace dots to pass alpha_dash validation in controller!
            'username'  => Str::replace('.', '', fake()->unique()->userName()),
            'email'     => fake()->unique()->safeEmail(),
            // Why a fixed value? Because tests need a known password.
            'password'  => bcrypt('password'),
            'phone'     => fake()->optional()->phoneNumber(),
            'avatar'    => fake()->optional()->imageUrl(),
            'role'      => 'user',
            'status'    => 'active',
            'bio'       => fake()->optional()->paragraph(),
        ];
    }

    public function admin(): static
    {
        // A "state" is a way to overlay modifications on top of definition().
        // fn () => [...] is: An arrow function — a super-short function.
        return $this->state(fn () => ['role' => 'admin']);
    }

    public function suspended(): static
    {
        return $this->state(fn () => ['status' => 'suspended']);
    }

    public function verified(): static
    {
        return $this->state(fn () => ['email_verified_at' => now()]);
    }
}
