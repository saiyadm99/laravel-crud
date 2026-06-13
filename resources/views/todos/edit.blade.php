<h1>Edit Todo</h1>

<form
  action="/todos/{{ $todo->id }}"
  method="POST"
>
  @csrf
  @method('PUT')

  <input
    type="text"
    name="title"
    value="{{ $todo->title }}"
  >

  @error('title')
    <p>{{ $message }}</p>
  @enderror

  <button>
    Update
  </button>
</form>