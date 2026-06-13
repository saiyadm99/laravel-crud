<h1>Create Todo</h1>

<form action="/todos" method="POST">
  @csrf

  <input
    type="text"
    name="title"
    placeholder="Todo title"
  >

  @error('title')
    <p>{{ $message }}</p>
  @enderror

  <button>
    Save
  </button>
</form>