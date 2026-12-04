<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Bekijk de spelregels');
    }

    public function test_spelregels_page_shows_rules_for_each_category(): void
    {
        $this->get('/spelregels')
            ->assertOk()
            ->assertSee('Onderbouw')
            ->assertSee('30 x 20 meter')
            ->assertSee('5 (4 veldspelers en 1 keeper)')
            ->assertSee('Bovenbouw')
            ->assertSee('40 x 20 meter')
            ->assertSee('6 (5 veldspelers en 1 keeper)');
    }
}
