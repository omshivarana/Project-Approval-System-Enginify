<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Project Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
        }

        .sidebar {
            height: 100vh;
            background: #212529;
            color: white;
        }

        .sidebar a {
            color: #bbb;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            font-size: 15px;
        }

        .sidebar a:hover {
            background: #343a40;
            color: #fff;
        }

        .sidebar .title {
            font-size: 18px;
            padding: 15px;
            font-weight: bold;
            text-align: center;
            border-bottom: 1px solid #444;
        }

        .card {
            border-radius: 12px;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar p-0">
                <div class="title">
                    <i class="bi bi-kanban"></i> Approval System
                </div>

                <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>

                <div class="px-3 mt-3 text-muted">Projects</div>
                @if(auth()->user()->role == 'user')
                <a href="{{ route('project-submit-form') }}"><i class="bi bi-plus-circle"></i> Submit Project</a>
                @endif
                <a href="{{ route('project-listing') }}"><i class="bi bi-folder"></i> All Projects</a>
                <a href="{{ route('project-listing-pending') }}"><i class="bi bi-hourglass-split"></i> Pending</a>
                <a href="{{ route('project-listing-approved') }}"><i class="bi bi-check-circle"></i> Approved</a>
                <a href="{{ route('project-listing-rejected') }}"><i class="bi bi-x-circle"></i> Rejected</a>

                <div class="px-3 mt-3 text-muted">Admin</div>
                <a href="#"><i class="bi bi-gear"></i> Manage Projects</a>
            </div>


            <!-- MAIN -->
            <div class="col-md-10">

                <!-- TOPBAR -->
                <nav class="navbar bg-white shadow-sm px-3 mb-4">
                    <div class="ms-auto d-flex align-items-center">

                        <span class="me-3 fw-semibold">
                            <i class="bi bi-person-circle"></i> Omshiva Rana
                        </span>

                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-person"></i> Profile
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#">
                                        <i class="bi bi-person"></i> My Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right"></i> Logout
                                    </a>

                                    <form id="logout-form" method="POST" action="{{ route('logout') }}"
                                        style="display: none;">
                                        @csrf
                                    </form>

                                </li>
                            </ul>
                        </div>

                    </div>
                </nav>

                @yield('main-content')



            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
