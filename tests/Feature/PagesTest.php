<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesUsers;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use CreatesUsers, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_about_page_loads(): void
    {
        $this->get('/about')->assertOk()->assertSee('About IndieHub');
    }

    public function test_missing_pages_show_the_friendly_404(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound()->assertSee('Page not found');
    }

    public function test_forbidden_admin_access_shows_the_friendly_403(): void
    {
        $this->actingAs($this->makePlayer())
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('not allowed');
    }
}
