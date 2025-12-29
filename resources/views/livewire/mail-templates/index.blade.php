<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div>
                <h5 class="m-b-5 fw-semibold">Email Templates</h5>
                <small class="text-muted">Manage all system-generated email templates</small>
            </div>

            <ul class="breadcrumb ms-3 m-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">Email Templates</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto d-flex align-items-center gap-2">

            <a href="{{ route('mail-templates.create') }}" class="btn btn-primary">
                <i class="feather-plus me-2"></i> Create Template
            </a>
        </div>
    </div>


    <!-- Main Content -->
    <div class="main-content">
        <div class="card shadow-sm border-0 stretch stretch-full">
            <div class="card-body p-4">

                <!-- Search Bar -->
          

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Subject</th>
                                <th>Variables</th>
                                <th>Last Updated</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($templates as $t)
                            <tr>
                                <td class="fw-semibold">{{ $t->name }}</td>

                                <td>{{ Str::limit($t->subject, 60) }}</td>

                                <td style="max-width: 240px; white-space: normal;">
                                    <div style="display: flex; flex-wrap: wrap; gap: 6px;">
                                        @if($t->available_variables)
                                        @foreach($t->available_variables as $v)
                                        <span class="badge bg-light text-dark border">
                                            &#123;&#123; {{ $v }} &#125;&#125;
                                        </span>
                                        @endforeach
                                        @else
                                        <em class="text-muted">None</em>
                                        @endif
                                    </div>
                                </td>




                                <td>
                                    <span class="text-muted small">
                                        {{ $t->updated_at->diffForHumans() }}
                                    </span>
                                </td>

                                <td class="text-end">
                                    <div class="btn-group">

                                        <a href="{{ route('mail-templates.edit', $t->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="feather-edit"></i>
                                        </a>

                                        <a href="{{ route('mail-templates.preview', $t->id) }}"
                                            class="btn btn-sm btn-outline-success">
                                            <i class="feather-eye"></i>
                                        </a>

                                        <button class="btn btn-sm btn-outline-danger"
                                            onclick="confirmDeletion({{ $t->id }})">
                                            <i class="feather-trash-2"></i>
                                        </button>

                                    </div>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No email templates found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-3">
                    {{ $templates->links() }}
                </div>

            </div>
        </div>
    </div>
</div>


<!-- Delete Confirmation -->
<script>
    function confirmDeletion(id) {
        Swal.fire({
            title: 'Delete Template?',
            text: "This email template will be permanently removed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('delete', {
                    id
                });
            }
        });
    }
</script>