
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student List</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1 class="mb-4">Students List</h1>

    <!-- Student qidirish -->
    <form action="/student-list" method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Student ismi yoki emailini yozing..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </div>
    </form>

    <hr>

    <!-- Studentlar ro'yxati -->
    @forelse($students as $student)

        <div class="card mb-3">
            <div class="card-body">

                <h5 class="card-title">{{ $student->name }}</h5>

                <p class="card-text">
                    Email: {{ $student->email }}
                </p>

                <p class="card-text">
                    Age: {{ $student->age }}
                </p>

                <a
                    href="/students/{{ $student->id }}/edit"
                    class="btn btn-warning btn-sm"
                >
                    Edit
                </a>

                <form
                    action="/students/{{ $student->id }}"
                    method="POST"
                    class="d-inline"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Delete
                    </button>
                </form>

            </div>
        </div>

    @empty

        <p class="text-danger">Student topilmadi!</p>

    @endforelse

    <!-- Pagination -->
    <div class="mt-4">
        {{ $students->links() }}
    </div>

    <a href="/students" class="btn btn-success mt-3">
        Add New Student
    </a>

</div>

</body>
</html>
