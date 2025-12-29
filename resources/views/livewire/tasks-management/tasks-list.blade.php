<div class="nxl-content">
<style>
    [wire\\:loading\\.class] { transition: .3s; }
</style>
<style>
.slide-over-enter {
    transform: translateX(100%);
}
.slide-over-enter-active {
    transform: translateX(0%);
    transition: transform .3s ease-in-out;
}
.slide-over-leave {
    transform: translateX(0%);
}
.slide-over-leave-active {
    transform: translateX(100%);
    transition: transform .3s ease-in-out;
}
</style>

    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Task Management</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Task List</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex d-md-none">
                    <a href="javascript:void(0)" class="page-header-right-close-toggle">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back</span>
                    </a>
                </div>
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <a href="javascript:void(0);" class="btn btn-icon btn-light-brand" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne">
                        <i class="feather-bar-chart"></i>
                    </a>
                    <a href="{{ route('tasks.create') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Create Task</span>
                    </a>
                </div>
            </div>

            <div class="d-md-none d-flex align-items-center">
                <a href="javascript:void(0)" class="page-header-right-open-toggle">
                    <i class="feather-align-right fs-20"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="content-area-body">

            @foreach($groupedTasks as $groupTitle => $tasks)
            <div class="card stretch stretch-full mb-3">

                <!-- Collapse Header -->
                <a href="javascript:void(0);" class="card-header" data-bs-toggle="collapse"
                    data-bs-target="#collapse_{{ \Illuminate\Support\Str::slug($groupTitle) }}">
                    <h5 class="mb-0">{{ $groupTitle }}</h5>
                </a>

                <!-- Collapse Body -->
                <div class="card-body collapse show" id="collapse_{{ \Illuminate\Support\Str::slug($groupTitle) }}">
                    <ul class="list-unstyled mb-0">

                        @foreach($tasks as $task)
                        {{-- ensure $task is a Model instance --}}
                        @if(! is_null($task) && isset($task->id))
                        <li class="single-task-list p-3 mb-3 border border-dashed rounded-3">
                            <div class="d-flex align-items-center justify-content-between">

                                <!-- Left Section -->
                                <div class="d-flex align-items-center gap-3 me-3">

                                    <!-- Checkbox -->
                                    <div class="custom-control custom-checkbox me-2">
                                        <input type="checkbox" class="custom-control-input"
                                            id="taskCheck{{ $task->id }}">
                                        <label class="custom-control-label c-pointer"
                                            for="taskCheck{{ $task->id }}"></label>
                                    </div>

                                    <!-- Task Info -->
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="lh-base"><i class="feather-star"></i></div>

                                        {{-- pass id explicitly to route to avoid implicit model binding surprises --}}
                                        <a href="{{ route('tasks.show', ['task' => $task->id]) }}" class="single-task-list-link">

                                            <!-- Title + Priority -->
                                            <div class="fs-13 fw-bold text-truncate-1-line">
                                                {{ $task->task_subject }}

                                                <span class="ms-2 badge
                                                    @if($task->priority == 'High') bg-soft-danger text-danger
                                                    @elseif($task->priority == 'Medium') bg-soft-warning text-warning
                                                    @elseif($task->priority == 'Low') bg-soft-success text-success
                                                    @else bg-soft-primary text-primary
                                                    @endif">
                                                    {{ ucfirst($task->priority) }}
                                                </span>
                                            </div>

                                            <!-- Subtitle -->
                                            <div class="fs-12 text-muted text-truncate-1-line">
                                                Customer: {{ $task->customer_name ?? 'N/A' }}
                                                |
                                                Assigned: {{ $task->assigned_to ?? 'N/A' }}
                                            </div>

                                        </a>
                                    </div>
                                </div>

                                <!-- Right Section -->
                                <div class="d-flex flex-shrink-0 align-items-center gap-3">

                                    <!-- Status Badge -->
                                    <div class="badge
                                        @if($task->status == 'Open') bg-success text-white
                                        @elseif($task->status == 'N') bg-warning text-dark
                                        @elseif($task->status == 'Response Needed') bg-primary text-white
                                        @else bg-secondary text-white
                                        @endif
                                    ">
                                        {{ $task->status }}
                                    </div>

                                    <!-- Date -->
                                    <div class="d-md-inline-block d-none me-3">
                                       {{ optional($task->created_at)->format('d M, Y') ?? 'N/A' }}

                                    </div>

                                    <!-- Menu -->
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-md"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('tasks.show',$task->id)}}" wire:navigate class="dropdown-item" >
                                                View Task
                                            </a>
                                            <a class="dropdown-item text-danger"
                                                wire:click.prevent="deleteTask({{ $task->id }})"
                                                style="cursor:pointer">
                                                Delete
                                            </a>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        </li>
                        @endif
                        @endforeach

                    </ul>
                </div>
            </div>
            @endforeach

        </div>
    </div>
    <!-- [ Main Content ] end -->




@if($showSidebar && $selectedTask)
    <!-- Overlay -->
    <div class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
         style="z-index: 1040;"
         wire:click="closeSidebar">
    </div>

    <!-- Slide-over Sidebar -->
    <div class="position-fixed top-0 end-0 h-100 bg-white shadow-lg"
         style="width: 420px; z-index:1050; overflow-y:auto;
                transition: transform 0.3s ease-in-out;
                transform: translateX(0);">

        <!-- Header -->
        <div class="border-bottom p-3 d-flex align-items-center justify-content-between">
            <h5 class="m-0">{{ $selectedTask->task_subject }}</h5>
            <button class="btn-close" wire:click="closeSidebar"></button>
        </div>

        <!-- Body -->
        <div class="p-3">

            <p><strong>Customer:</strong> {{ $selectedTask->customer_name ?: 'N/A' }}</p>
            <p><strong>Assigned To:</strong> {{ $selectedTask->assigned_to ?: 'N/A' }}</p>
            <p><strong>Status:</strong> {{ $selectedTask->status }}</p>
            <p><strong>Priority:</strong> {{ ucfirst($selectedTask->priority) }}</p>

            <p class="mt-3"><strong>Description:</strong></p>
            <div class="p-2 border rounded bg-light" style="min-height:80px;">
                {!! $selectedTask->description !!}
            </div>

            <p class="mt-3">
                <strong>Created On:</strong>
                {{ optional($selectedTask->created_at)->format('d M, Y') }}
            </p>

            <hr>

            <!-- Action Buttons -->
            <div class="d-flex gap-2">
                <button class="btn btn-secondary" wire:click="closeSidebar">Close</button>

                {{-- <a href="{{ route('tasks.edit', $selectedTask->id) }}"
                   class="btn btn-primary">
                    Edit
                </a> --}}
            </div>

        </div>

    </div>
@endif











</div>
