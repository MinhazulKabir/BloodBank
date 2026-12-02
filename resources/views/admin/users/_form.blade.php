<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="name" class="form-label fw-semibold">Full Name *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="email" class="form-label fw-semibold">Email Address *</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="password" class="form-label fw-semibold">Password{{ empty($user) ? ' *' : '' }}</label>
        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ empty($user) ? 'required' : '' }}>
        @if(!empty($user))
            <div class="form-text">Leave blank to keep existing password.</div>
        @endif
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="role_id" class="form-label fw-semibold">Role *</label>
        <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
            <option value="">Please select a role</option>
            @foreach($roles as $id => $title)
                <option value="{{ $id }}" {{ (string) old('role_id', $user->role_id ?? '') === (string) $id ? 'selected' : '' }}>
                    {{ $title }}
                </option>
            @endforeach
        </select>
        @error('role_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
