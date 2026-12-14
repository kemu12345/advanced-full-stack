<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_crud(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('students.store'), [
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'phone' => '1234567890',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-01',
        ])->assertRedirect(route('students.index'));

        $student = Student::where('email', 'student@example.com')->firstOrFail();
        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee('Test Student')
            ->assertSee((string) $student->age);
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

    public function test_student_form_requests_reject_duplicate_email(): void
    {
        $this->actingAs(User::factory()->create());
        Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
            'phone' => '1234567890',
        ]);

        $this->from(route('students.create'))
            ->post(route('students.store'), [
                'name' => 'Duplicate Student',
                'email' => 'existing@example.com',
                'phone' => '1234567890',
            ])
            ->assertRedirect(route('students.create'))
            ->assertSessionHasErrors('email');
    }

    public function test_course_crud(): void
    {
        $this->actingAs(User::factory()->create());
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
            'is_active' => '0',
        ])->assertRedirect(route('courses.show', $course));
        $this->assertFalse($course->fresh()->is_active);
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['name' => 'Laravel Advanced']);
    }

    public function test_course_form_request_rejects_invalid_difficulty(): void
    {
        $this->actingAs(User::factory()->create());
        $this->from(route('courses.create'))
            ->post(route('courses.store'), [
                'name' => 'Invalid Course',
                'duration' => 8,
                'fee' => 25000,
                'difficulty' => 'Impossible',
                'is_active' => '1',
            ])
            ->assertRedirect(route('courses.create'))
            ->assertSessionHasErrors('difficulty');
    }

    public function test_missing_resources_return_not_found(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get(route('students.show', 9999))->assertNotFound();
        $this->get(route('courses.edit', 9999))->assertNotFound();
    }
}
