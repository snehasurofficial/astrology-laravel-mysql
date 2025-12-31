@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="fw-semibold mb-4">Course Categories</h4>
    <div class="row">
        <div class="col-lg-4 mb-4">
            <livewire:course-category-management.create-category />
        </div>
        <div class="col-lg-8">
            <livewire:course-category-management.list-categories />
        </div>
    </div>
</div>
@endsection
