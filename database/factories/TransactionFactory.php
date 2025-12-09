<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['income', 'expense']);
        $category = Category::where('type', $type)->inRandomOrder()->first()
            ?? Category::factory()->create(['type' => $type]);
        $person = Person::inRandomOrder()->first() ?? Person::factory()->create();

        return [
            'name' => $person->name,
            'person_id' => $person->id,
            'date' => $this->faker->dateTimeBetween('-3 months', 'now')->format('Y-m-d'),
            'amount' => $this->faker->numberBetween(10000, 1000000),
            'type' => $category->type,
            'category_id' => $category->id,
            'description' => $this->faker->sentence(6),
        ];
    }
}
