<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold d-flex align-items-center text-warning" href="{{ route('hello') }}">
      <i class="fas fa-calendar-star me-2"></i>EpicEvent
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link text-white" href="{{ route('hello') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="{{ route('events.index') }}">Events</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="#contact">Contact</a></li>

        @if(session('user_id') && session('name'))
          <li class="nav-item mt-2 mt-lg-0">
            @php
              $dashboardRoute = match(session('role')) {
                  'admin' => route('admin.dashboard'),
                  'organisateur' => route('organisateur.dashboard'),
                  'utilisateur' => route('user.dashboard'),
                  default => '#'
              };
            @endphp
            <a class="nav-link btn btn-outline-warning ms-lg-2 px-3 my-1 my-lg-0 d-flex align-items-center justify-content-center" 
               href="{{ $dashboardRoute }}" style="border-radius: 25px; color:#ffbf00;">
              <i class="fas fa-user me-2"></i>{{ session('name') }}
            </a>
          </li>
          <li class="nav-item mt-2 mt-lg-0">
            <a href="{{ route('logout.get') }}" class="btn btn-outline-danger ms-lg-2 px-3 my-1 my-lg-0 d-flex align-items-center justify-content-center" 
               style="border-radius: 25px;">
              <i class="fas fa-sign-out-alt me-2"></i>Logout
            </a>
          </li>
        @else
        <li class="nav-item mt-2 mt-lg-0">
  <a class="nav-link btn btn-outline-warning  ms-lg-2 px-3 my-1 my-lg-0" 
     href="{{ route('signin') }}" 
     style="border-radius: 25px;">
    Sign In
  </a>
</li>

          <li class="nav-item mt-2 mt-lg-0">
            <a class="nav-link btn btn-warning ms-lg-2 px-3 my-1 my-lg-0 text-dark" href="{{ route('signup') }}" style="border-radius: 25px;">Sign Up</a>
          </li>
        @endif
      </ul>
    </div>
  </div>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const navbarCollapse = document.getElementById('navbarNav');
  const bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });


  navbarCollapse.querySelectorAll('a.nav-link').forEach(function (link) {
    link.addEventListener('click', function () {
      if (navbarCollapse.classList.contains('show')) {
        bsCollapse.hide();
      }
    });
  });

 
  document.addEventListener('click', function(event) {
    const isClickInside = navbarCollapse.contains(event.target) || event.target.closest('.navbar-toggler');
    if (!isClickInside && navbarCollapse.classList.contains('show')) {
      bsCollapse.hide();
    }
  });
});
</script>
<style>

.btn-outline-warning {
  color: #ffbf00 !important;
  border-color: #ffc107;
}

.btn-outline-warning:hover {
  background-color: #ffc107;
  color: #fff !important; 
}
</style>
