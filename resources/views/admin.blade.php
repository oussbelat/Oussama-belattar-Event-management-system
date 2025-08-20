@extends('layout.index')

@section('content')
<style>
/* --- Full Width Container --- */
.container-fluid {
    background-color: #0a0a0a;
    color: #f8f8f8;
    padding: 2rem;
    width: 100%;
}

/* --- Cards --- */
.card {
    background-color: #1c1c1c;
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.6);
}
.card-header {
    background-color: #111;
    color: #ffd700;
    font-weight: 600;
}


.bg-primary { background-color: #1c1c1c !important; color: #ffd700 !important; }
.bg-warning { background-color: #444 !important; color: #ffd700 !important; }
.bg-success { background-color: #2a0a0a !important; color: #d4af37 !important; }
.bg-info { background-color: #333 !important; color: #ffd700 !important; }

/* --- Buttons --- */
.btn-primary { background-color: #ffd700; color: #0a0a0a; border: none; }
.btn-success { background-color: #d4af37; color: #0a0a0a; border: none; }
.btn-outline-danger { border-color: #ff4d4f; color: #ff4d4f; }
.btn-outline-danger:hover { background-color: #ff4d4f; color: #fff; }

/* --- Responsive --- */
@media (max-width: 767px) {
    .d-flex.flex-md-row { flex-direction: column !important; }
    .align-self-start { align-self: stretch !important; text-align: center; }
    .btn { width: 100%; margin-top: 10px; }
}
</style>

<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
            <h1 class="display-4 text-gold mb-3 mb-md-0">
                <i class="fas fa-tachometer-alt me-3"></i>Admin Dashboard
            </h1>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </button>
            </form>
        </div>
        <p class="lead text-white">Welcome to the admin panel. Manage events and monitor users seamlessly.</p>
    </div>

   
    <div class="row g-3 mb-5">
        <div class="col-6 col-md-3">
            <div class="card text-center h-100 w-100">
                <div class="card-body">
                    <i class="fas fa-calendar fa-2x mb-2 text-white "></i>
                    <h4 class="text-white">{{ \App\Models\Event::count() }}</h4>
                    <p class="text-white">Total Events</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center h-100 w-100">
                <div class="card-body ">
                    <i class="fas fa-clock fa-2x mb-2  text-white"></i>
                    <h4 class="text-white">{{ \App\Models\Event::where('status', 'under_review')->count() }}</h4>
                    <p class="text-white">Pending Review</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center h-100 w-100">
                <div class="card-body">
                    <i class="fas fa-check fa-2x mb-2 text-white"></i>
                    <h4 class="text-white">{{ \App\Models\Event::where('status', 'approved')->count() }}</h4>
                    <p class="text-white ">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center h-100 w-100">
                <div class="card-body text-white">
                    <i class="fas fa-users fa-2x mb-2 "></i>
                    <h4 class="text-white">{{ \App\Models\User::count() }}</h4>
                    <p class="text-white">Total Users</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Act-->
    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="card h-100 w-100">
                <div class="card-header">
                    <i class="fas fa-calendar-check me-2"></i>Event Management
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <p class="text-white">Review and approve events submitted by organisateurs.</p>
                    <a href="{{ route('admin.events') }}" class="btn btn-warning mt-3 align-self-start">
                        <i class="fas fa-calendar-check me-2"></i>Manage Events
                    </a>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card h-100 w-100">
                <div class="card-header">
                    <i class="fas fa-globe me-2"></i>Website
                </div>
                <div class="card-body d-flex flex-column justify-content-between">
                    <p class="text-white">View the public website and see how users experience the platform.</p>
                    <a href="{{ route('hello') }}" class="btn btn-warning mt-3 align-self-start">
                        <i class="fas fa-external-link-alt me-2 "></i>View Website
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
