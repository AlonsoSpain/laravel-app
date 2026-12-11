<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Todo List</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f3f4f6; margin: 0; padding: 2rem 1rem; }
        .card { max-width: 520px; margin: 0 auto; background: #fff; border-radius: 12px; padding: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        h1 { margin-top: 0; }
        form.add { display: flex; gap: .5rem; margin-bottom: 1rem; }
        input[type=text] { flex: 1; padding: .6rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; }
        button { cursor: pointer; border: 0; border-radius: 8px; padding: .6rem .9rem; font-size: .95rem; }
        .primary { background: #2563eb; color: #fff; }
        .danger { background: #fee2e2; color: #b91c1c; }
        ul { list-style: none; padding: 0; margin: 0; }
        li { display: flex; align-items: center; gap: .5rem; padding: .6rem 0; border-bottom: 1px solid #e5e7eb; }
        li .title { flex: 1; }
        li.done .title { text-decoration: line-through; color: #9ca3af; }
        .toggle { background: #e5e7eb; }
        .error { color: #b91c1c; margin-bottom: .5rem; }
        .empty { color: #6b7280; text-align: center; padding: 1rem 0; }
    </style>
</head>
<body>
<div class="card">
    <h1>Todo List by Alonso Nunez</h1>

    @error('title')
        <div class="error">{{ $message }}</div>
    @enderror

    <form class="add" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <input type="text" name="title" placeholder="Nueva tarea..." value="{{ old('title') }}" autofocus>
        <button class="primary" type="submit">Añadir</button>
    </form>

    <ul>
        @forelse ($tasks as $task)
            <li class="{{ $task->completed ? 'done' : '' }}">
                <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                    @csrf @method('PATCH')
                    <button class="toggle" type="submit">{{ $task->completed ? '↩' : '✓' }}</button>
                </form>
                <span class="title">{{ $task->title }}</span>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                    @csrf @method('DELETE')
                    <button class="danger" type="submit">Borrar</button>
                </form>
            </li>
        @empty
            <li class="empty">No hay tareas todavía.</li>
        @endforelse
    </ul>
</div>
</body>
</html>
