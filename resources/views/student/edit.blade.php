<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')
  <div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" name="name" value="{{ $student->name }}" class="form-control">
  </div>
   <label for="email" class="form-label">Email</label>
    <input type="text" name="email" value="{{ $student->email }}" class="form-control">
  </div>
   <label for="phone" class="form-label">Phone</label>
    <input type="text" name="phone" value="{{ $student->phone }}" class="form-control">
  </div>
  <select class="form control mb-2" name="subject_id">
    @foreach ($subjects as $subject )
    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
    @endforeach
  </select>
  <button type="submit" class="btn btn-primary">update student</button>
</form>
</body>
</html>
