@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<h1>Edit Student</h1>
@if($errors->any())<div class="errors"><strong>Please fix the following errors:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="form-card"><form action="{{ route('students.update',$student) }}" method="POST">@csrf @method('PUT')<div class="grid"><div class="field"><label for="name">Name</label><input id="name" name="name" value="{{ old('name',$student->name) }}" required></div><div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email',$student->email) }}" required></div><div class="field"><label for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone',$student->phone) }}" required></div><div class="field"><label for="date_of_birth">Date of Birth</label><input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth',$student->date_of_birth?->format('Y-m-d')) }}"></div></div><div class="field"><label for="address">Address</label><textarea id="address" name="address">{{ old('address',$student->address) }}</textarea></div><button class="btn" type="submit">Update Student</button> <a class="btn btn-secondary" href="{{ route('students.index') }}">Cancel</a></form></div>
@endsection
