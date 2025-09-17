<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name') }} | POS Login</title>
<meta name="author" content="WebRiaj">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

<style>
:root {
    --primary: #4e54c8;
    --secondary: #8f94fb;
    --accent: #ff6b35;
    --bg-light: #f3f4f6;
    --text-dark: #1f2937;
}

body {
    font-family: 'Poppins', sans-serif;
    background: var(--bg-light);
    margin: 0;
    padding: 0;
    overflow-x: hidden;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Wrapper with perspective for book effect */
.login-container {
    width: 90%;
    max-width: 1000px;
    height: 70vh;
    perspective: 1500px;
    position: relative;
}

/* Panels styles */
.login-info-panel,
.login-form-panel {
    width: 50%;
    height: 100%;
    border-radius: 15px;
    overflow: hidden;
    position: absolute;
    top: 0;
    transform-origin: center;
    backface-visibility: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

/* Left info panel */
.login-info-panel {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
    left: 50%;
    transform: rotateY(90deg);
}

/* Right login panel */
.login-form-panel {
    background: #fff;
    padding: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    left: 50%;
    transform: rotateY(-90deg);
}

/* Card inside login form */
.login-card {
    width: 100%;
    max-width: 380px;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.login-card-header {
    text-align: center;
    font-size: 1.8rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--text-dark);
}

/* Input styling */
.pos-input-group {
    position: relative;
    margin-bottom: 1.5rem;
}

.pos-input-group input {
    width: 100%;
    padding-left: 45px;
    height: 48px;
    border-radius: 10px;
    border: 1px solid #ddd;
    font-size: 0.95rem;
}
li{
    list-style: none;
    text-align: left;

}
.pos-input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--secondary);
}

.btn-pos {
    background: var(--primary);
    color: #fff;
    font-weight: 600;
    border-radius: 10px;
    padding: 0.65rem;
    transition: 0.3s;
}

.btn-pos:hover {
    background: var(--secondary);
}

/* Animation */
.login-info-panel.open {
    animation: openLeft 1.2s forwards ease-out;
}

.login-form-panel.open {
    animation: openRight 1.2s forwards ease-out;
}

@keyframes openLeft {
    0% { transform: rotateY(90deg); left:50%; }
    100% { transform: rotateY(0deg); left:0; }
}

@keyframes openRight {
    0% { transform: rotateY(-90deg); left:50%; }
    100% { transform: rotateY(0deg); left:50%; } /* Adjust left if needed */
}

/* Marquee */
.login-marquee {
    position: absolute;
    bottom: 15px;
    width: 100%;
    overflow: hidden;
    font-size: 0.85rem;
    color: rgba(255,255,255,0.7);
}

.login-marquee span {
    display: inline-block;
    padding-left: 100%;
    animation: marquee 20s linear infinite;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-100%); }
}

</style>
</head>
<body>

<div class="login-container">
    <!-- Left info panel -->
    <div class="login-info-panel">
        <div class="login-logo">{{ config('app.name') }}</div>
        <p>Design & Developed by WebRiaj</p>
        <ul class="login-features">
            <li><i class="fas fa-rocket"></i> Fast & Intuitive</li>
            <li><i class="fas fa-sync-alt"></i> Real-Time Inventory</li>
            <li><i class="fas fa-chart-line"></i> Reports & Analytics</li>
            <li><i class="fas fa-users"></i> Customer Management</li>
        </ul>

        <div class="login-marquee">
            <marquee>All rights reserved by WebRiaj. For Support Contact Md Riaj Khan, contact@webriaj.com</marquee>
        </div>
    </div>

    <!-- Right login form panel -->
    <div class="login-form-panel">
        <div class="login-card">
            <div class="login-card-header">Welcome back!</div>

            <!-- Session Status -->
            @if (session('status'))
            <div class="alert alert-success mb-4">{{ session('status') }}</div>
            @endif

            <!-- Validation Errors -->
            @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="pos-input-group">
                    <span class="pos-input-icon"><i class="fas fa-user"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email address" value="{{ old('email') }}" required autofocus>
                    @error('email')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="pos-input-group">
                    <span class="pos-input-icon"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                    @error('password')
                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <div class="icheck-primary">
                        <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Remember this device</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-pos btn-block">Sign In</button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const infoPanel = document.querySelector('.login-info-panel');
    const formPanel = document.querySelector('.login-form-panel');

    setTimeout(() => infoPanel.classList.add('open'), 300);
    setTimeout(() => formPanel.classList.add('open'), 300);
});
</script>

</body>
</html>
