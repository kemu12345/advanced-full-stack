@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
    <a class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Back</a>
</div>
<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @foreach([['ID',$course->id],['Name',$course->name],['Description',$course->description ?: '—'],['Duration',$course->duration.' weeks'],['Fee',number_format($course->fee,2)],['Difficulty',$course->difficulty],['Status',$course->is_active ? 'Active' : 'Inactive']] as [$label,$value])
            <div><dt class="text-sm text-gray-500">{{ $label }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $value }}</dd></div>
        @endforeach
    </dl>
    <div class="mt-6"><a class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" href="{{ route('courses.edit',$course) }}">Edit Course</a></div>
</div>
@endsection
