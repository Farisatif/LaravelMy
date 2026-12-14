<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validStudent(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Fares Ali',
            'email' => 'fares@example.com',
            'age' => 22,
            'phone' => '+967 700 000 000',
        ], $overrides);
    }

    public function test_student_full_crud(): void
    {
        $this->post('/student', $this->validStudent())->assertRedirect('/student');
        $student = Student::first();

        $this->get("/student/{$student->id}")->assertOk()->assertSee('Fares Ali');
        $this->get("/student/{$student->id}/edit")->assertOk();

        $this->put("/student/{$student->id}", $this->validStudent(['age' => 23]))
            ->assertRedirect('/student');
        $this->assertSame(23, $student->refresh()->age);

        $this->delete("/student/{$student->id}")->assertRedirect('/student');
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_validation(): void
    {
        Student::create($this->validStudent());

        $this->from('/student')
            ->post('/student', $this->validStudent(['age' => 10, 'phone' => 'abc!']))
            ->assertSessionHasErrors(['email', 'age', 'phone'])
            ->assertSessionHasInput('full_name');
    }

    public function test_student_search_filters_list(): void
    {
        Student::create($this->validStudent());
        Student::create($this->validStudent(['full_name' => 'Sara Omar', 'email' => 'sara@example.com']));

        $this->get('/student?search=Sara')
            ->assertOk()
            ->assertSee('Sara Omar')
            ->assertDontSee('Fares Ali');
    }
}
