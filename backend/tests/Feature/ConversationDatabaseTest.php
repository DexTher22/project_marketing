<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ConversationDatabaseTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_multiple_private_conversations_can_exist_without_a_project(): void
    {
        DB::table('conversations')->insert([
            ['project_id' => null],
            ['project_id' => null],
        ]);

        $this->assertDatabaseCount('conversations', 2);
        $this->assertDatabaseHas('conversations', [
            'project_id' => null,
            'type' => 'private',
        ]);
    }

    public function test_a_project_cannot_have_multiple_conversations(): void
    {
        $projectId = $this->createProject();
        DB::table('conversations')->insert([
            'project_id' => $projectId,
            'type' => 'project',
        ]);

        $this->expectException(QueryException::class);

        DB::table('conversations')->insert([
            'project_id' => $projectId,
            'type' => 'project',
        ]);
    }

    public function test_a_conversation_cannot_reference_a_nonexistent_project(): void
    {
        $this->expectException(QueryException::class);

        DB::table('conversations')->insert([
            'project_id' => 999999,
            'type' => 'project',
        ]);
    }

    public function test_deleting_a_project_preserves_its_conversation(): void
    {
        $projectId = $this->createProject();
        $conversationId = DB::table('conversations')->insertGetId([
            'project_id' => $projectId,
            'type' => 'project',
        ]);

        DB::table('projects')->where('id', $projectId)->delete();

        $this->assertDatabaseHas('conversations', [
            'id' => $conversationId,
            'project_id' => null,
        ]);
    }

    private function createProject(): int
    {
        $user = User::factory()->create(['role' => 'advertiser']);
        DB::table('advertisers')->insert([
            'user_id' => $user->id,
            'name' => 'Test Advertiser',
        ]);
        $advertisementId = DB::table('advertisements')->insertGetId([
            'advertiser_id' => $user->id,
            'title' => 'Test Advertisement',
            'description' => 'An advertisement for testing project conversations.',
        ]);

        return DB::table('projects')->insertGetId(['advertisement_id' => $advertisementId]);
    }
}
