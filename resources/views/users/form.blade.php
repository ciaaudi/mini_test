<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label required">Name</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label required">Email Address</label>
        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="role" class="form-label required">Role</label>
        <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
            <option value="admin" @selected(old('role', $user->role ?: 'staff') === 'admin')>Admin</option>
            <option value="staff" @selected(old('role', $user->role ?: 'staff') === 'staff')>Staff</option>
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" @checked(old('is_active', $user->exists ? $user->is_active : true))>
            <label for="is_active" class="form-check-label">Active User</label>
        </div>
    </div>
    <div class="col-md-6">
        <label for="password" class="form-label {{ $user->exists ? '' : 'required' }}">Password</label>
        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" {{ $user->exists ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label {{ $user->exists ? '' : 'required' }}">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" {{ $user->exists ? '' : 'required' }}>
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> Save User
    </button>
</div>
