@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div><h1 class="text-2xl font-bold text-gray-900">Courses</h1><p class="mt-1 text-sm text-gray-500">Browse and manage institute courses.</p></div>
    <a class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Create Course</a>
</div>
<div class="mb-5 max-w-md">
    <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">Search Courses</label>
    <input type="search" id="course-search" placeholder="Search by course name..." class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
</div>
<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px]"><thead class="bg-gray-100"><tr class="text-left text-sm text-gray-700"><th class="px-4 py-3">ID</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Duration</th><th class="px-4 py-3">Fee</th><th class="px-4 py-3">Difficulty</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Actions</th></tr></thead><tbody id="course-results" class="divide-y divide-gray-200">
        @forelse($courses as $course)<tr class="hover:bg-gray-50"><td class="px-4 py-3">{{ $course->id }}</td><td class="px-4 py-3 font-medium whitespace-nowrap">{{ $course->name }}</td><td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }} weeks</td><td class="px-4 py-3 whitespace-nowrap">{{ number_format($course->fee,2) }}</td><td class="px-4 py-3">{{ $course->difficulty }}</td><td class="px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td><td class="px-4 py-3"><div class="flex flex-wrap gap-2 whitespace-nowrap"><a class="rounded border border-gray-300 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-100" href="{{ route('courses.show',$course) }}">View</a><a class="rounded bg-blue-600 px-3 py-1.5 text-sm text-white hover:bg-blue-700" href="{{ route('courses.edit',$course) }}">Edit</a><form action="{{ route('courses.destroy',$course) }}" method="POST" onsubmit="return confirm('Delete this course?')">@csrf @method('DELETE')<button class="cursor-pointer rounded bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700" type="submit">Delete</button></form></div></td></tr>
        @empty<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>@endforelse
        </tbody></table>
    </div>
</div>
<script>
const courseSearchInput = document.querySelector('#course-search');
const courseResults = document.querySelector('#course-results');
let courseSearchTimeout;
let courseController = null;
async function searchCourses(search) {
    if (courseController) courseController.abort();
    courseController = new AbortController();
    const params = new URLSearchParams({ search });
    try {
        const response = await fetch(`{{ route('courses.search') }}?${params}`, { signal: courseController.signal });
        if (!response.ok) throw new Error(`Search failed (${response.status})`);
        const courses = await response.json();
        courseResults.innerHTML = courses.length ? courses.map(buildCourseRow).join('') : '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
    } catch (error) {
        if (error.name === 'AbortError') return;
        courseResults.innerHTML = '<tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Unable to search courses. Please try again.</td></tr>';
    }
}
courseSearchInput.addEventListener('input', function () { clearTimeout(courseSearchTimeout); courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300); });
function buildCourseRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const courseBaseUrl = @json(route('courses.index'));
    return `<tr class="hover:bg-gray-50"><td class="px-4 py-3">${course.id}</td><td class="px-4 py-3 font-medium whitespace-nowrap">${course.name}</td><td class="px-4 py-3 whitespace-nowrap">${course.duration} weeks</td><td class="px-4 py-3 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td><td class="px-4 py-3">${course.difficulty}</td><td class="px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td><td class="px-4 py-3"><div class="flex gap-2 whitespace-nowrap"><a class="rounded border border-gray-300 px-3 py-1.5 text-sm text-gray-700" href="${courseBaseUrl}/${course.id}">View</a><a class="rounded bg-blue-600 px-3 py-1.5 text-sm text-white" href="${courseBaseUrl}/${course.id}/edit">Edit</a><form action="${courseBaseUrl}/${course.id}" method="POST" onsubmit="return confirm('Delete this course?')"><input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE"><button class="cursor-pointer rounded bg-red-600 px-3 py-1.5 text-sm text-white" type="submit">Delete</button></form></div></td></tr>`;
}
</script>
@endsection
