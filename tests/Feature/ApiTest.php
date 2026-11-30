<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function course(array $attributes = []): Course
    {
        return Course::create([
            'title' => 'Programación I',
            'category' => 'Informática',
            'price' => 15000,
            ...$attributes,
        ]);
    }

    private function student(): User
    {
        return User::factory()->create();
    }

    public function test_course_crud(): void
    {
        $id = $this->postJson('/api/courses', ['title' => 'Redes', 'category' => 'Informática', 'price' => 1000])
            ->assertCreated()
            ->assertJsonPath('is_active', true)
            ->json('id');

        $this->getJson('/api/courses')->assertOk()->assertJsonCount(1);
        $this->getJson("/api/courses/$id")->assertOk()->assertJsonPath('title', 'Redes');
        $this->patchJson("/api/courses/$id", ['price' => 2000])->assertOk()->assertJsonPath('price', '2000.00');
        $this->deleteJson("/api/courses/$id")->assertNoContent();
        $this->assertDatabaseMissing('courses', ['id' => $id]);
    }

    public function test_courses_can_be_filtered(): void
    {
        $this->course();
        $this->course(['title' => 'Cálculo II', 'category' => 'Matemáticas', 'is_active' => false]);

        $this->getJson('/api/courses?category=Matemáticas')->assertOk()->assertJsonCount(1);
        $this->getJson('/api/courses?active=1')->assertOk()->assertJsonPath('0.title', 'Programación I');
        $this->getJson('/api/courses?search=Cálc')->assertOk()->assertJsonCount(1);
    }

    public function test_invalid_course_data_is_rejected(): void
    {
        $this->postJson('/api/courses', ['title' => 'Redes', 'category' => 'Informática', 'price' => -1])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('price');

        $this->postJson('/api/courses', ['title' => 'Redes', 'category' => 'Informática', 'price' => 1, 'lessons' => null])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('lessons');
    }

    public function test_oversized_values_are_rejected(): void
    {
        $this->postJson('/api/courses', ['title' => 'Redes', 'category' => 'Informática', 'price' => 1, 'lessons' => 99999999999, 'description' => str_repeat('a', 5001)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['lessons', 'description']);

        $this->postJson('/api/materials', ['course_id' => $this->course()->id, 'title' => 'Guía', 'file_url' => 'https://example.com/a.pdf', 'description' => str_repeat('a', 5001)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('description');
    }

    public function test_errors_are_json_without_accept_header(): void
    {
        $this->post('/api/courses', [])->assertUnprocessable()->assertJsonStructure(['errors']);
        $this->get('/api/courses/999')->assertNotFound()->assertExactJson(['message' => 'Recurso no encontrado.']);
    }

    public function test_material_crud(): void
    {
        $course = $this->course();

        $id = $this->postJson('/api/materials', ['course_id' => $course->id, 'title' => 'Guía 1', 'file_url' => 'https://example.com/a.pdf'])
            ->assertCreated()
            ->assertJsonPath('type', 'pdf')
            ->json('id');

        $this->getJson("/api/courses/$course->id/materials")->assertOk()->assertJsonCount(1);
        $this->getJson('/api/materials?type=pdf')->assertOk()->assertJsonCount(1);
        $this->getJson("/api/materials/$id")->assertOk()->assertJsonPath('course.id', $course->id);
        $this->putJson("/api/materials/$id", ['type' => 'guia'])->assertOk()->assertJsonPath('type', 'guia');
        $this->deleteJson("/api/materials/$id")->assertNoContent();
    }

    public function test_enrollment_uses_course_price(): void
    {
        $course = $this->course();
        $student = $this->student();

        $this->postJson('/api/enrollments', ['user_id' => $student->id, 'course_id' => $course->id, 'price_paid' => 0])
            ->assertCreated()
            ->assertJsonPath('price_paid', '15000.00')
            ->assertJsonPath('status', 'activa');

        $this->getJson("/api/users/$student->id/courses")->assertOk()->assertJsonCount(1);
    }

    public function test_duplicate_and_inactive_enrollments_are_rejected(): void
    {
        $course = $this->course();
        $inactive = $this->course(['title' => 'Cálculo II', 'is_active' => false]);
        $data = ['user_id' => $this->student()->id, 'course_id' => $course->id];

        $this->postJson('/api/enrollments', $data)->assertCreated();
        $this->postJson('/api/enrollments', $data)->assertUnprocessable()->assertJsonValidationErrors('course_id');
        $this->postJson('/api/enrollments', [...$data, 'course_id' => $inactive->id])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('course_id');
    }

    public function test_course_with_active_enrollments_cannot_be_deleted(): void
    {
        $course = $this->course();
        $id = $this->postJson('/api/enrollments', ['user_id' => $this->student()->id, 'course_id' => $course->id])->json('id');

        $this->deleteJson("/api/courses/$course->id")->assertConflict();
        $this->getJson('/api/enrollments?status=activa')->assertOk()->assertJsonCount(1);
        $this->patchJson("/api/enrollments/$id", ['status' => 'cancelada'])->assertOk()->assertJsonPath('status', 'cancelada');
        $this->deleteJson("/api/courses/$course->id")->assertNoContent();
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_enrollment_cannot_be_reactivated_on_inactive_course(): void
    {
        $course = $this->course();
        $id = $this->postJson('/api/enrollments', ['user_id' => $this->student()->id, 'course_id' => $course->id])->json('id');
        $course->update(['is_active' => false]);

        $this->patchJson("/api/enrollments/$id", ['status' => 'activa'])->assertOk();
        $this->patchJson("/api/enrollments/$id", ['status' => 'cancelada'])->assertOk();
        $this->patchJson("/api/enrollments/$id", ['status' => 'activa'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('status');
        $this->assertDatabaseHas('enrollments', ['id' => $id, 'status' => 'cancelada']);

        $course->update(['is_active' => true]);
        $this->patchJson("/api/enrollments/$id", ['status' => 'activa'])->assertOk();
    }

    public function test_user_crud_hides_password(): void
    {
        $data = ['name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'password123'];

        $id = $this->postJson('/api/users', $data)->assertCreated()->assertJsonMissingPath('password')->json('id');

        $this->postJson('/api/users', $data)->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->patchJson("/api/users/$id", ['email' => 'ana@example.com', 'name' => 'Ana P'])->assertOk();
        $this->getJson('/api/users')->assertOk()->assertJsonCount(1);
        $this->deleteJson("/api/users/$id")->assertNoContent();
    }
}
