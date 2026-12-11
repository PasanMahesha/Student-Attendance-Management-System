<?php

namespace Database\Factories;

use App\Models\Batch;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'batch_id' => fn () => Batch::query()->inRandomOrder()->value('id') ?? Batch::factory(),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'contact_no' => fake()->numerify('07########'),
            'address' => fake()->address(),
            'qr_token' => (string) Str::uuid(),
        ];
    }
}
