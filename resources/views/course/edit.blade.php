@extends('layouts.app')
@section('title', 'Edit Course')
@section('content')
<h1 class="mb-5 text-2xl font-bold text-gray-900">Edit Course</h1>
@include('partials.errors')
<div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <form action="{{ route('courses.update',$course) }}" method="POST" class="space-y-5">@csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><label for="name" class="mb-2 block text-sm font-medium">Name</label><input id="name" name="name" value="{{ old('name',$course->name) }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
            <div><label for="duration" class="mb-2 block text-sm font-medium">Duration (weeks)</label><input id="duration" name="duration" type="number" min="1" value="{{ old('duration',$course->duration) }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
            <div><label for="fee" class="mb-2 block text-sm font-medium">Fee</label><input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee',$course->fee) }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
            <div><label for="difficulty" class="mb-2 block text-sm font-medium">Difficulty</label><select id="difficulty" name="difficulty" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">@foreach(['Easy','Medium','Hard'] as $difficulty)<option value="{{ $difficulty }}" @selected(old('difficulty',$course->difficulty) === $difficulty)>{{ $difficulty }}</option>@endforeach</select></div>
        </div>
        <div><label for="description" class="mb-2 block text-sm font-medium">Description</label><textarea id="description" name="description" class="block min-h-28 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">{{ old('description',$course->description) }}</textarea></div>
        <label class="flex items-center gap-2 text-sm"><input type="hidden" name="is_active" value="0"><input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active',$course->is_active)) class="rounded border-gray-300">Course is active</label>
        <div class="flex flex-col gap-3 sm:flex-row"><button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" type="submit">Update Course</button><a class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Cancel</a></div>
    </form>
</div>
@endsection
