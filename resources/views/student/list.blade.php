@extends('layouts.app')
@section('title', 'Students')
@section('content')
<div class="header"><h1>Students</h1><a class="btn" href="{{ route('students.create') }}">Create Student</a></div>
<div class="field"><label for="student-search">Search Students</label><input type="search" id="student-search" placeholder="Search students..."></div>
<div class="card table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead><tbody id="student-table-body"><tr><td colspan="5">Loading students...</td></tr></tbody></table></div>
<div class="pagination-bar" id="student-pagination">
    <button type="button" class="btn" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" class="btn" id="student-next" disabled>Next</button>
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
        const response = await fetch(`/students/data?${params}`, { signal: studentController.signal });
        if (!response.ok) throw new Error(`Loading failed (${response.status})`);

        const data = await response.json();
        document.querySelector('#student-table-body').innerHTML = renderStudents(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') return;
        document.querySelector('#student-table-body').innerHTML = '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
    }
}

function renderStudents(data) {
    if (data.students.length === 0) return '<tr><td colspan="5">No students found.</td></tr>';

    return data.students.map(student => `<tr>
        <td>${student.id}</td><td>${student.name}</td><td>${student.email}</td><td>${student.phone}</td>
        <td><div class="actions"><a class="btn btn-secondary" href="/students/${student.id}">View</a><a class="btn" href="/students/${student.id}/edit">Edit</a></div></td>
    </tr>`).join('');
}

function updateStudentPagination(current, last) {
    document.querySelector('#student-previous').disabled = current <= 1;
    document.querySelector('#student-next').disabled = current >= last;
    document.querySelector('#student-page').textContent = `Page ${current}`;
}

document.addEventListener('DOMContentLoaded', function () {
    loadStudents(1);

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1);
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) loadStudents(currentStudentPage - 1);
    });

    document.querySelector('#student-search').addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
});
</script>
@endsection
