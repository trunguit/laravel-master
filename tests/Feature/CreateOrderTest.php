<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_rejects_zero_quantity(): void
    {
        $response = $this->postJson('/api/orders', [
            'product_id' => 1,
            'quantity' => 0,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity']);
    }
}
