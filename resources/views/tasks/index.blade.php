<!DOCTYPE html>
<html>
<head>
    <title>Task Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Tasks Management System</h1>


    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form action="/tasks" method="POST" class="mb-4">
        @csrf

        <input
            type="text"
            name="title"
            class="form-control mb-2"
            placeholder="Task Title"
            required
        >

        <textarea
            name="description"
            class="form-control mb-2"
            placeholder="Description"
        ></textarea>

        <div class="mb-2">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
                <option value="">Uncategorized</option>
                <option value="">Project</option>
                <option value="">Exam Preparation</option>
                <option value="">Quiz</option>

            </select>
        </div>

        <div class="mb-2">
            <label class="form-label">Due Date</label>
            <input
                type="date"
                name="due_date"
                class="form-control"
                required
            >
        </div>

        <button class="btn btn-primary">
            Add Task
        </button>
    </form>

    @foreach($tasks as $task)

        <div class="card mb-2">
            <div class="card-body">

                <h5>{{ $task->title }}</h5>

                <p>{{ $task->description }}</p>

                <p>
                    <strong>Category:</strong>
                    {{ $task->category?->name ?? 'Uncategorized' }}
                </p>

                <p>
                    <strong>Due date:</strong>
                    {{ $task->due_date?->format('Y-m-d') }}
                </p>

                <a
                    href="/tasks/{{ $task->id }}/edit"
                    class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="/tasks/{{ $task->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                        Delete
                    </button>
                </form>

                <span class="badge bg-warning">
                    {{ $task->status }}
                </span>

            </div>
        </div>

    @endforeach

</div>

</body>
</html>