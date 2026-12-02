<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud(): void
    {
        $this->post(route('students.store'), [
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'phone' => '1234567890',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.index'));

        $student = Student::where('email', 'student@example.com')->firstOrFail();
        $this->get(route('students.show', $student))->assertOk()->assertSee('Test Student');
        $this->put(route('students.update', $student), [
            'name' => 'Updated Student',
            'email' => 'student@example.com',
            'phone' => '0987654321',
            'address' => 'Pokhara',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.show', $student));
        $this->delete(route('students.destroy', $student))->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['email' => 'student@example.com']);
    }

    public function test_course_crud(): void
    {
        $this->post(route('courses.store'), [
            'name' => 'Laravel Basics',
            'description' => 'Learn Laravel fundamentals',
            'duration' => 8,
            'fee' => 25000,
            'difficulty' => 'Easy',
            'is_active' => '1',
        ])->assertRedirect(route('courses.index'));

        $course = Course::where('name', 'Laravel Basics')->firstOrFail();
        $this->get(route('courses.show', $course))->assertOk()->assertSee('Laravel Basics');
        $this->put(route('courses.update', $course), [
            'name' => 'Laravel Advanced',
            'description' => 'Advanced Laravel',
            'duration' => 10,
            'fee' => 30000,
            'difficulty' => 'Hard',
            'is_active' => '1',
        ])->assertRedirect(route('courses.show', $course));
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['name' => 'Laravel Advanced']);
    }
}
