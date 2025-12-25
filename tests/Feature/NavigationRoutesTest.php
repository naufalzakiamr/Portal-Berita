<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationRoutesTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function home_route_works_correctly()
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
    }

    /** @test */
    public function login_route_works_for_guests()
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /** @test */
    public function register_route_works_for_guests()
    {
        $response = $this->get(route('register'));
        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    /** @test */
    public function about_route_works_correctly()
    {
        $response = $this->get(route('about'));
        $response->assertStatus(200);
    }

    /** @test */
    public function contact_route_works_correctly()
    {
        $response = $this->get(route('contact'));
        $response->assertStatus(200);
    }

    /** @test */
    public function authenticated_user_can_access_home()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get(route('home'));
        $response->assertStatus(200);
    }

    /** @test */
    public function authenticated_user_can_logout()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post(route('logout'));
        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }

    /** @test */
    public function login_redirects_authenticated_users()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get(route('login'));
        $response->assertRedirect(route('home'));
    }

    /** @test */
    public function register_redirects_authenticated_users()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->get(route('register'));
        $response->assertRedirect(route('home'));
    }
}