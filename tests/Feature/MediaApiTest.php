<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_index_and_title_search_return_resources(): void
    {
        Media::query()->create([
            'title' => 'Frieren',
            'description' => 'Fantasy journey.',
            'year' => 2023,
            'genre' => 'Fantasy',
            'episodes' => 28,
        ]);
        Media::query()->create([
            'title' => 'Haikyu',
            'description' => 'Volleyball team.',
            'year' => 2014,
            'genre' => 'Sports',
            'episodes' => 25,
        ]);

        $this->getJson('/api/media?q=frie')
            ->assertOk()
            ->assertJsonPath('data.0.type', 'media')
            ->assertJsonPath('data.0.attributes.title', 'Frieren')
            ->assertJsonCount(1, 'data');
    }

    public function test_media_can_be_created_updated_and_deleted(): void
    {
        $payload = [
            'title' => 'New Anime',
            'description' => 'A sample description.',
            'year' => 2024,
            'genre' => 'Adventure',
            'episodes' => 12,
        ];

        $this->postJson('/api/media', $payload)
            ->assertCreated()
            ->assertJsonPath('data.attributes.title', 'New Anime');

        $media = Media::query()->where('title', 'New Anime')->firstOrFail();

        $this->patchJson('/api/media/' . $media->id, ['episodes' => 13])
            ->assertOk()
            ->assertJsonPath('data.attributes.episodes', 13);

        $this->deleteJson('/api/media/' . $media->id)->assertNoContent();
        $this->assertDatabaseMissing('media', ['id' => $media->id]);
    }

    public function test_create_media_validation_rejects_duplicate_titles_and_bad_fields(): void
    {
        Media::query()->create([
            'title' => 'Existing Anime',
            'description' => 'Existing.',
            'year' => 2022,
            'genre' => 'Drama',
            'episodes' => 10,
        ]);

        $this->postJson('/api/media', [
            'title' => 'Existing Anime',
            'description' => '',
            'year' => 1800,
            'genre' => 'Drama',
            'episodes' => 0,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'description', 'year', 'episodes']);
    }

    public function test_user_can_add_list_and_remove_media_from_collection(): void
    {
        $user = User::factory()->create();
        $media = Media::query()->create([
            'title' => 'Collection Anime',
            'description' => 'Collection test.',
            'year' => 2020,
            'genre' => 'Action',
            'episodes' => 12,
        ]);

        $this->postJson('/api/users/' . $user->id . '/collection', ['media_id' => $media->id])
            ->assertCreated()
            ->assertJsonPath('data.relationships.media.0.id', $media->id);

        $this->getJson('/api/users/' . $user->id . '/collection')
            ->assertOk()
            ->assertJsonPath('data.relationships.media.0.attributes.title', 'Collection Anime');

        $this->deleteJson('/api/users/' . $user->id . '/collection/' . $media->id)
            ->assertNoContent();
        $this->assertDatabaseMissing('media_user', ['user_id' => $user->id, 'media_id' => $media->id]);
    }

    public function test_duplicate_collection_membership_is_rejected(): void
    {
        $user = User::factory()->create();
        $media = Media::query()->create([
            'title' => 'Duplicate Test',
            'description' => 'Collection test.',
            'year' => 2020,
            'genre' => 'Action',
            'episodes' => 12,
        ]);
        $user->media()->attach($media);

        $this->postJson('/api/users/' . $user->id . '/collection', ['media_id' => $media->id])
            ->assertStatus(409)
            ->assertJsonPath('message', 'Media sudah ada di koleksi pengguna.');
    }
}
