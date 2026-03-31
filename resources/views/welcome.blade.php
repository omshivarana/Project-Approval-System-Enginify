<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Project Approval System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center vh-100 bg-light">

    <div class="text-center">

        <h2 class="mb-4">Project Approval System</h2>

        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-primary">
                Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary me-2">
                Login
            </a>

            <a href="{{ route('register') }}" class="btn btn-outline-primary">
                Register
            </a>
        @endauth

    </div>

</body>
</html>
