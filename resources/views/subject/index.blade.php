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
    <div class="container mt-4">
    <a href="{{ route('subjects.create') }}" class="btn btn-primary">Add Subject</a>
     <a href="{{ route('students.create') }}" class="btn btn-primary">Add Student</a>
    <table class="table">
  <thead>
    <tr>
      <th>Subject</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($subjects as $subject )
    <tr>
      <td>{{ $subject->name }}</td>
      <td>
        <a href="{{ route('subjects.edit', $subject->id) }}" class="btn btn-primary">Edit</a>

        <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-primary">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
<div class="container mt-4">
</body>
</html>
