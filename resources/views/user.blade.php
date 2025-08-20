<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
<style>
    
.btn:focus, .btn:active, .btn:focus-visible {
    box-shadow: none !important;
    outline: none !important;
}


.btn-primary:active, .btn-info:active, .btn-outline-light:active, .btn-outline-danger:active {
    background-color: #FFD700 !important; 
    color: #000 !important;
}

    body {
        background-color: #000;
        color: #fff;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    h1, h3, h4, h5 {
        color: #FFD700;
    }
    .card {
        background: linear-gradient(145deg, #0d0d0d, #1a1a1a);
        border-radius: 1rem;
        box-shadow: 0 8px 30px rgba(255, 215, 0, 0.3);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(255, 215, 0, 0.5);
    }
    .card-header {
        background-color: #111;
        color: #FFD700;
        border-bottom: none;
        font-weight: bold;
    }
    .btn-primary, .btn-info {
        background-color: #FFD700;
        color: #000;
        font-weight: bold;
        border: none;
        transition: 0.3s;
    }
    .btn-primary:hover, .btn-info:hover {
        background-color: #fff;
        color: #000;
        transform: scale(1.05);
    }
    .btn-outline-danger {
        border-color: #FFD700;
        color: #FFD700;
        font-weight: bold;
    }
    .btn-outline-danger:hover {
        background-color: #FFD700;
        color: #000;
    }
    .badge {
        background-color: #FFD700;
        color: #000;
        font-weight: bold;
    }
    table thead {
        background-color: #111;
        color: #FFD700;
    }
    table tbody tr:hover {
        background-color: #1a1a1a;
    }
    .alert {
        border-radius: 1rem;
        background-color: #111;
        color: #FFD700;
        border: 1px solid #FFD700;
    }
    a {
        text-decoration: none;
        color: #FFD700;
    }
    a:hover {
        color: #fff;
    }
</style>
</head>
<body>
<div class="container mt-5">

    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h1 class="display-4">
                <i class="fas fa-user me-3"></i>Hello, {{ $user->name }}! 👋 <!--heta nedir icon hena-->
            </h1>
            <p class="lead text-white-50">Welcome to your User Dashboard</p>
        </div>
        <div class="col-md-4 text-end">
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
    </div>

 
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

  
    <div class="row mb-5">
        <div class="col-md-6 mb-3">
            <div class="card h-100 text-center p-4">
                <i class="fas fa-calendar-alt mb-3" style="font-size:3rem; color:#FFD700;"></i>
                <h4 class="card-title text-white">Browse Events</h4>
                <p class="card-text text-white-50">Discover amazing events happening around you</p>
                <a href="{{ route('events.index') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-search me-2"></i>Explore Events
                </a>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card h-100 text-center p-4">
                <i class="fas fa-home mb-3" style="font-size:3rem; color:#FFD700;"></i>
                <h4 class="card-title text-white">Visit Homepage</h4>
                <p class="card-text text-white-50">Go back to the main website</p>
                <a href="{{ route('hello') }}" class="btn btn-info btn-lg">
                    <i class="fas fa-home me-2"></i>Homepage
                </a>
            </div>
        </div>
    </div>

    @php
        $paidParticipations = $user->participations ? $user->participations->where('type','paid') : collect();
        $freeParticipations = $user->participations ? $user->participations->where('type','free') : collect();
    @endphp

    <!-- acheter Tk -->
    @if($paidParticipations->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-shopping-cart me-2"></i>My Purchased Tickets
            <span class="badge ms-2">{{ $paidParticipations->count() }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover text-white">
                    <thead>
                        <tr>
                            <th>Event</th>
                            <th>Date & Location</th>
                            <th>Amount Paid</th>
                            <th>Purchase Date</th>
                            <th>Confirmation</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($paidParticipations->sortByDesc('created_at') as $ticket)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($ticket->event->image)
                                    <img src="{{ asset('storage/'.$ticket->event->image) }}" class="rounded me-3" width="50" height="50" style="object-fit:cover;">
                                    @else
                                    <div class="bg-warning rounded me-3 d-flex align-items-center justify-content-center" style="width:50px;height:50px;">
                                        <i class="fas fa-calendar text-dark"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <h6>{{ $ticket->event->title }}</h6>
                                        <small class="text-white-50">{{ Str::limit($ticket->event->description,50) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <i class="fas fa-calendar me-1 text-warning"></i>
                                    {{ $ticket->event->event_time ? $ticket->event->event_time->format('M d, Y') : 'TBA' }}
                                </div>
                                <div>
                                    <i class="fas fa-map-marker-alt me-1 text-warning"></i>
                                    {{ $ticket->event->place ?? 'Location TBA' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge">{{ number_format($ticket->amount_paid,2) }} $</span>
                            </td>
                            <td>
                                <small>{{ $ticket->created_at->format('M d, Y') }}</small>
                            </td>
                            <td>
                                <code class="bg-white text-black p-1 rounded">TKT-{{ str_pad($ticket->id,6,'0',STR_PAD_LEFT) }}</code>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('events.show',$ticket->event->id) }}" class="btn btn-outline-light btn-sm"><i class="fas fa-eye text-black"></i></a>
                                    <button class="btn btn-outline-light btn-sm" onclick="downloadReceipt({{ $ticket->id }})"><i class="fas fa-download text-black"></i></button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Free Event  -->
    <div class="card mb-5">
        <div class="card-header">
            <i class="fas fa-users me-2"></i>Free Event Participations
            <span class="badge ms-2">{{ $freeParticipations->count() }}</span>
        </div>
        <div class="card-body">
            @if($freeParticipations->count() > 0)
            <div class="row">
                @foreach($freeParticipations as $participation)
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        @if($participation->event->image)
                        <img src="{{ asset('storage/'.$participation->event->image) }}" class="card-img-top" style="height:200px;object-fit:cover;">
                        @endif
                        <div class="card-body">
                            <h5>{{ $participation->event->title }}</h5>
                            <p class="text-white">{{ Str::limit($participation->event->description,100) }}</p>
                            <span class="badge">Free Event</span>
                        </div>
                        <div class="card-footer bg-transparent text-center">
                            <a href="{{ route('events.show',$participation->event->id) }}" class="btn btn-outline-light btn-sm">View Event</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <i class="fas fa-ticket-alt fa-3x mb-3"></i>
                <h5>No Event Participations Yet</h5>
                <a href="{{ route('events.index') }}" class="btn btn-primary">Browse Events</a>
            </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function downloadReceipt(participationId) {
    const participations = @json($user->participations);
    const participation = participations.find(p => p.id === participationId);
    if(!participation){alert('Participation not found!'); return;}
    const receiptHtml = `
    <!DOCTYPE html><html><head><title>Receipt</title></head><body>
    <h1>Payment Receipt</h1>
    <p>Event: ${participation.event.title}</p>
    <p>Amount Paid: $${parseFloat(participation.amount_paid).toFixed(2)}</p>
    <p>Confirmation: TKT-${participation.id.toString().padStart(6,'0')}</p>
    </body></html>`;
    const blob = new Blob([receiptHtml],{type:'text/html'});
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `receipt-TKT-${participation.id.toString().padStart(6,'0')}.html`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}
</script>
</body>
</html>
