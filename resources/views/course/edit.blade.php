<!DOCTYPE html>
<html>
<head>
<title>Edit Course</title>
</head>
<body>

    <h1>Edit Course</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <strong>Name:</strong>
            <input type="text" name="name"
                   value="{{ old('name', $course->name) }}">
        </p>

        <p>
            <strong>Description:</strong>
            <textarea name="description">{{ old('description', $course->description) }}</textarea>
        </p>

        <p>
            <strong>Duration (weeks):</strong>
            <input type="number" name="duration"
                   value="{{ old('duration', $course->duration) }}">
        </p>

        <p>
            <strong>Fee:</strong>
            <input type="number" step="0.01" name="fee"
                   value="{{ old('fee', $course->fee) }}">
        </p>

        <p>
            <strong>Difficulty:</strong>
            <select name="difficulty">
                <option value="Easy" {{ old('difficulty', $course->difficulty) == 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty', $course->difficulty) == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty', $course->difficulty) == 'Hard' ? 'selected' : '' }}>Hard</option>
            </select>
        </p>

        <p>
            <strong>Active:</strong>
            <select name="is_active">
                <option value="1" {{ old('is_active', $course->is_active) == '1' ? 'selected' : '' }}>Yes</option>
                <option value="0" {{ old('is_active', $course->is_active) == '0' ? 'selected' : '' }}>No</option>
            </select>
        </p>

        <button type="submit">Update Course</button>
    </form>

    <br>

    <a href="/courses">Back to Courses</a>

</body>
</html>