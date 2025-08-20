<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organisateur Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #000000;
            color: #FFFFFF;
        }

        .text-gold {
            color: #FFD700 !important;
        }

        .bg-gold {
            background-color: #FFD700 !important;
        }

        .border-gold {
            border-color: #FFD700 !important;
        }

        .btn-gold {
            background-color: #FFD700;
            color: #000000;
            border-color: #FFD700;
        }

        .btn-gold:hover {
            background-color: #e6c300;
            border-color: #e6c300;
            color: #000000;
        }

        .btn-outline-gold {
            color: #FFD700;
            border-color: #FFD700;
        }

        .btn-outline-gold:hover {
            background-color: #FFD700;
            color: #000000;
        }

        .card {
            background-color: #1a1a1a;
            border: 1px solid #FFD700;
        }

        .card-header {
            background-color: #000000;
            border-bottom: 1px solid #FFD700;
        }

        .alert-success {
            background-color: #000;
            border-color: #FFD700;
            color: #FFD700;
        }

        .alert-warning {
            background-color: #000;
            border-color: #FFD700;
            color: #FFD700;
        }
        
        .alert-danger {
            background-color: #000;
            border-color: #dc3545;
            color: #dc3545;
        }

        .table {
            background-color: #000000;
            color: #FFFFFF;
        }

        .table-hover tbody tr:hover {
            background-color: #333333;
            color: #FFD700;
        }

        thead.table-light {
            background-color: #1a1a1a !important;
            color: #FFD700;
        }

        .badge.bg-success {
            background-color: #FFD700 !important;
            color: #000000 !important;
        }

        .badge.bg-warning {
            background-color: #FFD700 !important;
            color: #000000 !important;
        }
        .badge.bg-info {
            background-color: #FFFFFF !important;
            color: #000000 !important;
        }

        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

    </style>
