@extends('layout.index')

@section('content')
<div class="container mt-5">
    <a href="{{ route('events.index') }}" class="btn btn-secondary mb-3">← Back to Events</a>
    <div class="card shadow">
        @if($event->image)
            <img src="{{ asset('storage/'.$event->image) }}" 
                 class="card-img-top" 
                 alt="Event Image" 
                 style="max-height:400px; object-fit:cover;">
        @endif
        <div class="card-body">
            <h2 class="card-title">{{ $event->title }}</h2>
            <p class="card-text">{{ $event->description }}</p>
            <h4 class="fw-bold mt-3">
                @if($event->price == 0)
                    Free
                @else
                    ${{ $event->price }}
                @endif
            </h4>
            <div class="mt-4">
                @if($event->price == 0)
                    <a href="#" class="btn btn-primary btn-lg">Participate</a>
                @else
                    <a href="{{ url('/pay') }}" class="btn btn-success btn-lg">Buy Ticket</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
