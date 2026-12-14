{{-- Student form fields. Expects optional $student for edit mode. --}}
<div class="field field-wide">
    <label for="full_name">Full Name</label>
    <input type="text" id="full_name" name="full_name" maxlength="50"
           value="{{ old('full_name', $student->full_name ?? '') }}" required>
    @error('full_name') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field field-wide">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" maxlength="255"
           value="{{ old('email', $student->email ?? '') }}" required>
    @error('email') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="age">Age</label>
    <input type="number" id="age" name="age" min="18" max="60"
           value="{{ old('age', $student->age ?? '') }}" required>
    @error('age') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="field">
    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone"
           value="{{ old('phone', $student->phone ?? '') }}">
    @error('phone') <span class="error">{{ $message }}</span> @enderror
</div>
