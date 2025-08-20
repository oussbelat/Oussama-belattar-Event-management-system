<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up - EpicEvent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
  body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: #0d1117;
    padding: 1rem;
    color: #fff;
  }

  .card {
    width: 100%;
    max-width: 400px;
    padding: 2rem;
    border-radius: 1rem;
    background-color: #161b22;
    box-shadow: 0 8px 20px rgba(0,0,0,0.5);
  }

  .card h3 {
    color: #ffbf00; 
  }

  .form-control, .form-select {
    background-color: #0d1117;
    border: 1px solid #333;
    color: #fff;
  }

  .form-control:focus, .form-select:focus {
    background-color: #0d1117;
    color: #fff;
    border-color: #ffbf00;
    box-shadow: none;
  }

  .btn-primary {
    background-color: #ffbf00;
    border: none;
    color: #0d1117;
  }

  .btn-primary:hover {
    background-color:  #ffbf00; 
    color: #0d1117;
  }

  a {
    color: #ffbf00;
    text-decoration: none;
  }

  a:hover {
    color: #e6ac00;
  }

  @media (max-width: 576px) {
    .card {
      padding: 1.5rem;
    }
  }
</style>
</head>
<body>

<div class="card">
  <h3 class="mb-4 text-center">Sign Up</h3>

  @if ($errors->any())
      <div class="alert alert-danger">
          <ul class="mb-0">
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif

  @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <form method="POST" action="{{ route('signup.post') }}">
    @csrf
    <div class="mb-3">
      <input type="text" name="name" class="form-control form-control-lg" placeholder="Name" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
      <input type="email" name="email" class="form-control form-control-lg" placeholder="Email" value="{{ old('email') }}" required>
    </div>
    <div class="mb-3">
      <select name="role" class="form-select form-select-lg" required>
        <option value="">Select Role</option>
        <option value="utilisateur" {{ old('role')=='utilisateur' ? 'selected' : '' }}>Utilisateur</option>
        <option value="organisateur" {{ old('role')=='organisateur' ? 'selected' : '' }}>Organisateur</option>
      </select>
    </div>
    <div class="mb-3">
      <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
    </div>
    <button type="submit" class="btn btn-warning btn-lg w-100">Sign Up</button>
  </form>

  <p class="mt-3 text-center text-white">Already have an account? <a href="{{ route('signin') }}">Sign In</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
