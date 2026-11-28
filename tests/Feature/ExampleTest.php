<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_displays_the_responsive_title_screen(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('CASE 3')
            ->assertSee('MANAGEMENT SYSTEM')
            ->assertSee('Raihan Putra')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);

    }
}
