<form method="POST" action="{{ $employee ? route('employees.update', $employee) : route('employees.store') }}">
    @csrf
    @if ($employee) @method('PUT') @endif
    <label for="name">Name</label>
    <input id="name" name="name" value="{{ old('name', $employee?->name) }}" required maxlength="255">
    @error('name')<div class="field-error">{{ $message }}</div>@enderror
    <label for="role">Role</label>
    <select id="role" name="role" required>
        @foreach (['admin' => 'Admin', 'operation' => 'Operation'] as $value => $label)
            <option value="{{ $value }}" @selected(old('role', $employee?->role ?? 'operation') === $value)>{{ $label }}</option>
        @endforeach
    </select>
    @error('role')<div class="field-error">{{ $message }}</div>@enderror
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="{{ old('email', $employee?->email) }}" required maxlength="255">
    @error('email')<div class="field-error">{{ $message }}</div>@enderror
    <label for="password">Password {{ $employee ? '(leave blank to keep current password)' : '' }}</label>
    <input id="password" type="password" name="password" @required(!$employee) minlength="8">
    @error('password')<div class="field-error">{{ $message }}</div>@enderror
    <p class="actions"><button>{{ $employee ? 'Save changes' : 'Create employee' }}</button><a href="{{ route('employees.index') }}">Cancel</a></p>
</form>
