<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Course extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'capacity',
        'startDate',
        'endDate',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'startDate' => 'date',
        'endDate' => 'date',
    ];

    /**
     * Public URL of the course image, or a placeholder when none was uploaded.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image
            ? Storage::disk('public')->url($this->image)
            : asset('images/course-placeholder.svg'));
    }
}
