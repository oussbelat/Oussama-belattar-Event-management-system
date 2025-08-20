@extends('layout.index')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Available Events</h2>

  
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

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($events as $event)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow">
                    <a href="{{ route('events.show', $event->id) }}">
                        @if($event->image)
                            <img src="{{ asset('storage/'.$event->image) }}" class="card-img-top" alt="Event Image">
                        @endif
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="{{ route('events.show', $event->id) }}" class="text-dark text-decoration-none">
                                {{ $event->title }}
                            </a>
                        </h5>
                        <p class="card-text">{{ Str::limit($event->description, 100) }}</p>

                      
                        <div class="mb-3">
                            @if($event->event_time)
                                <div class="mb-1">
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <small class="text-muted">
                                        {{ $event->event_time->format('M d, Y - h:i A') }}
                                    </small>
                                </div>
                            @endif

                            @if($event->place)
                                <div class="mb-1">
                                    <i class="fas fa-map-marker-alt text-danger me-2"></i>
                                    <small class="text-muted">{{ $event->place }}</small>
                                </div>
                            @endif
                        </div>

                        <p class="fw-bold">
                            @if($event->price == 0)
                                Free
                            @else
                                ${{ $event->price }}
                            @endif
                        </p>
                        <div class="mt-auto">
                            @if(session('user_id'))
                                @if($event->hasParticipant(session('user_id')))
                                    <button class="btn btn-success w-100" disabled>
                                        <i class="fas fa-check me-2"></i>Already Registered
                                    </button>
                                @else
                                    @if($event->price == 0)
                                        <form action="{{ route('participation.free', $event->id) }}" method="POST" class="d-inline w-100">
                                            @csrf
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fas fa-user-plus me-2"></i>Participate (Free)
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('payment.page', ['event_id' => $event->id]) }}" class="btn btn-warning w-100">
                                            <i class="fas fa-shopping-cart me-2"></i>Buy Ticket (${{ $event->price }})
                                        </a>
                                    @endif
                                @endif
                            @else
                                @if($event->price == 0)
                                    <a href="{{ route('signin') }}" class="btn btn-outline-primary w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Participate
                                    </a>
                                @else
                                    <a href="{{ route('signin') }}" class="btn btn-outline-warning w-100">
                                        <i class="fas fa-sign-in-alt me-2"></i>Login to Buy (${{ $event->price }})
                                    </a>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">No Events Available</h4>
                    <p class="text-muted">No approved events are currently available. Check back later!</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($events->hasPages())
        <div class="mt-5">
            {{ $events->links('custom-pagination') }}
        </div>
    @endif
</div>
@endsection
