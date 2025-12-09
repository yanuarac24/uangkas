<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Person;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_see_transactions_list(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['type' => 'income']);
        $person = Person::factory()->create(['name' => 'Rina']);
        $transaction = Transaction::factory()->create([
            'name' => 'Sample Income',
            'type' => 'income',
            'category_id' => $category->id,
            'person_id' => $person->id,
        ]);

        $response = $this->actingAs($user)->get('/transactions');

        $response->assertStatus(200)
            ->assertSee('Sample Income');
    }

    public function test_user_can_create_transaction(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create(['type' => 'expense']);
        $person = Person::factory()->create();

        $payload = [
            'date' => now()->toDateString(),
            'amount' => 50000,
            'type' => 'expense',
            'category_id' => $category->id,
            'person_id' => $person->id,
            'description' => 'Nasi padang',
        ];

        $response = $this->actingAs($user)->post('/transactions', $payload);

        $response->assertRedirect('/transactions');
        $this->assertDatabaseHas('transactions', [
            'name' => 'Makan siang',
            'amount' => 50000,
        ]);
    }
}
