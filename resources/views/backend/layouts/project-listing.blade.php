@extends('backend.layouts.master')

@section('main-content')
    <style>
        .project-list-container {
            margin-top: 30px;
        }

        .search-box {
            width: 220px;
        }

        .status-filter {
            width: 150px;
        }
    </style>

    <div class="project-list-container">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Project List</h4>

            <div class="d-flex gap-2">
                <input type="text" id="search" class="form-control search-box" placeholder="Search project...">

                <select id="statusFilter" class="form-select status-filter">
                    <option value="">All</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
        </div>

        <!-- BULK ACTION (Admin Only) -->
        @if (auth()->user()->role == 'admin')
            <div class="mb-3">
                <button class="btn btn-success btn-sm" onclick="bulkAction('approved')">Approve Selected</button>
                <button class="btn btn-danger btn-sm" onclick="bulkAction('rejected')">Reject Selected</button>
            </div>
        @endif

        <!-- TABLE -->
        <div class="card shadow-sm">
            <div class="card-body">

                <table class="table table-hover align-middle" id="projectTable">

                    <thead>
                        <tr>
                            @if (auth()->user()->role == 'admin')
                                <th><input type="checkbox" id="selectAll"></th>
                            @endif

                            <th>Project</th>

                            @if (auth()->user()->role == 'admin')
                                <th>User</th>
                            @endif

                            <th>Submit Date</th>
                            <th>Status</th>

                            @if (auth()->user()->role == 'admin')
                                <th>Last Updated</th>
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($projects as $project)
                            <tr>
                                @if (auth()->user()->role == 'admin')
                                    <td><input type="checkbox" class="projectCheckbox" value="{{ $project->id }}"></td>
                                @endif

                                <td>{{ $project->title }}</td>

                                @if (auth()->user()->role == 'admin')
                                    <td>{{ $project->user_name }}</td>
                                @endif

                                <td>{{ $project->created_at->format('d-M-Y') }}</td>

                                <td class="status">
                                    <span
                                        class="badge bg-{{ $project->status == 'pending' ? 'warning text-dark' : ($project->status == 'approved' ? 'success' : 'danger') }}">
                                        {{ strtolower($project->status) }}
                                    </span>
                                </td>

                                @if (auth()->user()->role == 'admin')
                                    <td>{{ $project->updated_at->format('d-M-Y') }}</td>

                                    <td>
                                        @if ($project->status == 'pending')
                                            <!-- Approve -->
                                            <form method="POST" action="{{ route('project.updateStatus', $project->id) }}"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="approved">
                                                <button class="btn btn-success btn-sm">
                                                    <i class="bi bi-check"></i>
                                                </button>
                                            </form>

                                            <!-- Reject -->
                                            <button class="btn btn-danger btn-sm" onclick="showReject({{ $project->id }})">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        @else
                                            <span class="text-muted">No Action</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>

    </div>


    <!-- REJECT MODAL -->
    <div class="modal fade" id="rejectModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('project.updateStatus') }}">
                    @csrf

                    <input type="hidden" name="project_id" id="rejectProjectId">

                    <div class="modal-header">
                        <h5>Reject Project</h5>
                    </div>

                    <div class="modal-body">
                        <textarea name="reason" class="form-control" placeholder="Enter reason..." required></textarea>
                        <input type="hidden" name="status" value="rejected">
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-danger">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- JS -->


    <script>
        const searchInput = document.getElementById('search');
        const statusFilter = document.getElementById('statusFilter');

        function filterTable() {

            let searchValue = searchInput.value.toLowerCase();
            let statusValue = statusFilter.value.toLowerCase();

            document.querySelectorAll('#projectTable tbody tr').forEach(row => {

                let text = row.innerText.toLowerCase();

                let statusElement = row.querySelector('.status');
                let status = statusElement ? statusElement.innerText.toLowerCase() : '';

                let matchSearch = text.includes(searchValue);
                let matchStatus = statusValue === '' || status.includes(statusValue);

                if (matchSearch && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function showReject(id) {
            document.getElementById('rejectProjectId').value = id;
            new bootstrap.Modal(document.getElementById('rejectModal')).show();
        }



        function bulkAction(status) {

            let ids = [];

            document.querySelectorAll('.projectCheckbox:checked').forEach(cb => {
                ids.push(cb.value);
            });

            if (ids.length === 0) {
                alert('Please select at least one project');
                return;
            }

            fetch("{{ route('project.bulkUpdate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        ids: ids,
                        status: status
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert(data.message);
                    location.reload();
                })
                .catch(error => {
                    console.error(error);
                    alert('Something went wrong');
                });
        }

        // events
        searchInput.addEventListener('keyup', filterTable);
        statusFilter.addEventListener('change', filterTable);
    </script>
@endsection
