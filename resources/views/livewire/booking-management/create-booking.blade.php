<div class="nxl-content">

    <!-- ================= PAGE HEADER ================= -->
    <div class="page-header d-flex align-items-center">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="mb-1">Create New Booking</h5>
            </div>

            <ul class="breadcrumb mb-0 ms-3">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item">Booking</li>
            </ul>
        </div>


    </div>
    <!-- ================= PAGE HEADER END ================= -->


    <!-- ================= MAIN CONTENT ================= -->
    <div class="main-content">
        <div class="row g-4">

            <!-- BOOKING FORM -->
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <form wire:submit.prevent="submit" id="bookingForm" novalidate>

                            <div class="row g-3">

                                <!-- Full Name -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Full Name</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="name"
                                           placeholder="Your full name">
                                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Phone -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="tel" class="form-control"
                                           wire:model.defer="phone"
                                           placeholder="+91 98765 43210">
                                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email (optional)</label>
                                    <input type="email" class="form-control"
                                           wire:model.defer="email"
                                           placeholder="you@example.com">
                                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Consultation Type -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Consultation Type</label>
                                    <select class="form-select" wire:model.defer="consultationType">
                                        <option value="video">Video Call</option>
                                        <option value="phone">Phone Call</option>
                                        <option value="inperson">In-person</option>
                                    </select>
                                </div>

                                <!-- Birth Date -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Birth Date</label>
                                    <input type="date" class="form-control"
                                           wire:model.defer="birthDate">
                                    <small class="text-muted">Optional — improves chart accuracy</small>
                                </div>

                                <!-- Birth Time -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Birth Time</label>
                                    <input type="time" class="form-control"
                                           wire:model.defer="birthTime">
                                </div>

                                <!-- Place -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Place of Birth / Current City</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="place"
                                           placeholder="City, Country">
                                </div>

                                <!-- Astrologer -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Choose Astrologer</label>
                                    <select class="form-select" wire:model.live="astrologer">
                                        <option value="">-- Select Astrologer --</option>
                                        @foreach($astrologers as $astro)
                                            <option value="{{ $astro->id }}">{{ $astro->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('astrologer') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Duration (read-only) -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Session Duration</label>
                                    <input type="text" class="form-control" value="{{ optional($astrologers->firstWhere('id', (int) $astrologer))->duration ?? 'N/A' }} minutes" readonly>
                                </div>

                                <!-- Date -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Preferred Date</label>
                                    <input type="date" class="form-control"
                                           wire:model.live="date">
                                    @error('date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Slots -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Available Slots</label>
                                    <select class="form-select" wire:model="timeSlot">
                                        <option value="">-- Choose a Slot --</option>
                                        @foreach($slots as $s)
                                            <option value="{{ $s->id }}">
                                                @if(method_exists($s->start_time, 'format'))
                                                    {{ $s->start_time->format('h:i A') }}
                                                @else
                                                    {{ date('h:i A', strtotime($s->start_time)) }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('timeSlot') <small class="text-danger">{{ $message }}</small> @enderror

                                    <div class="mt-1 text-muted small">
                                        Selected Slot:
                                        <strong>
                                            @php
                                                $selectedSlot = collect($slots)->where('id', $timeSlot)->first();
                                            @endphp
                                            @if($selectedSlot)
                                                @if(method_exists($selectedSlot->start_time, 'format'))
                                                    {{ $selectedSlot->start_time->format('h:i A') }}
                                                @else
                                                    {{ date('h:i A', strtotime($selectedSlot->start_time)) }}
                                                @endif
                                            @else
                                                None
                                            @endif
                                        </strong>
                                    </div>
                                </div>

                                <!-- Notes -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Notes / Questions</label>
                                    <textarea class="form-control" rows="3"
                                              wire:model.defer="notes"
                                              placeholder="Briefly describe your concern"></textarea>
                                </div>

                                <!-- Payment -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Payment Method</label>
                                    <select class="form-select" wire:model.defer="payment">
                                        <option value="upi">UPI</option>
                                        <option value="card">Card</option>
                                        <option value="cod">Pay on Arrival</option>
                                        <option value="wallet">Wallet</option>
                                    </select>
                                </div>

                                <!-- Promo -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Promo Code</label>
                                    <input type="text" class="form-control"
                                           wire:model.defer="promo"
                                           placeholder="Enter promo code">
                                </div>

                            </div>

                            <!-- SUMMARY -->
                            <div class="row mt-4 align-items-center">
                                <div class="col-md-8">
                                    <div class="border rounded p-3 bg-light">
                                        <strong>Booking Summary</strong>
                                        <div class="mt-1">
                                            @if($timeSlot && $date)
                                                Slot: {{ $date }}
                                                @if($selectedSlot)
                                                    @if(method_exists($selectedSlot->start_time, 'format'))
                                                        {{ $selectedSlot->start_time->format('h:i A') }}
                                                    @else
                                                        {{ date('h:i A', strtotime($selectedSlot->start_time)) }}
                                                    @endif
                                                @endif
                                            @else
                                                No slot selected
                                            @endif
                                        </div>
                                        <div class="fw-semibold mt-1">
                                            Amount: ₹{{ $bookingAmount }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    

                                    <button type="submit" class="btn btn-primary">
                                        Book Appointment
                                    </button>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- ================= MAIN CONTENT END ================= -->

</div>
