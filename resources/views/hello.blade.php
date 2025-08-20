@extends('layout.index')
@section('content')

<!-- Hero Section -->
<section id="home" class="text-white" 
         style="padding-top: 100px; min-height: 100vh; 
                background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/i.gif') }}') center/cover no-repeat;
                background-size: cover; position: relative;">

    <div class="container">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row align-items-center min-vh-100 g-4">

            <!-- Hero Text + Buttons -->
            <div class="col-12 col-lg-6 text-center text-lg-start" data-aos="fade-right" data-aos-duration="1000">
                <h1 class="display-4 display-lg-2 fw-bold mb-4 fade-text" id="hero-text">Discover Amazing Events</h1>
                <p class="lead mb-4 fs-5 fs-lg-4">Join thousands of people experiencing unforgettable moments.</p>
                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                    <a href="{{ route('events.index') }}" class="btn btn-light btn-lg px-4 py-3 shadow-sm hover-scale mb-2 mb-sm-0">
                        <i class="fas fa-search me-2"></i>Explore Events
                    </a>
                    <a href="{{ route('events.create') }}" class="btn btn-outline-light btn-lg px-4 py-3 shadow-sm hover-scale">
                        <i class="fas fa-plus me-2"></i>Create Event
                    </a>
                </div>
            </div>

            <!-- Stats Card -->
            <div class="col-12 col-lg-6 text-center" data-aos="fade-left" data-aos-duration="1000">
                <div class="bg-dark bg-opacity-75 rounded-4 p-4 p-lg-5 shadow-lg hero-stats d-flex flex-column justify-content-between align-items-center" style="min-height: 400px;">
                    <i class="fas fa-calendar-check text-warning mb-3" style="font-size: 4rem; font-size: clamp(3rem, 6vw, 6rem);"></i>
                    <h3 class="text-white mb-2 display-5">
                        <span class="counter" data-target="7000">0</span>+
                    </h3>
                    <p class="text-white mb-4 fs-6 fs-lg-5">Events Hosted This Year</p>

                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-4 gap-lg-5 mt-3 w-100">
                        <div class="text-center">
                            <h4 class="counter fs-5 fs-lg-4" data-target="1200">0</h4>
                            <p class="text-warning mb-0">Organizers</p>
                        </div>
                        <div class="text-center">
                            <h4 class="counter fs-5 fs-lg-4" data-target="3500">0</h4>
                            <p class="text-warning mb-0">Participants</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Hero text responsive */
#hero-text {
    line-height: 1.2;
}

/* Button hover effect */
.hover-scale:hover {
    transform: translateY(-3px) scale(1.03);
    transition: all 0.3s ease-in-out;
}


.hero-stats .counter {
    font-size: clamp(2rem, 5vw, 3rem);
}
</style>

