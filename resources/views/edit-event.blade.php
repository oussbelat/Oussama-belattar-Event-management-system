@extends('layout.index')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Event: {{ $event->title }}
                    </h4>
                </div>
                <div class="card-body">
            
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Update ntf -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> After updating, your event will be submitted for admin review again.
                    </div>

                    <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Event title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Event Title</label>
                            <input type="text" name="title" class="form-control" id="title" value="{{ old('title', $event->title) }}" required>
                        </div>

                        <!-- Event Image -->
                        <div class="mb-3">
                            <label for="image" class="form-label">Event Image</label>
                            @if($event->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/'.$event->image) }}" alt="Current Image" class="img-thumbnail" style="max-height: 150px;">
                                    <small class="text-muted d-block">Current image</small>
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control" id="image">
                            <div class="form-text">Leave empty to keep current image</div>
                        </div>

                        <!-- Event Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $event->description) }}</textarea>
                        </div>

                        <!-- Event Time -->
                        <div class="mb-3">
                            <label for="event_time" class="form-label">
                                <i class="fas fa-clock me-2"></i>Event Date & Time
                            </label>
                            <input type="datetime-local" name="event_time" class="form-control" id="event_time" 
                                   value="{{ old('event_time', $event->event_time ? $event->event_time->format('Y-m-d\TH:i') : '') }}" required>
                            <div class="form-text">Select the date and time when your event will take place</div>
                        </div>

                        <!-- Event Place -->
                        <div class="mb-3">
                            <label for="place" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Event Location
                            </label>
                            <input type="text" name="place" class="form-control" id="place" value="{{ old('place', $event->place) }}" 
                                   placeholder="e.g., Conference Hall, City Center, Online" required>
                            <div class="form-text">Enter the venue or location where the event will be held</div>
                        </div>

                        <!-- Event Price -->
                              <div class="mb-3">
                            <label for="price" class="form-label">
                                <i class="fas fa-dollar-sign me-2"></i>Price
                            </label>
                            <input type="number" name="price" class="form-control" id="price" value="{{ old('price', $event->price) }}" 
                                   placeholder="Enter 0 if free" min="0" step="0.01">
                            <div class="form-text">Set to 0 for free events</div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('organisateur.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-save me-2"></i>Update Event
                            </button>
                        </div>
                    </form>

                    <div class="mt-4">
                        <p class="text-muted">
                            <i class="fas fa-info-circle me-2"></i>
                            Your updated event will be reviewed by admin before going live.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
