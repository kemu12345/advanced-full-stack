@extends('layouts.app')
@section('title', 'Create Student')
@section('content')
<h1>Create Student</h1>
@if($errors->any())<div class="errors"><strong>Please fix the following errors:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="form-card"><form action="{{ route('students.store') }}" method="POST">@csrf<div class="grid"><div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" required></div><div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required></div><div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" required></div><div class="field"><label for="date_of_birth">Date of Birth</label><input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}"></div></div><div class="field"><label for="address">Address</label><textarea id="address" name="address">{{ old('address') }}</textarea></div><button class="btn" type="submit">Create Student</button> <a class="btn btn-secondary" href="{{ route('students.index') }}">Cancel</a></form></div>
@endsection
