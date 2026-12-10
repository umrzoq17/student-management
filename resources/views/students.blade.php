
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Student Dashboard</h1>

    <!-- Statistikalar -->
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Jami studentlar</h5>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Eng yosh student</h5>

                    @if($youngestStudent)
                        <h4>{{ $youngestStudent->name }}</h4>
                        <p>{{ $youngestStudent->age }} yosh</p>
                    @else
                        <p>Student mavjud emas</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-warning">
                <div class="card-body">
                    <h5>Eng katta yoshdagi student</h5>

                    @if($oldestStudent)
                        <h4>{{ $oldestStudent->name }}</h4>
                        <p>{{ $oldestStudent->age }} yosh</p>
                    @else
                        <p>Student mavjud emas</p>
                    @endif
                </div>
            </div>
        </div>

    </div>

    <hr>

    <h2 class="mb-3">Student Registration</h2>

    <!-- Xatoliklar -->
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Student qo'shish formasi -->
    <form action="/students" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Name:</label>
            <input
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Age:</label>
            <input
                type="number"
                name="age"
                class="form-control"
                value="{{ old('age') }}"
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Register
        </button>

    </form>

    <a href="/student-list" class="btn btn-success mt-3">
        Students List
    </a>

</div>

</body>
</html>
