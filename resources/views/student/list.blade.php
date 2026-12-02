@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="header"><h1>Students</h1><a class="btn" href="{{ route('students.create') }}">Create Student</a></div>
@if(session('success'))<div class="alert">{{ session('success') }}</div>@endif
<div class="card table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead><tbody>
@forelse($students as $student)<tr><td>{{ $student->id }}</td><td>{{ $student->name }}</td><td>{{ $student->email }}</td><td>{{ $student->phone }}</td><td><div class="actions"><a class="btn btn-secondary" href="{{ route('students.show',$student) }}">View</a><a class="btn" href="{{ route('students.edit',$student) }}">Edit</a><form class="inline" action="{{ route('students.destroy',$student) }}" method="POST" onsubmit="return confirm('Delete this student?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form></div></td></tr>
@empty<tr><td colspan="5">No students found.</td></tr>@endforelse
</tbody></table></div><div style="margin-top:1rem">{{ $students->links() }}</div>
@endsection
