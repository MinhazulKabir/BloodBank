<div class="row">
    <div class="col-xs-12 form-group">
        <label for="name" class="control-label">@lang('quickadmin.users.fields.name')*</label>
        <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" required>
        @if($errors->has('name'))
            <p class="help-block text-danger">{{ $errors->first('name') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 form-group">
        <label for="email" class="control-label">@lang('quickadmin.users.fields.email')*</label>
        <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" required>
        @if($errors->has('email'))
            <p class="help-block text-danger">{{ $errors->first('email') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 form-group">
        <label for="password" class="control-label">
            @lang('quickadmin.users.fields.password'){{ empty($user) ? '*' : '' }}
        </label>
        <input type="password" id="password" name="password" class="form-control" {{ empty($user) ? 'required' : '' }}>
        @if(!empty($user))
            <p class="help-block">Leave blank to keep existing password</p>
        @endif
        @if($errors->has('password'))
            <p class="help-block text-danger">{{ $errors->first('password') }}</p>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-xs-12 form-group">
        <label for="role_id" class="control-label">@lang('quickadmin.users.fields.role')*</label>
        <select id="role_id" name="role_id" class="form-control select2" required>
            @foreach($roles as $id => $title)
                <option value="{{ $id }}" {{ (string) old('role_id', $user->role_id ?? '') === (string) $id ? 'selected' : '' }}>
                    {{ $title }}
                </option>
            @endforeach
        </select>
        @if($errors->has('role_id'))
            <p class="help-block text-danger">{{ $errors->first('role_id') }}</p>
        @endif
    </div>
</div>
