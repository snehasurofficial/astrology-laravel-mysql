
<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Slots</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Slots</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <input type="text" class="form-control" placeholder="Search slots..." wire:model.debounce.500ms="search" style="width:220px;">
                    <a href="{{ route('slots.create') }}" class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Create Slot</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Astrologer</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Booked</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($slots as $slot)
                                    <tr>
                                        <td>{{ $slot->astrologer->name ?? '-' }}</td>
                                        <td>{{ $slot->start_time }}</td>
                                        <td>{{ $slot->end_time }}</td>
                                        <td><span class="badge bg-{{ $slot->is_booked ? 'danger' : 'success' }}">{{ $slot->is_booked ? 'Yes' : 'No' }}</span></td>
                                        <td class="text-end">
                                            <a href="{{ route('slots.edit', $slot->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <button type="button" class="btn btn-sm btn-danger" wire:click="deleteSlot({{ $slot->id }})" onclick="if(!confirm('Are you sure you want to delete this slot?')) return false;">Delete</button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center">No slots found.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $slots->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

