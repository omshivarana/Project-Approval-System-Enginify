@extends('backend.layouts.master')

@section('main-content')
    <style>
        .project-form-container {
            max-width: 700px;
            margin: auto;
            margin-top: 40px;
        }

        .project-form-container .card {
            border-radius: 12px;
            border: none;
        }

        .project-form-container .card-header {
            font-size: 18px;
            font-weight: 600;
            padding: 15px;
        }

        .project-form-container .form-control {
            border-radius: 8px;
            padding: 10px;
        }

        .project-form-container .btn {
            border-radius: 8px;
            padding: 8px 20px;
        }

        .project-form-container .form-label {
            font-weight: 500;
        }

        .preview-box {
            margin-top: 10px;
        }
    </style>

    <div class="project-form-container">

        <div class="card shadow-sm">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            <div class="card-header bg-primary text-white">
                Submit New Project
            </div>

            <div class="card-body">

                <form id="projectForm" action="{{ route('project-submit-store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Project Title</label>
                        <input type="text" class="form-control" id="title" name="title"
                            placeholder="Enter project title" required>
                        <small class="text-danger d-none" id="titleError">Title is required</small>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"
                            placeholder="Write project description..." required></textarea>
                        <small class="text-danger d-none" id="descError">Description is required</small>
                    </div>

                    <!-- File Upload -->
                    <div class="mb-3">
                        <label class="form-label">Upload File</label>
                        <input type="file" class="form-control" id="file" name="file" required>

                        <small class="text-muted">Allowed: PDF, DOC, JPG, PNG</small>

                        <!-- Preview -->
                        <div class="preview-box" id="preview"></div>

                        <small class="text-danger d-none" id="fileError">Invalid file</small>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between mt-4">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">Submit Project</button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script>
        setTimeout(() => {
            let alert = document.querySelector('.alert');
            if (alert) {
                alert.style.display = 'none';
            }
        }, 3000);
    </script>
@endsection
