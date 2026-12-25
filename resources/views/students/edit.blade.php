@extends('layouts.layout1')

@section('title', 'កែប្រែទិន្នន័យនិស្សិត')

@section('content')
   

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="full_name_text" class="form-label">Full Name</label>
            <input type="text" name="full_name" id="full_name_text" value="{{ old('full_name', $student->full_name) }}"
                class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Current Image:</label><br>
            @if ($student->image)
                @php
                    $img = str_contains($student->image, '/') ? $student->image : 'students/' . $student->image;
                @endphp
                <img src="{{ asset('storage/' . $img) }}" alt="{{ $student->full_name }}" width="300" class="rounded"
                    style="object-fit: cover;">
            @else
                <span>No Image</span>
            @endif
        </div>

        <div class="mb-3">
            <label for="image_input" class="form-label">Upload New Image:</label>
            <input type="file" name="image" id="image_input" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">SAVE</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
