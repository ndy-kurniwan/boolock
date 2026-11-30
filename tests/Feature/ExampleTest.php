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
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('id="layoutAuthentication"', false)
            ->assertSee('templateBoolock/dist/css/styles.css', false);
    }
}
