<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Teacher</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body>

  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3 mb-0">Edit Teacher</h1>
      <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
    </div>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('teachers.update', $teacher->id) }}">
      @method('PUT')
      @csrf

      <div class="mb-3">
        <label for="full_name_text" class="form-label">Full Name</label>
        <input
          type="text"
          value="{{ old('full_name', $teacher->full_name) }}"
          name="full_name"
          placeholder="Enter Full Name"
          class="form-control @error('full_name') is-invalid @enderror"
          id="full_name_text"
          required
        >
      </div>

      <div class="mb-3">
        <label for="gender_select" class="form-label">Gender</label>
        <select
          name="gender"
          id="gender_select"
          class="form-select @error('gender') is-invalid @enderror"
        >
          <option value="">-- Select Gender --</option>
          <option value="Male" {{ old('gender', $teacher->gender) == 'Male' ? 'selected' : '' }}>Male</option>
          <option value="Female" {{ old('gender', $teacher->gender) == 'Female' ? 'selected' : '' }}>Female</option>
          <option value="Other" {{ old('gender', $teacher->gender) == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="tel_text" class="form-label">Tel</label>
        <input
          type="text"
          value="{{ old('tel', $teacher->tel) }}"
          name="tel"
          placeholder="Enter Phone Number"
          class="form-control @error('tel') is-invalid @enderror"
          id="tel_text"
          required
        >
      </div>

      <button type="submit" class="btn btn-primary">SAVE</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js" integrity="sha384-89aa4glufciPv46aKltztWQEmk+Tu9W2RhzXr6VcnUUEub7F8+06RcL2RYLCOHUq" crossorigin="anonymous"></script>
</body>
</html>
