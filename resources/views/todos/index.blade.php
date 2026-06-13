<h1>Todos</h1>

@if(session('success'))
  <p>{{ session('success') }}</p>
@endif

<a href="/todos/create">
  Add Todo
</a>

<ul>
  @foreach($todos as $todo)
    <li>
      {{ $todo->title }}

      <a href="/todos/{{ $todo->id }}/edit">
        Edit
      </a>

      <form
        action="/todos/{{ $todo->id }}"
        method="POST"
      >
        @csrf
        @method('DELETE')

        <button>
          Delete
        </button>
      </form>
    </li>
  @endforeach
</ul>