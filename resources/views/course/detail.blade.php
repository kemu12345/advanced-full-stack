@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="header"><h1>Course Details</h1><a class="btn btn-secondary" href="{{ route('courses.index') }}">Back</a></div>
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
<div class="form-card"><div class="details"><strong>ID</strong><span>{{ $course->id }}</span><strong>Name</strong><span>{{ $course->name }}</span><strong>Description</strong><span>{{ $course->description ?: '—' }}</span><strong>Duration</strong><span>{{ $course->duration }} weeks</span><strong>Fee</strong><span>{{ number_format($course->fee, 2) }}</span><strong>Difficulty</strong><span>{{ $course->difficulty }}</span><strong>Status</strong><span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></div><p><a class="btn" href="{{ route('courses.edit',$course) }}">Edit Course</a></p></div>
@endsection
