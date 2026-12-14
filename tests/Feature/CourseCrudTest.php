<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CourseCrudTest extends TestCase
{
    use RefreshDatabase;

    private function validCourse(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Basics',
            'description' => 'An introduction to Laravel framework.',
            'capacity' => 30,
            'startDate' => '2026-12-20',
            'endDate' => '2027-01-20',
        ], $overrides);
    }

    private function pngFile(string $name = 'course.png'): UploadedFile
    {
        // 1x1 transparent PNG.
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8Xw8AAwMCAO+ip1sAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_course_can_be_created_with_image(): void
    {
        Storage::fake('public');

        $this->post('/course', $this->validCourse(['image' => $this->pngFile()]))
            ->assertRedirect('/course');

        $course = Course::first();
        $this->assertNotNull($course->image);
        Storage::disk('public')->assertExists($course->image);
    }

    public function test_course_validation_errors_are_shown_and_input_kept(): void
    {
        $this->from('/course')
            ->post('/course', $this->validCourse(['name' => '', 'capacity' => 0, 'endDate' => '2026-01-01']))
            ->assertRedirect('/course')
            ->assertSessionHasErrors(['name', 'capacity', 'endDate'])
            ->assertSessionHasInput('description');
    }

    public function test_non_image_upload_is_rejected(): void
    {
        Storage::fake('public');

        $this->from('/course')
            ->post('/course', $this->validCourse([
                'image' => UploadedFile::fake()->createWithContent('notes.txt', 'hello'),
            ]))
            ->assertSessionHasErrors('image');
    }

    public function test_course_can_be_viewed_updated_and_deleted_with_image(): void
    {
        Storage::fake('public');
        $this->post('/course', $this->validCourse(['image' => $this->pngFile('old.png')]));
        $course = Course::first();
        $oldImage = $course->image;

        $this->get("/course/{$course->id}")->assertOk()->assertSee($course->name);
        $this->get("/course/{$course->id}/edit")->assertOk();

        $this->put("/course/{$course->id}", $this->validCourse([
            'name' => 'Laravel Advanced',
            'image' => $this->pngFile('new.png'),
        ]))->assertRedirect('/course');

        $course->refresh();
        $this->assertSame('Laravel Advanced', $course->name);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($course->image);

        $image = $course->image;
        $this->delete("/course/{$course->id}")->assertRedirect('/course');
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_uploaded_image_is_actually_displayed(): void
    {
        Storage::fake('public');

        $this->post('/course', $this->validCourse(['image' => $this->pngFile()]))
            ->assertRedirect('/course');

        $course = Course::first();

        // The image is served by the app itself: no storage:link symlink
        // and no APP_URL dependence, so it cannot silently 404.
        $this->get("/course/{$course->id}/image")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        // List, details and edit pages all point at that working URL.
        $this->get('/course')->assertOk()->assertSee("/course/{$course->id}/image", false);
        $this->get("/course/{$course->id}")->assertOk()->assertSee("/course/{$course->id}/image", false);
        $this->get("/course/{$course->id}/edit")->assertOk()->assertSee("/course/{$course->id}/image", false);
    }

    public function test_broken_upload_fails_loudly_instead_of_saving_without_image(): void
    {
        Storage::fake('public');

        // A file PHP rejected (over the server upload limit) used to be
        // silently ignored: the course saved with no image and no error.
        $broken = new UploadedFile(
            __FILE__, 'huge.jpg', 'image/jpeg', UPLOAD_ERR_INI_SIZE, true
        );

        $this->from('/course')
            ->post('/course', $this->validCourse(['image' => $broken]))
            ->assertRedirect('/course')
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_course_search_filters_list(): void
    {
        Course::create($this->validCourse());
        Course::create($this->validCourse([
            'name' => 'Database Systems',
            'description' => 'Relational databases and SQL queries.',
        ]));

        $this->get('/course?search=Laravel')
            ->assertOk()
            ->assertSee('Laravel Basics')
            ->assertDontSee('Database Systems');
    }
}
