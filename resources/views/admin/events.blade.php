@extends('layout.index')

@section('content')
<style>

.container, 
.container .card, 
.container table {
    color: #f8f8f8 !important;
}


.container .card {
    background-color: #1c1c1c !important;
    border: none !important;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.6);
}


.table-responsive {
    overflow-x: auto;
}
table {
    width: 100%;
    border-collapse: collapse;
}
table thead tr {
    background-color: #111 !important;
    color: #ffd700 !important;
}
table tbody tr {
    background-color: #1c1c1c !important;
    color: #f8f8f8 !important;
}
table tbody tr:hover {
    background-color: #333 !important;
}


table img {
    max-width: 100%;
    height: auto;
    display: block;
}


.badge-warning { background-color: #ffd700 !important; color: #000 !important; }
.badge-success { background-color: #d4af37 !important; color: #000 !important; }
.badge-danger  { background-color: #ff4d4f !important; color: #fff !important; }
.badge-info    { background-color: #444 !important; color: #ffd700 !important; }


.btn {
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
}
.btn-success { background-color: #d4af37 !important; color: #000 !important; }
.btn-danger  { background-color: #ff4d4f !important; color: #fff !important; }
.btn-info    { background-color: #333 !important; color: #ffd700 !important; }


.btn:focus, .btn:active, .btn:focus-visible {
    box-shadow: none !important;
    outline: none !important;
}

/* Modal */
.modal-content {
    background-color: #1c1c1c !important;
    color: #f8f8f8 !important;
    border-radius: 12px !important;
}
.modal-header {
    background-color: #000 !important;
}
.btn-close-white { filter: invert(1); }

/* Alert */
.alert {
    background-color: #333 !important;
    color: #ffd700 !important;
    border: none !important;
}
.alert-success { background-color: #1c1c1c !important; color: #d4af37 !important; }
.alert-warning { background-color: #444 !important; color: #ffd700 !important; }
.alert-danger  { background-color: #2a0a0a !important; color: #ff4d4f !important; }


@media (max-width: 768px) {
    .btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .table thead {
        display: none; 
    }
    .table tbody td {
        display: block;
        width: 100%;
        text-align: right;
        padding-left: 50%;
        position: relative;
    }
    .table tbody td::before {
        content: attr(data-label);
        position: absolute;
        left: 15px;
        width: 45%;
        padding-right: 10px;
        font-weight: bold;
        text-align: left;
        color: #ffd700;
    }
}
</style>

<div class=" mt-5">
    <h2 class="mb-3">
        <i class="fas fa-calendar-check me-2 text-black"></i>
        <i class="text-black">Event Approvals</i>
        <span class="badge badge-warning ms-2">{{ count($events) }} Events</span>
    </h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header" style="background-color:#000; color:#ffd700;">
            <h5 class="mb-0"><i class="fas fa-table me-2"></i>Events Management</h5>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Organizer</th>
                        <th>Time & Place</th>
                        <th>Description</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                        <tr>
                            <td data-label="ID">{{ $event->id }}</td>
                            <td data-label="Title">{{ $event->title }}</td>
                            <td data-label="Organizer">
                                @if($event->user)
                                    <strong>{{ $event->user->name }}</strong><br>
                                    <small class="text-muted">{{ $event->user->email }}</small>
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                            <td data-label="Time & Place">
                                @if($event->event_time)
                                    <div class="mb-1"><i class="fas fa-clock me-1"></i>{{ $event->event_time->format('M d, Y h:i A') }}</div>
                                @endif
                                @if($event->place)
                                    <div><i class="fas fa-map-marker-alt me-1"></i>{{ Str::limit($event->place, 30) }}</div>
                                @endif
                            </td>
                            <td data-label="Description">{{ Str::limit($event->description, 50) }}</td>
                            <td data-label="Image">
                                @if($event->image)
                                    <img src="{{ asset('storage/'.$event->image) }}" alt="Event Image">
                                @else N/A @endif
                            </td>
                            <td data-label="Price">${{ $event->price }}</td>
                            <td data-label="Status">
                                @if($event->status == 'under_review')
                                    <span class="badge badge-warning"><i class="fas fa-clock me-1"></i>Pending</span>
                                @elseif($event->status == 'approved')
                                    <span class="badge badge-success"><i class="fas fa-check me-1"></i>Approved</span>
                                @else
                                    <span class="badge badge-danger"><i class="fas fa-times me-1"></i>Rejected</span>
                                @endif
                            </td>
                            <td data-label="Updated">
                                @if($event->updated_at->gt($event->created_at))
                                    <span class="badge badge-info">Updated</span><br>
                                    <small class="text-muted">{{ $event->updated_at->format('M d') }}</small>
                                @else
                                    <small class="text-muted">{{ $event->created_at->format('M d') }}</small>
                                @endif
                            </td>
                            <td data-label="Actions">
                                <div class="btn-group" role="group">
                                    @if($event->status !== 'approved')
                                        <form action="{{ route('admin.events.status', $event) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check"></i></button>
                                        </form>
                                    @endif
                                    @if($event->status !== 'rejected')
                                        <form action="{{ route('admin.events.status', $event) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></button>
                                        </form>
                                    @endif
                                    <a href="{{ route('events.show', $event->id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ $event->id }}', '{{ addslashes($event->title) }}')"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($events->hasPages())
            <div class="card-footer">{{ $events->links('custom-pagination') }}</div>
        @endif
    </div>
</div>

<!-- MASSEHE LMODAL -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <h5>Are you sure you want to delete this event?</h5>
                <p class="text-muted"><strong id="eventTitle"></strong></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-info" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Event</button>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(eventId, eventTitle) {
    document.getElementById('eventTitle').textContent = eventTitle;
    document.getElementById('confirmDeleteBtn').onclick = function() {
        document.getElementById('delete-form-' + eventId).submit();
    };
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}
</script>
@endsection
