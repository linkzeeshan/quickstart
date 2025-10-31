@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
<div class="page-header">
    <h2>All Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create New Task</a>
</div>

<div class="filters">
    <form method="GET" action="{{ route('tasks.index') }}">
        <input type="text" name="search" placeholder="Search tasks..." value="{{ request('search') }}">
        
        <select name="status">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <select name="priority">
            <option value="">All Priority</option>
            <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
            <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
            <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
        </select>

        <button type="submit" class="btn btn-secondary">Filter</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Clear</a>
    </form>
</div>

@if($tasks->count() > 0)
    <div class="tasks-grid">
        @foreach($tasks as $task)
            <div class="task-card priority-{{ $task->priority }} status-{{ $task->status }}">
                <div class="task-header">
                    <h3>{{ $task->title }}</h3>
                    <span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }}</span>
                </div>
                
                <p class="task-description">{{ Str::limit($task->description, 100) }}</p>
                
                <div class="task-meta">
                    <span class="status-badge status-{{ $task->status }}">
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </span>
                    @if($task->due_date)
                        <span class="due-date">Due: {{ $task->due_date->format('M d, Y') }}</span>
                    @endif
                </div>

                <div class="task-actions">
                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-sm btn-primary">View</a>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-secondary">Edit</a>
                    
                    @if($task->status !== 'completed')
                        <form method="POST" action="{{ route('tasks.complete', $task) }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">Complete</button>
                        </form>
                    @endif
                    
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $tasks->links() }}
    </div>
@else
    <div class="empty-state">
        <p>No tasks found. <a href="{{ route('tasks.create') }}">Create your first task</a></p>
    </div>
@endif
@endsection
