@extends('layouts.app')
@section('title', 'Courses')
@section('content')
<div class="header"><h1>Courses</h1><a class="btn" href="{{ route('courses.create') }}">Create Course</a></div>
<div class="field"><label for="course-search">Search Courses</label><input type="search" id="course-search" placeholder="Search by course name..."></div>
<div class="card table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th><th>Actions</th></tr></thead><tbody id="course-results">
@forelse($courses as $course)<tr><td>{{ $course->id }}</td><td>{{ $course->name }}</td><td>{{ $course->duration }} weeks</td><td>{{ number_format($course->fee,2) }}</td><td>{{ $course->difficulty }}</td><td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td><td><div class="actions"><a class="btn btn-secondary" href="{{ route('courses.show',$course) }}">View</a><a class="btn" href="{{ route('courses.edit',$course) }}">Edit</a><form class="inline" action="{{ route('courses.destroy',$course) }}" method="POST" onsubmit="return confirm('Delete this course?')">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Delete</button></form></div></td></tr>
@empty<tr><td colspan="7">No courses found.</td></tr>@endforelse
</tbody></table></div>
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
        const response = await fetch(`/courses/search?${params}`, { signal: courseController.signal });
        if (!response.ok) throw new Error(`Search failed (${response.status})`);

        const courses = await response.json();
        courseResults.innerHTML = courses.length
            ? courses.map(buildCourseRow).join('')
            : '<tr><td colspan="7">No courses found.</td></tr>';
    } catch (error) {
        if (error.name === 'AbortError') return;
        courseResults.innerHTML = '<tr><td colspan="7">Unable to search courses. Please try again.</td></tr>';
    }
}

courseSearchInput.addEventListener('input', function () {
    clearTimeout(courseSearchTimeout);
    courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300);
});

function buildCourseRow(course) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    return `<tr>
        <td>${course.id}</td><td>${course.name}</td><td>${course.duration} weeks</td>
        <td>Rs. ${Number(course.fee).toFixed(2)}</td><td>${course.difficulty}</td>
        <td>${course.is_active ? 'Active' : 'Inactive'}</td>
        <td><div class="actions"><a class="btn btn-secondary" href="/courses/${course.id}">View</a><a class="btn" href="/courses/${course.id}/edit">Edit</a><form class="inline" action="/courses/${course.id}" method="POST" onsubmit="return confirm('Delete this course?')"><input type="hidden" name="_token" value="${csrfToken}"><input type="hidden" name="_method" value="DELETE"><button class="btn btn-danger" type="submit">Delete</button></form></div></td>
    </tr>`;
}
</script>
@endsection
