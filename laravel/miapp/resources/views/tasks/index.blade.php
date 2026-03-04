<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tareas</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: Arial; max-width: 600px; margin: 30px auto;">
  <h2>Lista de tareas</h2>

  <form method="post" action="{{ route('tasks.store') }}" style="display:flex; gap:8px;">
    @csrf
    <input name="title" placeholder="Nueva tarea..." style="flex:1; padding:8px;">
    <button type="submit">Añadir</button>
  </form>

  @error('title')
    <p style="color:red;">{{ $message }}</p>
  @enderror

  <ul style="margin-top:20px;">
    @foreach ($tasks as $task)
      <li style="margin:8px 0; display:flex; gap:8px; align-items:center;">
        <form method="post" action="{{ route('tasks.toggle', $task) }}">
          @csrf
          @method('PATCH')
          <button type="submit">{{ $task->done ? '✅' : '⬜' }}</button>
        </form>

        <span style="{{ $task->done ? 'text-decoration:line-through;' : '' }}">
          {{ $task->title }}
        </span>

        <form method="post" action="{{ route('tasks.destroy', $task) }}" style="margin-left:auto;">
          @csrf
          @method('DELETE')
          <button type="submit">🗑️</button>
        </form>
      </li>
    @endforeach
  </ul>
</body>
</html>