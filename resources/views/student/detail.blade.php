@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
    <a class="rounded-md border border-gray-300 px-4 py-2 text-center text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Back</a>
</div>
<div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @foreach([['ID',$student->id],['Name',$student->name],['Email',$student->email],['Phone',$student->phone],['Address',$student->address ?: '—'],['Date of Birth',$student->date_of_birth?->format('d M Y') ?: '—'],['Age',$student->age ?? 'Not available']] as [$label,$value])
            <div><dt class="text-sm text-gray-500">{{ $label }}</dt><dd class="mt-1 font-medium text-gray-900">{{ $value }}</dd></div>
        @endforeach
    </dl>
    <div class="mt-6"><a class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700" href="{{ route('students.edit',$student) }}">Edit Student</a></div>
</div>
@endsection
