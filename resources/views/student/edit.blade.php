@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
<h1 class="mb-5 text-2xl font-bold text-gray-900">Edit Student</h1>
@include('partials.errors')
<div class="mx-auto w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <form action="{{ route('students.update',$student) }}" method="POST" class="space-y-5">@csrf @method('PUT')
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><label for="name" class="mb-2 block text-sm font-medium">Name</label><input id="name" name="name" value="{{ old('name',$student->name) }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
            <div><label for="email" class="mb-2 block text-sm font-medium">Email</label><input id="email" name="email" type="email" value="{{ old('email',$student->email) }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
            <div><label for="phone" class="mb-2 block text-sm font-medium">Phone</label><input id="phone" name="phone" value="{{ old('phone',$student->phone) }}" required class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
            <div><label for="date_of_birth" class="mb-2 block text-sm font-medium">Date of Birth</label><input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth',$student->date_of_birth?->format('Y-m-d')) }}" class="block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
        </div>
        <div><label for="address" class="mb-2 block text-sm font-medium">Address</label><textarea id="address" name="address" class="block min-h-28 w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">{{ old('address',$student->address) }}</textarea></div>
        <div class="flex flex-col gap-3 sm:flex-row"><button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" type="submit">Update Student</button><a class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Cancel</a></div>
    </form>
</div>
@endsection