<section class="py-5" style="background-color: #0d1117;">
    <div class="container text-center text-white">
        <div class="row g-4 justify-content-center">

           
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 250px; transition: transform 0.3s;">
                    <i class="fas fa-users text-warning mb-3" style="font-size: 3rem;"></i>
                    <h3 class="text-warning fw-bold stat-number" data-target="2000000">0</h3>
                    <p class="mb-0">Active Users</p>
                </div>
            </div>

            <!-- Events Created -->
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 250px; transition: transform 0.3s;">
                    <i class="fas fa-calendar-alt text-white mb-3" style="font-size: 3rem;"></i>
                    <h3 class="text-white fw-bold stat-number" data-target="70000">0</h3>
                    <p class="mb-0">Events Created</p>
                </div>
            </div>

            <!-- Countries -->
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 250px; transition: transform 0.3s;">
                    <i class="fas fa-globe text-white mb-3" style="font-size: 3rem;"></i>
                    <h3 class="text-white fw-bold stat-number" data-target="150">0</h3>
                    <p class="mb-0">Countries</p>
                </div>
            </div>

            <!-- User ta9yime -->
            <div class="col-6 col-md-3">
                <div class="stat-card p-4 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 250px; transition: transform 0.3s;">
                    <i class="fas fa-star text-warning mb-3" style="font-size: 3rem;"></i>
                    <h3 class="text-warning fw-bold stat-number" data-target="4.9">0</h3>
                    <p class="mb-0">User Rating</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.hover-scale:hover {
    transform: translateY(-10px) scale(1.05);
}
.stat-card p {
    color: #f0f0f0;
}
/* Custom colors */
.text-orange { color: #ff8c42 !important; }
.text-purple { color: #9b59b6 !important; }
.text-pink { color: #ff4d6d !important; }
</style>


<!-- About Section -->
<section id="about" class="py-5" style="background-color: #0d1117; color: #fff;">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Why Choose EpicEvent?</h2>
        <p class="text-white mb-5">Experience events like never before — simple, engaging, and unforgettable.</p>
        <div class="row g-4 justify-content-center">

            <!-- Smart Discovery -->
            <div class="col-md-4">
                <div class="about-card p-5 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 300px; transition: transform 0.3s;">
                    <i class="fas fa-search fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold mb-2">Smart Discovery</h5>
                    <p class="text-center">Find the perfect events with AI-powered personalized recommendations.</p>
                </div>
            </div>

            <!-- Community Driven -->
            <div class="col-md-4">
                <div class="about-card p-5 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 300px; transition: transform 0.3s;">
                    <i class="fas fa-users fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold mb-2">Community Driven</h5>
                    <p class="text-center">Connect, share, and network with passionate event-goers and organizers.</p>
                </div>
            </div>

            <!-- Easy Management -->
            <div class="col-md-4">
                <div class="about-card p-5 rounded-4 shadow-lg hover-scale d-flex flex-column justify-content-center align-items-center" style="min-height: 300px; transition: transform 0.3s;">
                    <i class="fas fa-cog fa-3x text-warning mb-3"></i>
                    <h5 class="fw-bold mb-2">Easy Management</h5>
                    <p class="text-center">Create, promote, and manage your events effortlessly with intuitive tools.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.hover-scale:hover {
    transform: translateY(-10px) scale(1.05);
}
.text-warning { color: #ffbf00 !important; } 
.text-orange { color: #ff8c42 !important; }
.text-purple { color: #9b59b6 !important; }
</style>


<!-- Price -->
<section id="pricing" class="py-5" style="background-color: #0d1117; color: #fff;">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-4">Choose Your Plan</h2>
        <p class="text-white mb-5" style="color: #aaa;">Flexible paid plans for every user</p>
        <div class="row g-4 justify-content-center">

            <!-- Utilisateur  -->
            <div class="col-lg-4 col-md-6">
                <div class="pricing-card d-flex flex-column justify-content-between p-5 rounded-4 shadow-lg" 
                     style="min-height: 500px; background-color:#161b22; transition: transform 0.3s;">
                    <div>
                        <h5 class="fw-bold mb-3">Utilisateur</h5>
                        <h3 class="fw-bold mb-3">$30 <span class="fs-6">Balance</span></h3>
                        <ul class="list-unstyled mb-4 text-start">
                            <li>✔ Charge balance and get $30 extra</li>
                            <li>✔ 3 Events Free</li>
                            <li>✔ Basic Analytics</li>
                        </ul>
                    </div>
                    <a href="{{ route('coming.soon') }}" class="btn btn-outline-light w-100 py-2 mt-3">Coming Soon</a>
                </div>
            </div>

            <!-- Organisateur -->
            <div class="col-lg-4 col-md-6">
                <div class="pricing-card d-flex flex-column justify-content-between p-5 rounded-4 shadow-lg border border-warning border-2" 
                     style="min-height: 500px; background-color:#1f242c; transform: scale(1.05);">
                    <div>
                        <h5 class="fw-bold text-warning mb-3">Organisateur Basic</h5>
                        <h3 class="fw-bold text-warning mb-3">$50 <span class="fs-6">/mo</span></h3>
                        <ul class="list-unstyled mb-4 text-start">
                            <li>✔ Create Events</li>
                            <li>✔ Fast Event Approval</li>
                            <li>✔ Basic Analytics & Support</li>
                        </ul>
                    </div>
                    <a href="{{ route('coming.soon') }}" class="btn btn-warning text-dark w-100 py-2 mt-3">Coming Soon</a>
                </div>
            </div>

            <!-- Organisateur Pro -->
            <div class="col-lg-4 col-md-6">
                <div class="pricing-card d-flex flex-column justify-content-between p-5 rounded-4 shadow-lg" 
                     style="min-height: 500px; background-color:#161b22; transition: transform 0.3s;">
                    <div>
                        <h5 class="fw-bold mb-3">Organisateur Pro</h5>
                        <h3 class="fw-bold mb-3">$100 <span class="fs-6">/mo</span></h3>
                        <ul class="list-unstyled mb-4 text-start">
                            <li>✔ Create Events</li>
                            <li>✔ Fast Event Approval</li>
                            <li>✔ Same-Day Withdrawals</li>
                            <li>✔ Advanced Analytics</li>
                            <li>✔ Dedicated Support</li>
                        </ul>
                    </div>
                    <a href="{{ route('coming.soon') }}" class="btn btn-outline-light w-100 py-2 mt-3">Coming Soon</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!--  hover  -->
<style>
.pricing-card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
}
</style>

<!-- Contact -->
<section id="contact" class="py-5" style="background-color: #0d1117; color: #fff;">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-3">Get in Touch</h2>
        <p class="mb-5 text-white">We’d love to hear from you! Send us a message and we’ll respond as soon as possible.</p>

        <form class="mx-auto contact-form p-5 rounded-4 shadow-lg" 
              style="max-width: 600px; background-color: #161b22; transition: all 0.3s;" 
              method="POST" action="{{ route('messages.store') }}">
            @csrf

            <div class="mb-3">
                <input type="text" name="name" class="form-control form-control-lg bg-dark text-white border-0 rounded-3" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control form-control-lg bg-dark text-white border-0 rounded-3" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
                <textarea name="message" class="form-control form-control-lg bg-dark text-white border-0 rounded-3" rows="5" placeholder="Your Message" required></textarea>
            </div>
            <button type="submit" class="btn btn-warning btn-lg w-100 mt-3 fw-bold hover-glow">Send Message</button>
        </form>
    </div>
</section>

<style>
.contact-form input:focus,
.contact-form textarea:focus {
    outline: none;
    box-shadow: 0 0 8px #ffbf00; 
}

.hover-glow:hover {
    box-shadow: 0 0 15px #ffbf00, 0 0 25px #ffbf00;
    transform: translateY(-3px);
    transition: all 0.3s ease-in-out;
}

.btn-warning {
    background-color: #ffbf00;
    border: none;
    color: #0d1117;
}
</style>



<style>
.hover-scale { transition: transform 0.3s, box-shadow 0.3s; }
.hover-scale:hover { transform: scale(1.05); box-shadow: 0 8px 20px rgba(0,0,0,0.4); }

.hero-stats, .stat-card, .about-card, .pricing-card { background-color: #161b22; border-radius: 1rem; }

.fade-text { opacity: 0; transition: opacity 0.8s ease-in-out; }
.fade-text.show { opacity: 1; }

.stat-number { font-size: 2rem; margin: 0.5rem 0; }

.contact-form input, .contact-form textarea { background-color: #0d1117; border: 1px solid #333; color: #fff; transition: all 0.3s; }
.contact-form input::placeholder, .contact-form textarea::placeholder { color: #aaa; }
.contact-form input:focus, .contact-form textarea:focus { border-color: #0d6efd; box-shadow: 0 0 10px rgba(13,110,253,0.3); outline: none; }
.contact-form button { transition: transform 0.3s, box-shadow 0.3s; }
.contact-form button:hover { transform: scale(1.03); box-shadow: 0 8px 20px rgba(0,0,0,0.4); }
</style>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
AOS.init({ once: true });

const heroTexts = ["Discover Amazing Events","Connect with Incredible People","Experience Unforgettable Moments","Your Next Adventure Awaits"];
let currentIndex = 0;
const heroElement = document.getElementById("hero-text");
setInterval(() => {
    heroElement.classList.remove("show");
    setTimeout(() => {
        currentIndex = (currentIndex + 1) % heroTexts.length;
        heroElement.textContent = heroTexts[currentIndex];
        heroElement.classList.add("show");
    }, 500);
}, 5000);
heroElement.classList.add("show");

function animateCounters(selector) {
    const counters = document.querySelectorAll(selector);
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            let count = +counter.innerText.replace(/,/g,'');
            const speed = 200;
            const increment = target / speed;
            if(count < target) {
                counter.innerText = Math.ceil(count + increment).toLocaleString();
                setTimeout(updateCount, 20);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };
        updateCount();
    });
}
animateCounters('.counter');
animateCounters('.stat-number');
</script>

@endsection