</head>
<body class="bg-black text-white">
    <div class="container mt-5">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h1 class="display-4 text-gold">
                    <i class="fas fa-calendar-plus me-3"></i>
                    Hello, {{ $user->name }}! 👋
                </h1>
                <p class="lead text-white-50">Welcome to your Organisateur Dashboard</p>
            </div>
            <div class="col-md-4 text-end">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-gold">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Event  Notifications -->
        @php
            $recentlyApproved = $user->events->where('status', 'approved')->where('updated_at', '>=', now()->subDays(7));
            $recentlyRejected = $user->events->where('status', 'rejected')->where('updated_at', '>=', now()->subDays(7));

            //  purchase (akhir 7 ayam)
            $recentPurchases = \App\Models\EventParticipation::with(['event', 'user'])
                ->whereHas('event', function($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->where('type', 'paid')
                ->where('created_at', '>=', now()->subDays(7))
                ->orderBy('created_at', 'desc')
                ->get();
        @endphp

        @if($recentlyApproved->count() > 0)
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h6><i class="fas fa-check-circle me-2"></i>🎉 Great News!</h6>
                @foreach($recentlyApproved as $event)
                    <div class="mb-1">
                        <strong>"{{ $event->title }}"</strong> has been approved and is now live!
                        <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-outline-gold ms-2">View Event</a>
                    </div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($recentlyRejected->count() > 0)
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Action Required</h6>
                @foreach($recentlyRejected as $event)
                    <div class="mb-1">
                        <strong>"{{ $event->title }}"</strong> was rejected. Please review and update your event.
                        <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-outline-gold ms-2">Edit Event</a>
                    </div>
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Recent Activity Notifications -->
        @php
           
            $recentNotifications = $user->notifications()
                ->recent(7)
                ->orderBy('created_at', 'desc')
                ->get();
        @endphp

        @if($recentNotifications->count() > 0)
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h6><i class="fas fa-bell me-2"></i>🎉 Recent Notifications!</h6>
                @foreach($recentNotifications->take(5) as $notification)
                    <div class="mb-2 p-2 bg-dark rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>{{ $notification->title }}</strong><br>
                                {{ $notification->message }}
                            </div>
                            <div class="text-end">
                                @if($notification->type === 'purchase')
                                    <span class="badge bg-gold text-black">
                                        ${{ number_format($notification->data['amount_paid'] ?? 0, 2) }}
                                    </span><br>
                                @else
                                    <span class="badge bg-light text-black">Free</span><br>
                                @endif
                                <small class="text-white-50">{{ $notification->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
                @if($recentNotifications->count() > 5)
                    <small class="text-white-50">... and {{ $recentNotifications->count() - 5 }} more notifications</small>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

      
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-dark text-white border-gold">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $user->events->count() }}</h4>
                                <p class="mb-0">Total Events</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar fa-2x text-gold"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-dark text-white border-gold">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $user->events->where('status', 'under_review')->count() }}</h4>
                                <p class="mb-0">Under Review</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x text-gold"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-dark text-white border-gold">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4>{{ $user->events->where('status', 'approved')->count() }}</h4>
                                <p class="mb-0">Approved</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-check fa-2x text-gold"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-dark text-white border-gold">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                @php
                                    $totalParticipants = $user->events->sum(function($event) {
                                        return $event->participations->count();
                                    });
                                @endphp
                                <h4>{{ $totalParticipants }}</h4>
                                <p class="mb-0">Total Participants</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x text-gold"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- EarningCard -->
        <div class="row mb-4">
            <div class="col-md-6 mx-auto">
                <div class="card bg-dark text-gold border-gold">
                    <div class="card-body text-center">
                        @php
                            $totalEarnings = $user->events->sum(function($event) {
                                return $event->participations->where('type', 'paid')->sum('amount_paid');
                            });
                            $totalSales = $user->events->sum(function($event) {
                                return $event->participations->where('type', 'paid')->count();
                            });
                        @endphp
                        <i class="fas fa-dollar-sign fa-3x mb-3"></i>
                        <h2 class="display-4">${{ number_format($totalEarnings, 2) }}</h2>
                        <h5>Total Earnings</h5>
                        <p class="mb-0 text-white-50">From {{ $totalSales }} ticket sales</p>
                    </div>
                </div>
            </div>
        </div>

      
        <div class="row mb-5">
            <div class="col-md-6">
                <div class="card border-gold shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-plus-circle text-gold mb-3" style="font-size: 3rem;"></i>
                        <h4 class="card-title">Create New Event</h4>
                        <p class="card-text text-white-50">Start organizing your next amazing event</p>
                        <a href="{{ route('events.create') }}" class="btn btn-gold btn-lg">
                            <i class="fas fa-plus me-2"></i>Create Event
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-gold shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <i class="fas fa-eye text-gold mb-3" style="font-size: 3rem;"></i>
                        <h4 class="card-title">View All Events</h4>
                        <p class="card-text text-white-50">See all approved events on the platform</p>
                        <a href="{{ route('events.index') }}" class="btn btn-outline-gold btn-lg">
                            <i class="fas fa-calendar me-2"></i>Browse Events
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earning -->
        @php
            $approvedEventsWithEarnings = $user->events->where('status', 'approved')->filter(function($event) {
                return $event->participations->where('type', 'paid')->sum('amount_paid') > 0;
            });
        @endphp

        @if($approvedEventsWithEarnings->count() > 0)
        <div class="card border-gold shadow-sm mb-4">
            <div class="card-header bg-black text-gold">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Top Earning Events</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($approvedEventsWithEarnings->sortByDesc(function($event) {
                        return $event->participations->where('type', 'paid')->sum('amount_paid');
                    })->take(3) as $event)
                        @php
                            $eventEarnings = $event->participations->where('type', 'paid')->sum('amount_paid');
                            $eventSales = $event->participations->where('type', 'paid')->count();
                        @endphp
                        <div class="col-md-4">
                            <div class="card border-gold">
                                <div class="card-body text-center">
                                    <h6 class="card-title">{{ Str::limit($event->title, 20) }}</h6>
                                    <h4 class="text-gold">${{ number_format($eventEarnings, 2) }}</h4>
                                    <small class="text-white-50">{{ $eventSales }} ticket{{ $eventSales != 1 ? 's' : '' }} sold</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        
        @php
            $recentPurchases = collect();
            foreach($user->events as $event) {
                foreach($event->participations->where('type', 'paid') as $participation) {
                    $recentPurchases->push([
                        'participation' => $participation,
                        'event' => $event,
                        'buyer' => $participation->user,
                        'amount' => $participation->amount_paid,
                        'date' => $participation->created_at
                    ]);
                }
            }
            $recentPurchases = $recentPurchases->sortByDesc('date')->take(10);
        @endphp

        @if($recentPurchases->count() > 0)
        <div class="card border-gold shadow-sm mb-4">
            <div class="card-header bg-black text-gold">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart me-2"></i>Recent Purchases
                    <span class="badge bg-light text-black ms-2">{{ $recentPurchases->count() }}</span>
                </h5>
                <small>Latest ticket purchases for your events</small>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Buyer</th>
                                <th>Event</th>
                                <th>Amount</th>
                                <th>Purchase Date</th>
                                <th>Confirmation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentPurchases as $purchase)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-gold rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-black"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $purchase['buyer']->name }}</h6>
                                                <small class="text-black">{{ $purchase['buyer']->email }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <h6 class="mb-1">{{ Str::limit($purchase['event']->title, 30) }}</h6>
                                            <small class="text-black">
                                                <i class="fas fa-calendar me-1"></i>
                                                {{ $purchase['event']->event_time ? $purchase['event']->event_time->format('M d, Y') : 'TBA' }}
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-gold text-black fs-6">
                                            ${{ number_format($purchase['amount'], 2) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            <small>{{ $purchase['date']->format('M d, Y') }}</small><br>
                                            <small class="text-black">{{ $purchase['date']->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <code class="bg-dark p-1 rounded text-white">
                                            TKT-{{ str_pad($purchase['participation']->id, 6, '0', STR_PAD_LEFT) }}
                                        </code>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 p-3 bg-dark rounded">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <h5 class="text-gold">${{ number_format($recentPurchases->sum('amount'), 2) }}</h5>
                            <small class="text-white-50">Recent Revenue</small>
                        </div>
                        <div class="col-md-4">
                            <h5 class="text-gold">{{ $recentPurchases->count() }}</h5>
                            <small class="text-white-50">Recent Sales</small>
                        </div>
                        <div class="col-md-4">
                            <h5 class="text-gold">{{ $recentPurchases->where('date', '>=', now()->subDays(7))->count() }}</h5>
                            <small class="text-white-50">This Week</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- My Events Section -->
        <div class="card border-gold shadow-sm">
            <div class="card-header bg-black text-gold">
                <h3 class="mb-0">
                    <i class="fas fa-list me-2"></i>My Events
                </h3>
            </div>
            <div class="card-body">
                @if($user->events && $user->events->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Event Details</th>
                                    <th>Time & Place</th>
                                    <th>Price</th>
                                    <th>Sales & Earnings</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->events as $event)
                                <tr>
                                    <td>
                                        <strong>{{ $event->title }}</strong>
                                        <br>
                                        <small class="text-white-50">{{ Str::limit($event->description, 50) }}</small>
                                    </td>
                                    <td>
                                        @if($event->event_time)
                                            <div class="mb-1">
                                                <i class="fas fa-clock text-gold me-1"></i>
                                                <small>{{ $event->event_time->format('M d, Y - h:i A') }}</small>
                                            </div>
                                        @endif
                                        @if($event->place)
                                            <div>
                                                <i class="fas fa-map-marker-alt text-gold me-1"></i>
                                                <small>{{ Str::limit($event->place, 30) }}</small>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($event->price == 0)
                                            <span class="badge bg-light text-black">Free</span>
                                        @else
                                            <span class="badge bg-gold text-black">${{ $event->price }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $paidParticipations = $event->participations->where('type', 'paid');
                                            $totalSales = $paidParticipations->count();
                                            $totalEarnings = $paidParticipations->sum('amount_paid');
                                            $freeParticipations = $event->participations->where('type', 'free')->count();
                                        @endphp

                                        @if($totalSales > 0)
                                            <div class="mb-1">
                                                <span class="badge bg-gold text-black">
                                                    <i class="fas fa-shopping-cart me-1"></i>{{ $totalSales }} sold
                                                </span>
                                            </div>
                                            <div class="text-gold fw-bold">
                                                <i class="fas fa-dollar-sign me-1"></i>${{ number_format($totalEarnings, 2) }}
                                            </div>
                                 @endif

                           @if($freeParticipations > 0)
                                            <div class="mb-1">
                                                <span class="badge bg-light text-black">
                                                    <i class="fas fa-users me-1"></i>{{ $freeParticipations }} free
                                                </span>
                                            </div>
                                        @endif

                                        @if($totalSales == 0 && $freeParticipations == 0)
                                            <small class="text-white-50">No participants yet</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($event->status == 'under_review')
                                            <span class="badge bg-warning text-black">
                                                <i class="fas fa-clock me-1"></i>Under Review
                                            </span>
                                        @elseif($event->status == 'approved')
                                            <span class="badge bg-success text-black">
                                                <i class="fas fa-check me-1"></i>Approved
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times me-1"></i>Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $event->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($event->status == 'approved')
                                                <a href="{{ route('events.show', $event->id) }}" class="btn btn-sm btn-outline-gold" title="View Event">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif

                                            @if($event->status !== 'under_review')
                                                <a href="{{ route('events.edit', $event->id) }}" class="btn btn-sm btn-outline-gold" title="Edit Event">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times text-white-50 mb-3" style="font-size: 4rem;"></i>
                        <h4 class="text-white-50">No Events Yet</h4>
                        <p class="text-white-50">You haven't created any events yet. Start by creating your first event!</p>
                        <a href="{{ route('events.create') }}" class="btn btn-gold">
                            <i class="fas fa-plus me-2"></i>Create Your First Event
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>