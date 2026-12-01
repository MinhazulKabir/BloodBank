<div class="row">
    <div class="col-xs-12 form-group">
        @if (!empty($profile) && $profile->thumb_url)
            <div style="margin-bottom: 8px;">
                <a href="{{ $profile->picture_url }}" target="_blank" rel="noopener noreferrer">
                    <img src="{{ $profile->thumb_url }}" alt="{{ $profile->name }}" class="img-thumbnail" style="max-height: 90px;">
                </a>
            </div>
        @endif
        <label for="profile_picture" class="control-label">@lang('quickadmin.profile.fields.profile-picture')</label>
        <input type="file" id="profile_picture" name="profile_picture" class="form-control" accept="image/*" style="margin-top: 4px;">
        <p class="help-block">Display Picture (max 2MB; automatically resized cleanly)</p>
        @if($errors->has('profile_picture'))
            <p class="help-block text-danger">{{ $errors->first('profile_picture') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 col-md-6 form-group">
        <label for="name" class="control-label">@lang('quickadmin.profile.fields.name')*</label>
        <input type="text" id="name" name="name" value="{{ old('name', $profile->name ?? '') }}" class="form-control" placeholder="Your Name" required>
        <p class="help-block">ন্যূনতম ৩ অক্ষর</p>
        @if($errors->has('name'))
            <p class="help-block text-danger">{{ $errors->first('name') }}</p>
        @endif
    </div>

    <div class="col-xs-12 col-md-6 form-group">
        <label for="phone_number" class="control-label">@lang('quickadmin.profile.fields.phone-number')*</label>
        <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number', $profile->phone_number ?? '') }}" class="form-control" placeholder="+8801XXXXXXXXX" required>
        @if($errors->has('phone_number'))
            <p class="help-block text-danger">{{ $errors->first('phone_number') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 col-md-6 form-group">
        <label for="email" class="control-label">@lang('quickadmin.profile.fields.email')</label>
        <input type="email" id="email" name="email" value="{{ old('email', $profile->email ?? '') }}" class="form-control" placeholder="Your Email Address">
        @if($errors->has('email'))
            <p class="help-block text-danger">{{ $errors->first('email') }}</p>
        @endif
    </div>

    <div class="col-xs-12 col-md-6 form-group">
        <label for="faceebook_id" class="control-label">Facebook Profile URL</label>
        <input type="text" id="faceebook_id" name="faceebook_id" value="{{ old('faceebook_id', $profile->faceebook_id ?? '') }}" class="form-control" placeholder="https://facebook.com/username">
        @if($errors->has('faceebook_id'))
            <p class="help-block text-danger">{{ $errors->first('faceebook_id') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 col-md-6 form-group">
        <label class="control-label">@lang('quickadmin.profile.fields.blood-group')*</label>
        <div class="row" style="margin-top: 6px;">
            @foreach(\App\Support\BloodGroup::options() as $code => $label)
                <div class="col-xs-6 col-sm-3">
                    <label style="font-weight: normal; cursor: pointer;">
                        <input type="radio" name="blood_group" value="{{ $code }}"
                            {{ old('blood_group', $profile->blood_group ?? '') === $code ? 'checked' : '' }} required>
                        {{ $label }}
                    </label>
                </div>
            @endforeach
        </div>
        @if($errors->has('blood_group'))
            <p class="help-block text-danger">{{ $errors->first('blood_group') }}</p>
        @endif
    </div>

    <div class="col-xs-12 col-md-6 form-group">
        <label class="control-label">@lang('quickadmin.profile.fields.status')*</label>
        <div style="margin-top: 6px;">
            <label style="margin-right: 16px; font-weight: normal; cursor: pointer;">
                <input type="radio" name="status" value="available"
                    {{ strtolower((string) old('status', $profile->status ?? 'available')) === 'available' ? 'checked' : '' }} required>
                Available
            </label>
            <label style="font-weight: normal; cursor: pointer;">
                <input type="radio" name="status" value="unavailable"
                    {{ strtolower((string) old('status', $profile->status ?? 'available')) === 'unavailable' ? 'checked' : '' }} required>
                Unavailable
            </label>
        </div>
        @if($errors->has('status'))
            <p class="help-block text-danger">{{ $errors->first('status') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 col-md-6 form-group">
        <label for="last_donation" class="control-label">@lang('quickadmin.profile.fields.last-donation')</label>
        <input type="text" id="last_donation" name="last_donation" value="{{ old('last_donation', $profile->last_donation ?? '') }}" class="form-control date" placeholder="DD-MM-YYYY">
        @if($errors->has('last_donation'))
            <p class="help-block text-danger">{{ $errors->first('last_donation') }}</p>
        @endif
    </div>

    <div class="col-xs-12 col-md-6 form-group">
        <label for="location" class="control-label">@lang('quickadmin.profile.fields.location')*</label>
        <input type="text" id="location" name="location" value="{{ old('location', $profile->location ?? '') }}" class="form-control" placeholder="e.g. Zindabazar, Sylhet" required>
        @if($errors->has('location'))
            <p class="help-block text-danger">{{ $errors->first('location') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 form-group">
        <label for="details_information" class="control-label">@lang('quickadmin.profile.fields.details-information')</label>
        <textarea id="details_information" name="details_information" class="form-control editor" placeholder="About Yourself">{{ old('details_information', $profile->details_information ?? '') }}</textarea>
        @if($errors->has('details_information'))
            <p class="help-block text-danger">{{ $errors->first('details_information') }}</p>
        @endif
    </div>
</div>
