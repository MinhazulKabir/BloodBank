<div class="col">
    <div class="bb-card">
        <div class="bb-donor-media">
            @if($donor->picture_url)
                <img src="{{ $donor->picture_url }}" alt="{{ $donor->name }}" loading="lazy">
            @else
                <div class="bb-donor-placeholder" aria-hidden="true">
                    <i class="fa-solid fa-droplet mb-1"></i>
                    <span class="fs-5">{{ $donor->formatted_blood_group }}</span>
                </div>
            @endif
            <span class="bb-blood-pill">{{ $donor->formatted_blood_group }}</span>
            <span class="bb-status-pill {{ $donor->is_available ? 'bg-success text-white' : 'bg-secondary text-white' }}">
                {{ $donor->is_available ? 'Available' : 'Unavailable' }}
            </span>
        </div>

        <div class="card-body p-3 d-flex flex-column flex-grow-1">
            <h5 class="fw-bold mb-2 text-truncate" title="{{ $donor->name }}">{{ $donor->name }}</h5>
            <ul class="list-unstyled small text-muted mb-3 flex-grow-1">
                <li class="mb-1 d-flex align-items-start gap-2">
                    <i class="fa-solid fa-location-dot text-danger mt-1"></i>
                    <span class="break-word">{{ $donor->location }}</span>
                </li>
                <li class="mb-1 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-phone text-danger"></i>
                    <span>{{ $donor->phone_number }}</span>
                </li>
                @if($donor->last_donation)
                    <li class="d-flex align-items-center gap-2">
                        <i class="fa-regular fa-calendar text-danger"></i>
                        <span>Last: {{ $donor->last_donation }}</span>
                    </li>
                @endif
            </ul>

            <div class="d-grid gap-2 d-sm-flex">
                <a href="{{ route('donar.show', $donor->id) }}" class="btn btn-outline-danger btn-sm flex-grow-1 fw-semibold">
                    View Profile
                </a>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $donor->phone_number) }}" class="btn btn-danger btn-sm fw-semibold" title="Call {{ $donor->name }}">
                    <i class="fa-solid fa-phone"></i>
                </a>
            </div>
        </div>
    </div>
</div>
