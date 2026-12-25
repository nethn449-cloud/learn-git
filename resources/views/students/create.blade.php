@extends('layouts.layout1')

@section('title', 'បន្ថែមនិស្សិត')

@section('content')
    <h2 class="mb-3">បន្ថែមនិស្សិត</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="full_name_text" class="form-label">Full Name</label>
            <input type="text" name="full_name" id="full_name_text" value="{{ old('full_name') }}" class="form-control"
                required>
        </div>

        <div class="mb-3">
            <label for="image_input" class="form-label">Image</label>
            <input type="file" name="image" id="image_input" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">SAVE</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
@endsection
