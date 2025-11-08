<?php

// tests/Feature/PostingControllerTest.php

namespace Tests\Feature;

use App\Models\Posting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_postings()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        Posting::factory(5)->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/v1/posting');

        $response->assertStatus(200)
            ->assertJsonStructure(['status', 'data', 'meta']);
    }

    public function test_user_can_create_posting()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $data = [
            'title' => 'Test Job',
            'description' => 'Some text',
            'location' => 'Remote',
            'company' => 'Test Company',
            'type' => 'full-time',
        ];

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/v1/posting', $data);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'Test Job');
    }

    public function test_user_can_delete_posting()
    {
        /** @var \App\Models\User $user */
        $user = User::factory()->create();
        $posting = Posting::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->deleteJson("/api/v1/posting/{$posting->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Posting deleted']);
    }
}
