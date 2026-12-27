<form method="POST" action="{{ $menuItem ? route('menuitems.update', $menuItem) : route('menuitems.store') }}">
    @csrf
    @if ($menuItem) @method('PUT') @endif
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $menuItem?->name) }}" required maxlength="255">
    @error('name')<div class="field-error">{{ $message }}</div>@enderror
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="3">{{ old('description', $menuItem?->description) }}</textarea>
    @error('description')<div class="field-error">{{ $message }}</div>@enderror
    <label for="price">Price</label>
    <input id="price" type="number" step="0.01" min="0.01" name="price" value="{{ old('price', $menuItem?->price) }}" required>
    @error('price')<div class="field-error">{{ $message }}</div>@enderror
    <label for="section_id">Section</label>
    <select id="section_id" name="section_id" required>
        <option value="">Choose a section</option>
        @foreach ($sections as $section)
            <option value="{{ $section->id }}" @selected(old('section_id', $menuItem?->section_id) == $section->id)>{{ $section->name }}</option>
        @endforeach
    </select>
    @error('section_id')<div class="field-error">{{ $message }}</div>@enderror
    <p class="actions"><button>{{ $menuItem ? 'Save changes' : 'Create menu item' }}</button><a href="{{ route('menuitems.index') }}">Cancel</a></p>
</form>
