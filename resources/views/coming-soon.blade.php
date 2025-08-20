<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coming Soon</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                  url('https://source.unsplash.com/1600x900/?event,concert') center/cover no-repeat;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      color: #fff;
      text-align: center;
      font-family: 'Arial', sans-serif;
      overflow: hidden;
    }

    .coming-box {
      background: rgba(0, 0, 0, 0.65);
      padding: 50px 30px;
      border-radius: 25px;
      box-shadow: 0 0 30px rgba(0,0,0,0.7);
      max-width: 500px;
      animation: fadeIn 1.5s ease-in-out;
    }

    h1 {
      font-size: 3rem;
      margin-bottom: 20px;
    }

    p.lead {
      font-size: 1.2rem;
      margin-bottom: 30px;
      line-height: 1.5;
    }

    .btn-custom {
      border-radius: 50px;
      padding: 12px 30px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      background-color: #ffc107;
      color: #000;
      transform: scale(1.05);
    }

    .countdown {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 25px;
      font-size: 1.2rem;
    }

    .countdown div {
      background: rgba(255, 255, 255, 0.1);
      padding: 15px 20px;
      border-radius: 10px;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }

    @media (max-width: 576px) {
      .coming-box {
        padding: 30px 20px;
      }

      h1 {
        font-size: 2.2rem;
      }

      .countdown {
        flex-direction: column;
        gap: 10px;
      }
    }
  </style>
</head>
<body>
  <div class="coming-box">
    <h1 class="fw-bold">🚀 Coming Soon</h1>
    <p class="lead">We’re preparing an amazing event experience just for you. Stay tuned!</p>

    <div class="countdown" id="countdown">
      <div><span id="days">00</span> Days</div>
      <div><span id="hours">00</span> Hours</div>
      <div><span id="minutes">00</span> Minutes</div>
      <div><span id="seconds">00</span> Seconds</div>
    </div>

    <a href="{{ url('/') }}" class="btn btn-outline-light btn-custom">⬅ Back to Home</a>
  </div>

  <script>
    // count down 30 youm
    const countdownDate = new Date();
    countdownDate.setDate(countdownDate.getDate() + 30);

    const daysEl = document.getElementById('days');
    const hoursEl = document.getElementById('hours');
    const minutesEl = document.getElementById('minutes');
    const secondsEl = document.getElementById('seconds');

    function updateCountdown() {
      const now = new Date().getTime();
      const distance = countdownDate - now;

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      daysEl.innerText = days.toString().padStart(2,'0');
      hoursEl.innerText = hours.toString().padStart(2,'0');
      minutesEl.innerText = minutes.toString().padStart(2,'0');
      secondsEl.innerText = seconds.toString().padStart(2,'0');
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
  </script>
</body>
</html>
