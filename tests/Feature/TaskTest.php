<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_can_view_tasks_index()
    {
        Task::factory()->count(3)->create(['user_id' => $this->user->id]);

        $response = $this->get(route('tasks.index'));

        $response->assertStatus(200);
        $response->assertViewIs('tasks.index');
        $response->assertViewHas('tasks');
    }

    public function test_can_view_create_task_form()
    {
        $response = $this->get(route('tasks.create'));

        $response->assertStatus(200);
        $response->assertViewIs('tasks.create');
    }

    public function test_can_create_task()
    {
        $taskData = [
            'title' => 'Test Task',
            'description' => 'This is a test task description',
            'status' => 'pending',
            'priority' => 'high',
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ];

        $response = $this->post(route('tasks.store'), $taskData);

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'title' => 'Test Task',
            'status' => 'pending',
            'priority' => 'high',
        ]);
    }

    public function test_task_title_is_required()
    {
        $taskData = [
            'description' => 'Description without title',
            'status' => 'pending',
            'priority' => 'medium',
        ];

        $response = $this->post(route('tasks.store'), $taskData);

        $response->assertSessionHasErrors('title');
    }

    public function test_can_view_single_task()
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('tasks.show', $task));

        $response->assertStatus(200);
        $response->assertViewIs('tasks.show');
        $response->assertViewHas('task');
        $response->assertSee($task->title);
    }

    public function test_can_view_edit_task_form()
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('tasks.edit', $task));

        $response->assertStatus(200);
        $response->assertViewIs('tasks.edit');
        $response->assertViewHas('task');
    }

    public function test_can_update_task()
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $updatedData = [
            'title' => 'Updated Task Title',
            'description' => 'Updated description',
            'status' => 'in_progress',
            'priority' => 'high',
        ];

        $response = $this->put(route('tasks.update', $task), $updatedData);

        $response->assertRedirect(route('tasks.show', $task));
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Task Title',
            'status' => 'in_progress',
        ]);
    }

    public function test_can_delete_task()
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $response = $this->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_can_mark_task_as_completed()
    {
        $task = Task::factory()->pending()->create(['user_id' => $this->user->id]);

        $response = $this->post(route('tasks.complete', $task));

        $response->assertRedirect();
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);

        $task->refresh();
        $this->assertNotNull($task->completed_at);
    }

    public function test_can_filter_tasks_by_status()
    {
        Task::factory()->pending()->create(['user_id' => $this->user->id]);
        Task::factory()->completed()->create(['user_id' => $this->user->id]);

        $response = $this->get(route('tasks.index', ['status' => 'pending']));

        $response->assertStatus(200);
    }

    public function test_can_search_tasks()
    {
        Task::factory()->create([
            'user_id' => $this->user->id,
            'title' => 'Unique Search Term',
        ]);

        $response = $this->get(route('tasks.index', ['search' => 'Unique']));

        $response->assertStatus(200);
        $response->assertSee('Unique Search Term');
    }
}
