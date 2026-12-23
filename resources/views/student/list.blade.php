@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div><h1 class="text-2xl font-bold text-gray-900">Students</h1><p class="mt-1 text-sm text-gray-500">Browse and manage enrolled students.</p></div>
    <a class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-white hover:bg-blue-700" href="{{ route('students.create') }}">Create Student</a>
</div>
<div class="mb-5 max-w-md"><label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">Search Students</label><input type="search" id="student-search" placeholder="Search students..." class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></div>
<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm"><div class="overflow-x-auto"><table class="w-full min-w-[600px]"><thead class="bg-gray-100"><tr class="text-left text-sm text-gray-700"><th class="px-4 py-3">ID</th><th class="px-4 py-3">Name</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">Phone</th><th class="px-4 py-3">Actions</th></tr></thead><tbody id="student-table-body" class="divide-y divide-gray-200"><tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading students...</td></tr></tbody></table></div></div>
<div class="mt-4 flex flex-wrap items-center justify-between gap-3" id="student-pagination">
    <button type="button" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50" id="student-previous" disabled>Previous</button>
    <span id="student-page" class="text-sm text-gray-500">Page 1</span>
    <button type="button" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50" id="student-next" disabled>Next</button>
</div>
<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;
async function loadStudents(page = 1) {
    if (studentController) studentController.abort();
    studentController = new AbortController();
    const searchInput = document.querySelector('#student-search');
    const params = new URLSearchParams({ page: String(page) });
    if (searchInput.value.trim() !== '') params.set('search', searchInput.value.trim());
    try {
        const response = await fetch(`{{ route('students.data') }}?${params}`, { signal: studentController.signal });
        if (!response.ok) throw new Error(`Loading failed (${response.status})`);
        const data = await response.json();
        document.querySelector('#student-table-body').innerHTML = renderStudents(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') return;
        document.querySelector('#student-table-body').innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Unable to load students. Please try again.</td></tr>';
    }
}
function renderStudents(data) {
    if (data.students.length === 0) return '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
    const studentBaseUrl = @json(route('students.index'));
    return data.students.map(student => `<tr class="hover:bg-gray-50"><td class="px-4 py-3">${student.id}</td><td class="px-4 py-3 font-medium whitespace-nowrap">${student.name}</td><td class="px-4 py-3 whitespace-nowrap">${student.email}</td><td class="px-4 py-3 whitespace-nowrap">${student.phone}</td><td class="px-4 py-3"><div class="flex gap-2 whitespace-nowrap"><a class="rounded border border-gray-300 px-3 py-1.5 text-sm text-gray-700" href="${studentBaseUrl}/${student.id}">View</a><a class="rounded bg-blue-600 px-3 py-1.5 text-sm text-white" href="${studentBaseUrl}/${student.id}/edit">Edit</a></div></td></tr>`).join('');
}
function updateStudentPagination(current, last) {
    document.querySelector('#student-previous').disabled = current <= 1;
    document.querySelector('#student-next').disabled = current >= last;
    document.querySelector('#student-page').textContent = `Page ${current}`;
}
document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);
    document.querySelector('#student-next').addEventListener('click', function () { if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1); });
    document.querySelector('#student-previous').addEventListener('click', function () { if (currentStudentPage > 1) loadStudents(currentStudentPage - 1); });
    document.querySelector('#student-search').addEventListener('input', function () { clearTimeout(studentSearchTimeout); studentSearchTimeout = setTimeout(() => loadStudents(1), 300); });
});
</script>
@endsection
