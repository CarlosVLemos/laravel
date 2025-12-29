<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_all_users()
    {
        $user = User::factory()->create();
        User::factory()->count(5)->create();

        $response = $this->actingAs($user)->getJson('/users');

        $response->assertOk();
        $response->assertJsonCount(6);
    }

    public function test_can_create_a_user()
    {
        $user = User::factory()->create();
        $newUserData = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => 'password123',
        ];

        $response = $this->actingAs($user)->postJson('/users', $newUserData);

        $response->assertCreated();
        $response->assertJsonFragment(['name' => 'John Doe']);
        $this->assertDatabaseHas('users', ['email' => 'john.doe@example.com']);
    }

    public function test_can_get_a_single_user()
    {
        $user = User::factory()->create();
        $targetUser = User::factory()->create();

        $response = $this->actingAs($user)->getJson("/users/{$targetUser->id}");

        $response->assertOk();
        $response->assertJsonFragment(['email' => $targetUser->email]);
    }

    public function test_can_update_a_user()
    {
        $user = User::factory()->create();
        $targetUser = User::factory()->create();

        $updateData = ['name' => 'Jane Doe'];

        $response = $this->actingAs($user)->putJson("/users/{$targetUser->id}", $updateData);

        $response->assertOk();
        $response->assertJsonFragment(['name' => 'Jane Doe']);
        $this->assertDatabaseHas('users', ['id' => $targetUser->id, 'name' => 'Jane Doe']);
    }

    public function test_can_delete_a_user()
    {
        $user = User::factory()->create();
        $targetUser = User::factory()->create();

        $response = $this->actingAs($user)->deleteJson("/users/{$targetUser->id}");

        $response->assertNoContent();
        $this->assertDatabaseMissing('users', ['id' => $targetUser->id]);
    }

    public function test_unauthenticated_user_cannot_access_user_routes()
    {
        $this->getJson('/users')->assertUnauthorized();
        $this->postJson('/users', [])->assertUnauthorized();
        $this->getJson('/users/1')->assertUnauthorized();
        $this->putJson('/users/1', [])->assertUnauthorized();
        $this->deleteJson('/users/1')->assertUnauthorized();
    }
}
