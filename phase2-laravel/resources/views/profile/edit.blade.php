@extends('layouts.main')
@section('title','My account')
@section('content')<div class="page-heading"><h1>My account</h1></div><div class="profile-grid">
<section class="panel"><h2>Profile details</h2><form method="POST" action="{{ route('profile.update') }}">@csrf @method('PATCH')<x-field name="name" label="Name" :value="$user->name" required/><x-field name="email" label="Email address" type="email" :value="$user->email" required/><button class="button">Save profile</button></form></section>
<section class="panel"><h2>Change password</h2><form method="POST" action="{{ route('password.update') }}">@csrf @method('PUT')
@foreach($errors->updatePassword->all() as $error)<p class="field-error">{{ $error }}</p>@endforeach
<x-field name="current_password" label="Current password" type="password" required/><x-field name="password" label="New password (at least 12 characters)" type="password" required/><x-field name="password_confirmation" label="Confirm password" type="password" required/><button class="button">Update password</button></form></section>
<section class="panel"><h2>Delete my account</h2><p>This permanently removes your account. Inventory records are retained.</p><form method="POST" action="{{ route('profile.destroy') }}">@csrf @method('DELETE')
@foreach($errors->userDeletion->all() as $error)<p class="field-error">{{ $error }}</p>@endforeach
<label for="delete-password">Confirm your password</label><input id="delete-password" name="password" type="password" required autocomplete="current-password"><button class="button danger">Permanently delete my account</button></form></section></div>@endsection