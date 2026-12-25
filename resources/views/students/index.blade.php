@extends('layouts.layout1')

@section('title', 'បញ្ជីនិស្សិត')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('students.create') }}" class="btn btn-info mb-3">Add Student</a>

    <table class="table table-hover">
        <thead class="table-primary">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $s)
                @php
                    $img = $s->image ?: 'students/image.png';
                    if (!str_contains($img, '/')) {
                        $img = 'students/' . $img;
                    }
                @endphp
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->full_name }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $img) }}" alt="{{ $s->full_name }}" width="48" height="48"
                            style="object-fit: cover; border-radius: 6px;">
                    </td>
                    <td>
                        <a href="{{ route('students.edit', $s->id) }}" class="btn btn-primary">Edit</a>

                        <form method="POST" action="{{ route('students.destroy', $s->id) }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-delete" type="button">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $students->links('pagination::bootstrap-5') }}

    <script>
        document.querySelectorAll('.btn-delete').forEach((button) => {
            button.addEventListener('click', function() {
                if (confirm('តើអ្នកពិតជាចង់លុបទិន្នន័យនិស្សិតនេះមែនទេ?')) {
                    this.closest('form').submit();
                }
            });
        });
    </script>
@endsection
