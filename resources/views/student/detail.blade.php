@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
<div class="header"><h1>Student Details</h1><a class="btn btn-secondary" href="{{ route('students.index') }}">Back</a></div>
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
<div class="form-card"><div class="details"><strong>ID</strong><span>{{ $student->id }}</span><strong>Name</strong><span>{{ $student->name }}</span><strong>Email</strong><span>{{ $student->email }}</span><strong>Phone</strong><span>{{ $student->phone }}</span><strong>Address</strong><span>{{ $student->address ?: '—' }}</span><strong>Date of Birth</strong><span>{{ $student->date_of_birth?->format('Y-m-d') ?: '—' }}</span></div><p><a class="btn" href="{{ route('students.edit',$student) }}">Edit Student</a></p></div>
@endsection
