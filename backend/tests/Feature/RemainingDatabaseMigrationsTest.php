<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RemainingDatabaseMigrationsTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_members_can_start_with_no_messages_read(): void
    {
        $user = User::factory()->create();
        $conversationId = DB::table('conversations')->insertGetId(['type' => 'private']);

        DB::table('conversation_members')->insert([
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('conversation_members', [
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
            'last_read_at' => null,
        ]);
    }

    public function test_a_user_cannot_join_a_conversation_twice(): void
    {
        $user = User::factory()->create();
        $conversationId = DB::table('conversations')->insertGetId(['type' => 'private']);
        $membership = ['conversation_id' => $conversationId, 'user_id' => $user->id];
        DB::table('conversation_members')->insert($membership);

        $this->expectException(QueryException::class);

        DB::table('conversation_members')->insert($membership);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function missingReferences(): array
    {
        return [
            'membership conversation' => ['conversation_members', 'conversation_id'],
            'membership user' => ['conversation_members', 'user_id'],
            'message conversation' => ['messages', 'conversation_id'],
            'message author' => ['messages', 'user_id'],
        ];
    }

    #[DataProvider('missingReferences')]
    public function test_memberships_and_messages_require_existing_references(string $table, string $column): void
    {
        $user = User::factory()->create();
        $conversationId = DB::table('conversations')->insertGetId(['type' => 'private']);
        $record = [
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
        ];
        if ($table === 'messages') {
            $record['content'] = 'Hello';
        }
        $record[$column] = 999999;

        $this->expectException(QueryException::class);

        DB::table($table)->insert($record);
    }

    public function test_deleting_a_conversation_removes_messages_and_members_but_preserves_users(): void
    {
        $user = User::factory()->create();
        $conversationId = DB::table('conversations')->insertGetId(['type' => 'private']);
        DB::table('conversation_members')->insert([
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
        ]);
        DB::table('messages')->insert([
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
            'content' => 'Hello',
        ]);

        DB::table('conversations')->where('id', $conversationId)->delete();

        $this->assertDatabaseMissing('messages', ['conversation_id' => $conversationId]);
        $this->assertDatabaseMissing('conversation_members', ['conversation_id' => $conversationId]);
        $this->assertModelExists($user);
    }

    public function test_message_authors_cannot_be_deleted_while_messages_reference_them(): void
    {
        $user = User::factory()->create();
        $conversationId = DB::table('conversations')->insertGetId(['type' => 'private']);
        DB::table('messages')->insert([
            'conversation_id' => $conversationId,
            'user_id' => $user->id,
            'content' => 'Hello',
        ]);

        $this->expectException(QueryException::class);

        $user->delete();
    }

    public function test_visitors_can_leave_contact_messages_without_accounts(): void
    {
        DB::table('contact_messages')->insert([
            'name' => 'Visitor',
            'email' => 'visitor@example.com',
            'message' => 'Please contact me.',
        ]);

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'visitor@example.com',
            'phone' => null,
            'status' => 'new',
        ]);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_showcase_videos_are_active_and_ordered_by_default(): void
    {
        DB::table('showcase_media')->insert([
            'title' => 'Introduction',
            'platform' => 'youtube',
            'video_url' => 'https://www.youtube.com/watch?v=example',
        ]);

        $this->assertDatabaseHas('showcase_media', [
            'title' => 'Introduction',
            'description' => null,
            'is_active' => true,
            'sort_order' => 0,
        ]);
    }

    public function test_specialization_names_are_unique(): void
    {
        $specialization = ['name' => 'Video editor', 'description' => 'Video editing'];
        DB::table('specializations')->insert($specialization);

        $this->expectException(QueryException::class);

        DB::table('specializations')->insert($specialization);
    }
}
