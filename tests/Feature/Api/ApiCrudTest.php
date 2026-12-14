<?php

namespace Tests\Feature\Api;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_api_crud(): void
    {
        $payload = [
            'name' => 'API Student',
            'email' => 'api-student@example.com',
            'phone' => '1234567890',
            'address' => 'Kathmandu',
            'date_of_birth' => '2000-01-01',
        ];

        $this->postJson('/api/students', $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'API Student')
            ->assertJsonPath('data.date_of_birth', '2000-01-01')
            ->assertJsonStructure(['data' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age']]);

        $student = Student::where('email', $payload['email'])->firstOrFail();

        $this->getJson('/api/students')->assertOk()->assertJsonPath('data.0.email', $payload['email']);
        $this->getJson("/api/students/{$student->id}")->assertOk()->assertJsonPath('data.id', $student->id);

        $this->putJson("/api/students/{$student->id}", [
            ...$payload,
            'name' => 'Updated API Student',
        ])->assertOk()->assertJsonPath('data.name', 'Updated API Student');

        $this->deleteJson("/api/students/{$student->id}")->assertNoContent();
        $this->assertDatabaseMissing('students', ['email' => $payload['email']]);
    }

    public function test_student_api_validation_returns_json_errors(): void
    {
        $this->postJson('/api/students', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        $this->post('/api/students', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone']);

        Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
            'phone' => '1234567890',
        ]);

        $this->postJson('/api/students', [
            'name' => 'Duplicate Student',
            'email' => 'existing@example.com',
            'phone' => '1234567890',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_course_api_crud(): void
    {
        $payload = [
            'name' => 'API Course',
            'description' => 'Course API test',
            'duration' => 8,
            'fee' => 25000,
            'difficulty' => 'Easy',
            'is_active' => true,
        ];

        $this->postJson('/api/courses', $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'API Course')
            ->assertJsonPath('data.is_active', true)
            ->assertJsonStructure(['data' => ['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active']]);

        $course = Course::where('name', $payload['name'])->firstOrFail();

        $this->getJson('/api/courses')->assertOk()->assertJsonPath('data.0.name', $payload['name']);
        $this->getJson("/api/courses/{$course->id}")->assertOk()->assertJsonPath('data.id', $course->id);

        $this->putJson("/api/courses/{$course->id}", [
            ...$payload,
            'name' => 'Updated API Course',
            'is_active' => false,
        ])->assertOk()->assertJsonPath('data.name', 'Updated API Course')
            ->assertJsonPath('data.is_active', false);

        $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();
        $this->assertDatabaseMissing('courses', ['name' => 'Updated API Course']);
    }

    public function test_course_api_validation_and_missing_models_use_api_responses(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Invalid Course',
            'duration' => 8,
            'fee' => 25000,
            'difficulty' => 'Impossible',
        ])->assertUnprocessable()->assertJsonValidationErrors('difficulty');

        $this->getJson('/api/students/9999')->assertNotFound();
        $this->getJson('/api/courses/9999')->assertNotFound();
    }
}
