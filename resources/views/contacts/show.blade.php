@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Left Profile Card -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">

                    {{-- Circle Avatar --}}
                    <div class="d-flex justify-content-center mb-3">
                        <div class="rounded-circle text-white d-flex align-items-center justify-content-center"
                            style="width: 60px; height: 60px; font-size: 24px;
                                   background-color: {{ stringColor($contact->name) }};">
                            {{ strtoupper(substr($contact->name, 0, 1)) }}
                        </div>
                    </div>

                    <h5 class="mb-3">{{ $contact->name }}</h5>
                    <hr>

                    @php
                        use Carbon\Carbon;
                        $latestFollowUp = $contact->followUps->last();
                        $creationDateRaw = $contact->creation_date ?? $contact->created_at; // prefer custom creation_date if present
                        $creationDate = $creationDateRaw ? Carbon::parse($creationDateRaw)->format('j M Y') : '--';
                        $quotationDate = $contact->quotation_date ? Carbon::parse($contact->quotation_date)->format('j M Y') : '--';

                        // Helper to render a status badge consistently
                        function renderStatusBadge($status) {
                            if ($status === 'Attended') return '<span class="badge bg-success">Attended</span>';
                            if ($status === 'Not Attended') return '<span class="badge bg-danger">Not Attended</span>';
                            if ($status === 'Rescheduled') return '<span class="badge bg-warning text-dark">Rescheduled</span>';
                            if ($status === 'Not Interested') return '<span class="badge bg-secondary">Not Interested</span>';
                            if ($status === 'Warm') return '<span class="badge bg-info text-dark">Warm</span>';
                            return '<span class="badge bg-light text-dark">--</span>';
                        }
                    @endphp

                    <div class="text-start small">
                        <p class="mb-2"><strong>Email:</strong> {{ $contact->email ?? '--' }}</p>
                        <p class="mb-2"><strong>Phone:</strong> {{ $contact->phone ?? '--' }}</p>
                        <p class="mb-2"><strong>Organization:</strong> {{ $contact->organization_name ?? '--' }}</p>
                        <p class="mb-2"><strong>Contact Person:</strong> {{ $contact->contact_person ?? '--' }}</p>
                        <p class="mb-2"><strong>Location:</strong> {{ $contact->location ?? '--' }}</p>
                        <p class="mb-2"><strong>Source:</strong> {{ $contact->source ?? '--' }}</p>
                        <p class="mb-2"><strong>Sales Agent:</strong> {{ $contact->sales_agent ?? '--' }}</p>
                        <p class="mb-2"><strong>Creation Date:</strong> {{ $creationDate }}</p>
                        <p class="mb-2"><strong>Quotation Date:</strong> {{ $quotationDate }}</p>
                        <p class="mb-2"><strong>Notes:</strong> {{ $contact->notes ?? '--' }}</p>

                        <hr class="my-3">

                        <p class="mb-2">
                            <strong>Latest Status:</strong>
                            {!! $latestFollowUp ? renderStatusBadge($latestFollowUp->status) : '<span class="badge bg-light text-dark">--</span>' !!}
                        </p>
                        <p class="mb-2"><strong>Latest Remarks:</strong> {{ $latestFollowUp->remarks ?? '--' }}</p>
                        @if($latestFollowUp)
                            <p class="text-muted">
                                <i class="bi bi-clock-history"></i>
                                {{ Carbon::parse($latestFollowUp->follow_up_date)->format('j M Y, g:i A') }}
                            </p>
                        @endif
                    </div>

                    <a href="{{ route('contacts.edit', $contact->id) }}" class="btn mt-2 w-100" style="background-color: #6c757d; border-color: #6c757d; color: white;" onmouseover="this.style.backgroundColor='#5a6268'; this.style.borderColor='#545b62';" onmouseout="this.style.backgroundColor='#6c757d'; this.style.borderColor='#6c757d';">
                        Edit Contact
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Panel: Follow-Ups -->
        <div class="col-md-8">
            <div class="card shadow-sm p-3">
                <ul class="nav nav-tabs mb-3">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">All</a>
                    </li>
                    {{-- Add tabs if needed --}}
                </ul>

                <h5 class="fw-bold">Activity Timeline</h5>

                @if($contact->followUps->count())
                    @foreach($contact->followUps->sortByDesc('follow_up_date') as $followUp)
                        <div class="alert bg-light d-flex align-items-start mb-3">
                            <div class="me-3">
                                <span class="btn btn-sm btn-outline-warning rounded-circle">
                                    <i class="bi bi-gear-fill"></i>
                                </span>
                            </div>
                            <div>
                                <div>
                                   <strong>Status:</strong> 
                                   @if($followUp->status === 'Attended')
                                       <span class="badge bg-success">{{ $followUp->status }}</span>
                                   @elseif($followUp->status === 'Not Attended')
                                       <span class="badge bg-danger">{{ $followUp->status }}</span>
                                   @elseif($followUp->status === 'Rescheduled')
                                       <span class="badge bg-warning text-dark">{{ $followUp->status }}</span>
                                   @elseif($followUp->status === 'Not Interested')
                                       <span class="badge bg-secondary">{{ $followUp->status }}</span>
                                   @elseif($followUp->status === 'Warm')
                                       <span class="badge bg-info text-dark">{{ $followUp->status }}</span>
                                   @else
                                       <span class="badge bg-light text-dark">N/A</span>
                                   @endif

                                   <strong>Remarks:</strong> {{ $followUp->remarks }}
                                </div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($followUp->follow_up_date)->format('j M Y, g:i A') }}
                                    — By {{ $contact->name }}
                                </small>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-muted">No follow-ups found.</div>
                @endif

                <!-- Follow-Up Form -->
                <form action="{{ route('contacts.follow-up.store', $contact->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="contact_id" value="{{ $contact->id }}">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="date" name="follow_up_date" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label>Status</label>
                            <select name="status" class="form-select" required>
                                <option value="Attended">Attended</option>
                                <option value="Not Attended">Not Attended</option>
                                <option value="Rescheduled">Rescheduled</option>
                                <option value="Not Interested">Not Interested</option>
                                <option value="Warm">Warm</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Remarks</label>
                            <input type="text" name="remarks" class="form-control">
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <button class="btn" style="background-color: #aec736; color: white;">Add Follow-Up</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
