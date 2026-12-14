{{-- Course form fields. Expects optional $course for edit mode. --}}
<div class="field field-wide">
    <label for="name">Course Name</label>
    <input type="text" id="name" name="name" maxlength="255"
           value="{{ old('name', $course->name ?? '') }}" required>
    @error('name') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field field-wide">
    <label for="description">Description</label>
    <input type="text" id="description" name="description"
           value="{{ old('description', $course->description ?? '') }}" required>
    @error('description') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field field-wide">
    <label for="image">Course Image</label>
    @isset($course)
        <img class="course-img" src="{{ $course->image_url }}" alt="{{ $course->name }}">
    @endisset
    <input type="file" id="image" name="image" accept="image/*">
    @error('image') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="capacity">Capacity</label>
    <input type="number" id="capacity" name="capacity" min="1"
           value="{{ old('capacity', $course->capacity ?? '') }}" required>
    @error('capacity') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="startDate">Start Date</label>
    <input type="date" id="startDate" name="startDate"
           value="{{ old('startDate', isset($course) ? $course->startDate->format('Y-m-d') : '') }}" required>
    @error('startDate') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="endDate">End Date</label>
    <input type="date" id="endDate" name="endDate"
           value="{{ old('endDate', isset($course) ? $course->endDate->format('Y-m-d') : '') }}" required>
    @error('endDate') <span class="error">{{ $message }}</span> @enderror
</div>
