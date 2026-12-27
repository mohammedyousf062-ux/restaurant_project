<form method="POST" action="{{ $section ? route('sections.update', $section) : route('sections.store') }}">
    @csrf
    @if ($section) @method('PUT') @endif
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $section?->name) }}" required maxlength="255">
    @error('name')<div class="field-error">{{ $message }}</div>@enderror
    <p class="actions"><button>{{ $section ? 'Save changes' : 'Create section' }}</button><a href="{{ route('sections.index') }}">Cancel</a></p>
</form>
