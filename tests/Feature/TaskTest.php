<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user  = User::factory()->create(['role' => 'user']);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    /** @test */
    public function user_can_view_their_tasks()
    {
        Task::factory()->count(3)->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get(route('tasks.index'));

        $response->assertOk();
        $response->assertViewHas('tasks');
    }

    /** @test */
    public function user_can_create_a_task()
    {
        $category = Category::factory()->create();

        $taskData = [
            'title'       => 'Test Task Baru',
            'description' => 'Deskripsi tugas test',
            'priority'    => 'high',
            'status'      => 'pending',
            'category_id' => $category->id,
            'due_date'    => now()->addDays(7)->format('Y-m-d'),
        ];

        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), $taskData);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'title'   => 'Test Task Baru',
            'user_id' => $this->user->id,
        ]);
    }

    /** @test */
    public function task_title_is_required()
    {
        $response = $this->actingAs($this->user)
            ->post(route('tasks.store'), ['title' => '']);

        $response->assertSessionHasErrors('title');
    }

    /** @test */
    public function user_cannot_edit_others_task()
    {
        $otherUser = User::factory()->create();
        $task      = Task::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)
            ->get(route('tasks.edit', $task));

        $response->assertForbidden();
    }

    /** @test */
    public function admin_can_access_admin_panel()
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.dashboard'));

        $response->assertOk();
    }

    /** @test */
    public function regular_user_cannot_access_admin_panel()
    {
        $response = $this->actingAs($this->user)
            ->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    /** @test */
    public function user_can_complete_their_task()
    {
        $task = Task::factory()->create([
            'user_id' => $this->user->id,
            'status'  => 'pending',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('tasks.complete', $task));

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'id'     => $task->id,
            'status' => 'completed',
        ]);
    }
}
