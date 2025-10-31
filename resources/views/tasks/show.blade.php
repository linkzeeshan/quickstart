@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="page-header">
    <h2>Task Details</h2>
    <div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back to Tasks</a>
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-primary">Edit Task</a>
    </div>
</div>

<div class="task-detail">
    <div class="task-detail-header">
        <h1>{{ $task->title }}</h1>
        <div class="badges">
            <span class="badge badge-{{ $task->priority }}">{{ ucfirst($task->priority) }} Priority</span>
            <span class="badge badge-status-{{ $task->status }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
        </div>
    </div>

    <div class="task-detail-body">
        <div class="detail-section">
            <h3>Description</h3>
            <p>{{ $task->description ?? 'No description provided.' }}</p>
        </div>

        <div class="detail-section">
            <h3>Task Information</h3>
            <table class="info-table">
                <tr>
                    <th>Status:</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                </tr>
                <tr>
                    <th>Priority:</th>
                    <td>{{ ucfirst($task->priority) }}</td>
                </tr>
                <tr>
                    <th>Created By:</th>
                    <td>{{ $task->user->name ?? 'Unknown' }}</td>
                </tr>
                <tr>
                    <th>Created At:</th>
                    <td>{{ $task->created_at->format('M d, Y h:i A') }}</td>
                </tr>
                <tr>
                    <th>Last Updated:</th>
                    <td>{{ $task->updated_at->format('M d, Y h:i A') }}</td>
                </tr>
                @if($task->due_date)
                <tr>
                    <th>Due Date:</th>
                    <td>{{ $task->due_date->format('M d, Y') }}</td>
                </tr>
                @endif
                @if($task->completed_at)
                <tr>
                    <th>Completed At:</th>
                    <td>{{ $task->completed_at->format('M d, Y h:i A') }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <div class="task-detail-actions">
        @if($task->status !== 'completed')
            <form method="POST" action="{{ route('tasks.complete', $task) }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success">Mark as Completed</button>
            </form>
        @endif

        <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this task?')">
                Delete Task
            </button>
        </form>
    </div>
</div>
@endsection
