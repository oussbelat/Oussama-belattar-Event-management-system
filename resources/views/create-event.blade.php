@extends('layout.index')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center mt-5 mt-md-6">
        <div class="col-md-8">
            <div class="card bg-dark text-white shadow-sm mt-4">
                <div class="card-header bg-secondary text-white">
                    <i class="fas fa-calendar-plus me-2"></i>Create Event
                </div>
                <div class="card-body">


                    <!-- Flash Messages -->
                    @foreach (['success', 'error', 'message'] as $msg)
                        @if(session($msg))
                            <div class="alert alert-dark border border-light alert-dismissible fade show text-white">
                                <i class="fas fa-info-circle me-2"></i>
                                {{ session($msg) }}
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                    @endforeach

               
                    @if($errors->any())
                        <div class="alert alert-dark border border-light alert-dismissible fade show text-white">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Event Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label text-white">Event Title</label>
                            <input type="text" name="title" class="form-control bg-secondary text-white border-0" id="title" value="{{ old('title') }}" required>
                        </div>

                        <!-- Event Image -->
                        <div class="mb-3">
                            <label for="image" class="form-label text-white">Event Image</label>
                            <input type="file" name="image" class="form-control bg-secondary text-white border-0" id="image" required>
                        </div>

                        <!-- Event Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label text-white">Description</label>
                            <textarea name="description" id="description" class="form-control bg-secondary text-white border-0" rows="4" required>{{ old('description') }}</textarea>
                        </div>

                        <!-- Event Time -->
                        <div class="mb-3">
                            <label for="event_time" class="form-label text-white">
                                <i class="fas fa-clock me-2"></i>Event Date & Time
                            </label>
                            <input type="datetime-local" name="event_time" class="form-control bg-secondary text-white border-0" id="event_time" value="{{ old('event_time') }}" required>
                        </div>

                        <!-- Event Place -->
                        <div class="mb-3">
                            <label for="place" class="form-label text-white">
                                <i class="fas fa-map-marker-alt me-2"></i>Event Location
                            </label>
                            <input type="text" name="place" class="form-control bg-secondary text-white border-0" id="place" value="{{ old('place') }}" placeholder="e.g., Conference Hall, City Center, Online" required>
                        </div>

                        <!-- Event Price -->
                        <div class="mb-4">
                            <label for="price" class="form-label text-white">
                                <i class="fas fa-dollar-sign me-2"></i>Price
                            </label>
                            <input type="number" name="price" class="form-control bg-secondary text-white border-0" id="price" value="{{ old('price') }}" placeholder="Enter 0 if free" min="0" step="0.01">
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-light btn-lg w-100 mt-3 mb-3" id="submitBtn">
                            <i class="fas fa-paper-plane me-2"></i>Submit Event for Review
                        </button>
                    </form>

                    <div class="mt-3">
                        <p class="text-white-50">
                            <i class="fas fa-info-circle me-2"></i>
                            Your event will be submitted for admin review. You'll be notified once it's approved.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', function(e) {
        console.log('Form submitted!');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
        submitBtn.disabled = true;
    });
});
</script>
@endsection
