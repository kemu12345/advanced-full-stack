@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="header"><h1>Courses</h1><a class="btn" href="{{ route('courses.create') }}">Create Course</a></div>
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
<div class="card table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($courses as $course)<tr><td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->duration }} weeks</td><td>{{ number_format($course->fee,2) }}</td><td>{{ $course->difficulty }}</td><td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td><td><div class="actions"><a class="btn btn-secondary" href="{{ route('courses.show',$course) }}">View</a><a class="btn" href="{{ route('courses.edit',$course) }}">Edit</a><form class="inline" action="{{ route('courses.destroy',$course) }}" method="POST" onsubmit="return confirm('Delete this course?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form></div></td></tr>
@empty<tr><td colspan="7">No courses found.</td></tr>@endforelse
</tbody></table></div><div style="margin-top:1rem">{{ $courses->links() }}</div>
@endsection
