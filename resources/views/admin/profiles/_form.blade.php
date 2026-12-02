<div class="row g-3">
    <div class="col-12">
        @if (!empty($profile) && $profile->thumb_url)
            <div class="mb-2">
                <a href="{{ $profile->picture_url }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $profile->thumb_url }}" alt="{{ $profile->name }}" class="img-thumbnail" style="max-height: 96px;">
                </a>
            </div>
        @endif
        <label for="profile_picture" class="form-label fw-semibold">Profile Picture</label>
        <input type="file" id="profile_picture" name="profile_picture" class="form-control @error('profile_picture') is-invalid @enderror" accept="image/*">
        <div class="form-text">Optional photo (max 2MB; automatically resized and thumbnailed).</div>
        @error('profile_picture')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="name" class="form-label fw-semibold">Full Name *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $profile->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Donor's full name" required>
        <div class="form-text">Minimum 3 characters.</div>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="phone_number" class="form-label fw-semibold">Phone Number *</label>
        <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $profile->phone_number ?? '') }}" class="form-control @error('phone_number') is-invalid @enderror" placeholder="+8801XXXXXXXXX" required>
        @error('phone_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="email" class="form-label fw-semibold">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email', $profile->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="name@example.com">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="facebook_url" class="form-label fw-semibold">Facebook Profile URL</label>
        <input type="text" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $profile->facebook_url ?? '') }}" class="form-control @error('facebook_url') is-invalid @enderror" placeholder="https://facebook.com/username">
        @error('facebook_url')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold d-block">Blood Group *</label>
        @php
            $selectedGroup = old('blood_group', isset($profile) ? $profile->blood_group->value : '');
        @endphp
        <div class="row g-2">
            @foreach(\App\Enums\BloodGroup::options() as $code => $label)
                <div class="col-3">
                    <input type="radio" class="btn-check" name="blood_group" id="bg_{{ $code }}" value="{{ $code }}" {{ $selectedGroup === $code ? 'checked' : '' }} required>
                    <label class="btn btn-outline-danger w-100 btn-sm fw-bold" for="bg_{{ $code }}">{{ $label }}</label>
                </div>
            @endforeach
        </div>
        @error('blood_group')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label class="form-label fw-semibold d-block">Availability Status *</label>
        @php
            $selectedStatus = strtolower((string) old('status', isset($profile) ? $profile->status->value : \App\Enums\DonorStatus::Available->value));
        @endphp
        <div class="btn-group w-100" role="group" aria-label="Availability status">
            @foreach(\App\Enums\DonorStatus::options() as $value => $label)
                <input type="radio" class="btn-check" name="status" id="status_{{ $value }}" value="{{ $value }}" {{ $selectedStatus === $value ? 'checked' : '' }} required>
                <label class="btn {{ $value === 'available' ? 'btn-outline-success' : 'btn-outline-secondary' }} fw-semibold" for="status_{{ $value }}">
                    {{ $label }}
                </label>
            @endforeach
        </div>
        @error('status')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="last_donation" class="form-label fw-semibold">Last Donation Date</label>
        <input type="date" id="last_donation" name="last_donation" value="{{ old('last_donation', isset($profile) ? $profile->last_donation_input : '') }}" max="{{ now()->format('Y-m-d') }}" class="form-control @error('last_donation') is-invalid @enderror">
        @error('last_donation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="location" class="form-label fw-semibold">Location / Area *</label>
        <input type="text" id="location" name="location" value="{{ old('location', $profile->location ?? '') }}" class="form-control @error('location') is-invalid @enderror" placeholder="e.g. Zindabazar, Sylhet" required>
        @error('location')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="details_information" class="form-label fw-semibold">Details Information</label>
        <textarea id="details_information" name="details_information" class="form-control editor" placeholder="Availability hours, hospital proximity, notes...">{{ old('details_information', $profile->details_information ?? '') }}</textarea>
        @error('details_information')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>
