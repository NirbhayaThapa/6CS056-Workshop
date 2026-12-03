@extends('layouts.app')


@section('content')


    <h1>Task Manager</h1>


    <p>Laravel + SQLite + JavaScript Fetch</p>


    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif


    @if($errors->any())
        <div class="alert" style="background:#fee2e2">


            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>


        </div>
    @endif


    <h2>Create Task</h2>


    <form method="POST" action="{{ route('tasks.store') }}">


        @csrf


        <input
            type="text"
            name="title"
            placeholder="Task title"
            required
        >


        <textarea
            name="description"
            placeholder="Task description"
        ></textarea>


        <select name="status">


            <option value="pending">Pending</option>


            <option value="in_progress">In Progress</option>


            <option value="completed">Completed</option>


        </select>


        <input
            type="date"
            name="due_date"
        >


        <button type="submit" class="btn-primary">
            Create Task
        </button>


    </form>


    <hr>


    <h2>Tasks</h2>


    <input
        type="search"
        id="search"
        placeholder="Search tasks..."
    >


    <table>


        <thead>


            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Actions</th>
            </tr>


        </thead>


        <tbody>


            @forelse($tasks as $task)


                <tr data-task-id="{{ $task->id }}">


                    <td>
                        <strong>{{ $task->title }}</strong>
                    </td>


                    <td>
                        <span class="badge badge-{{ $task->status }}">
                            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                        </span>
                    </td>


                    <td>
                        {{ $task->due_date
                            ? \Carbon\Carbon::parse($task->due_date)->format('M d, Y')
                            : 'Not set' }}
                    </td>


                    <td>


                        <div class="actions">


                            <button
                                type="button"
                                class="btn-danger"
                                data-id="{{ $task->id }}"
                                onclick="openDeleteModal(this)"
                            >
                                Delete
                            </button>


                        </div>


                    </td>


                </tr>


            @empty


                <tr>


                    <td colspan="4">


                        <div class="empty-state">
                            <h3>No tasks yet</h3>
                            <p>Create your first task above.</p>
                        </div>


                    </td>


                </tr>


            @endforelse


        </tbody>


    </table>


    <!-- Delete Confirmation Modal -->


    <div id="task-modal" class="modal">


        <div class="modal-content">


            <div class="modal-header">


                <h2>Confirm Delete</h2>


                <button
                    type="button"
                    class="modal-close"
                    aria-label="Close"
                >
                    &times;
                </button>


            </div>


            <div class="modal-body">


                <!-- Dynamic content loaded using Fetch -->1


            </div>


        </div>


    </div>


@endsection


@push('scripts')


    <script src="{{ asset('js/tasks.js') }}"></script>


@endpush