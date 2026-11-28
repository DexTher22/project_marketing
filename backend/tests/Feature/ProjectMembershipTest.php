<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProjectMembershipTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creators_can_join_multiple_projects_and_projects_can_have_multiple_creators(): void
    {
        $firstProjectId = $this->createProject();
        $secondProjectId = $this->createProject();
        $firstCreatorId = $this->createCreator();
        $secondCreatorId = $this->createCreator();

        DB::table('project_members')->insert([
            ['project_id' => $firstProjectId, 'creator_id' => $firstCreatorId],
            ['project_id' => $firstProjectId, 'creator_id' => $secondCreatorId],
            ['project_id' => $secondProjectId, 'creator_id' => $firstCreatorId],
        ]);

        $this->assertDatabaseCount('project_members', 3);
        $this->assertNotNull(DB::table('project_members')->value('joined_at'));
    }

    public function test_a_creator_cannot_join_the_same_project_twice(): void
    {
        $membership = [
            'project_id' => $this->createProject(),
            'creator_id' => $this->createCreator(),
        ];
        DB::table('project_members')->insert($membership);

        $this->expectException(QueryException::class);

        DB::table('project_members')->insert($membership);
    }

    public function test_a_user_without_a_creator_profile_cannot_join_a_project(): void
    {
        $projectId = $this->createProject();
        $user = User::factory()->create();

        $this->expectException(QueryException::class);

        DB::table('project_members')->insert([
            'project_id' => $projectId,
            'creator_id' => $user->id,
        ]);
    }

    public function test_a_creator_cannot_join_a_nonexistent_project(): void
    {
        $creatorId = $this->createCreator();

        $this->expectException(QueryException::class);

        DB::table('project_members')->insert([
            'project_id' => 999999,
            'creator_id' => $creatorId,
        ]);
    }

    public function test_deleting_a_project_removes_memberships_but_preserves_creators(): void
    {
        $projectId = $this->createProject();
        $creatorId = $this->createCreator();
        DB::table('project_members')->insert([
            'project_id' => $projectId,
            'creator_id' => $creatorId,
        ]);

        DB::table('projects')->where('id', $projectId)->delete();

        $this->assertDatabaseMissing('project_members', ['project_id' => $projectId]);
        $this->assertDatabaseHas('creators', ['user_id' => $creatorId]);
    }

    private function createCreator(): int
    {
        $user = User::factory()->create();
        DB::table('creators')->insert([
            'user_id' => $user->id,
            'full_name' => 'Test Creator',
        ]);

        return $user->id;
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
            'description' => 'An advertisement for testing project memberships.',
        ]);

        return DB::table('projects')->insertGetId(['advertisement_id' => $advertisementId]);
    }
}
