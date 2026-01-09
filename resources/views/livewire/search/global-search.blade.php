<div class="nxl-content">

    <!-- ================= PAGE HEADER ================= -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="mb-1">Search</h5>
            </div>
            <ul class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item active">Search</li>
            </ul>
        </div>
    </div>
    <!-- ================= PAGE HEADER END ================= -->

    <!-- ================= MAIN CONTENT ================= -->
    <div class="main-content">

        <!-- Search Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form wire:submit="search">

                    <!-- Search Input -->
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-9 position-relative">
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="query"
                                class="form-control form-control-lg pe-5"
                                placeholder="Search products, courses, astrologers..."
                                autocomplete="off"
                            >

                            @if($query)
                                <button
                                    type="button"
                                    wire:click="clearSearch"
                                    class="btn btn-sm btn-light position-absolute top-50 end-0 translate-middle-y me-2"
                                >
                                    <i class="feather-x"></i>
                                </button>
                            @endif

                            <!-- Suggestions Dropdown -->
                            @if(!empty($suggestions) && !$showResults)
                                <div class="dropdown-menu show w-100 mt-1 shadow">
                                    @foreach($suggestions as $type => $items)
                                        @if(!empty($items))
                                            <h6 class="dropdown-header text-uppercase">
                                                {{ ucfirst($type) }}
                                            </h6>
                                            @foreach($items as $item)
                                                <button
                                                    type="button"
                                                    wire:click="$set('query', '{{ $item }}')"
                                                    class="dropdown-item"
                                                >
                                                    {{ $item }}
                                                </button>
                                            @endforeach
                                        @endif
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="col-lg-3 d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="feather-search me-2"></i> Search
                            </button>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="mt-3 d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" wire:model="selectedTypes" value="products" id="filterProducts">
                            <label class="form-check-label" for="filterProducts">Products</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" wire:model="selectedTypes" value="courses" id="filterCourses">
                            <label class="form-check-label" for="filterCourses">Courses</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" wire:model="selectedTypes" value="astrologers" id="filterAstrologers">
                            <label class="form-check-label" for="filterAstrologers">Astrologers</label>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <!-- ================= RESULTS ================= -->
        @if($showResults)
        <div class="row g-4">

            <!-- Products -->
            @if(!empty($results['products']) && $results['products']->isNotEmpty())
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            Products ({{ $results['products']->count() }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($results['products'] as $product)
                            <div class="col-md-6 col-lg-4">
                                <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                                    <div class="border rounded p-3 h-100 d-flex gap-3 hover-shadow">
                                        @if($product->image)
                                            <img src="{{ $product->image }}" class="rounded" width="70" height="70">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:70px;height:70px;">
                                                <i class="feather-box fs-3 text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-1 text-dark">{{ $product->name }}</h6>
                                            <span class="text-muted">₹{{ number_format($product->price, 2) }}</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Courses -->
            @if(!empty($results['courses']) && $results['courses']->isNotEmpty())
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            Courses ({{ $results['courses']->count() }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @foreach($results['courses'] as $course)
                            <a href="{{ route('courses.show', $course->id) }}" class="list-group-item list-group-item-action">
                                <h6 class="mb-1">{{ $course->title }}</h6>
                                <p class="mb-1 text-muted">{{ Str::limit($course->short_description, 100) }}</p>
                                <small class="text-primary fw-semibold">
                                    ₹{{ number_format($course->price, 2) }} · {{ $course->level }}
                                </small>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Astrologers -->
            @if(!empty($results['astrologers']) && $results['astrologers']->isNotEmpty())
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">
                            Astrologers ({{ $results['astrologers']->count() }})
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @foreach($results['astrologers'] as $astrologer)
                            <div class="col-md-6">
                                <a href="{{ route('astrologers.show', $astrologer->id) }}" class="text-decoration-none">
                                    <div class="border rounded p-3 d-flex gap-3 align-items-center">
                                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                             style="width:50px;height:50px;">
                                            {{ strtoupper(substr($astrologer->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 text-dark">{{ $astrologer->name }}</h6>
                                            <small class="text-muted">{{ $astrologer->specialization }}</small><br>
                                            @if($astrologer->rate)
                                                <small class="text-primary fw-semibold">
                                                    ₹{{ $astrologer->rate }}/session
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- No Results -->
            @if(empty($results) || (
                (!empty($results['products']) && $results['products']->isEmpty()) &&
                (!empty($results['courses']) && $results['courses']->isEmpty()) &&
                (!empty($results['astrologers']) && $results['astrologers']->isEmpty())
            ))
            <div class="col-12">
                <div class="card text-center p-5">
                    <i class="feather-search fs-1 text-muted mb-3"></i>
                    <h5>No results found</h5>
                    <p class="text-muted">Try adjusting your search or filters</p>
                </div>
            </div>
            @endif

        </div>
        @endif

    </div>
    <!-- ================= MAIN CONTENT END ================= -->

</div>
