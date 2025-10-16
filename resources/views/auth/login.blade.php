@extends('layouts.app')

@section('title', 'Login -  RA AL-HIDA')

@section('content')
<div class="login-container">
    <div class="login-wrapper">
        <!-- Left Side - Login Form -->
        <div class="login-form-section">
            <div class="login-card">
                <div class="login-header">
                    <div class="logo-section">
                        <div class="app-logo">
                            <i class="fas fa-school"></i>
                        </div>
                        <h4 class="app-name">RA AL-HIDA</h4>
                    </div>
                    <p class="login-subtitle">Don't have an account? <a href="{{ route('signup') }}" class="signup-link">Sign Up</a></p>
                </div>

                <div class="login-form-wrapper">
                    <h2 class="form-title">Get Started Now</h2>
                    <p class="form-subtitle">Please enter your information to access your account.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger custom-alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Social Login Buttons -->
                    <div class="social-login-section">
                        <a href="{{ route('landing.index') }}" class="social-btn google-btn">
                            <i class="fab fa-google"></i>
                            <span>Home</span>
                        </a>
                    </div>

                    <div class="divider">
                        <span>or</span>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="login-form">
                        @csrf

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text"
                                   class="form-control modern-input @error('username') is-invalid @enderror"
                                   id="username"
                                   name="username"
                                   value="{{ old('username') }}"
                                   placeholder="Enter your username"
                                   required
                                   autofocus>
                            @error('username')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="password-input-wrapper">
                                <input type="password"
                                       class="form-control modern-input @error('password') is-invalid @enderror"
                                       id="password"
                                       name="password"
                                       placeholder="Enter your password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-options">
                            <div class="remember-me">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">
                                    Remember me
                                </label>
                            </div>
                            <a href="#" class="forgot-password">Forgot password ?</a>
                        </div>

                        <button type="submit" class="btn-login">
                            Login
                        </button>
                    </form>

                    <div class="login-footer">
                        <small>&copy; 2025. All Rights Reserved.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Dashboard Preview -->
        <div class="dashboard-preview-section">
            <div class="preview-content">
                <div class="preview-header">
                    <h2>The easiest way to take care of your patient</h2>
                    <div class="preview-dots">
                        <span class="dot active"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                </div>

                <div class="dashboard-mockup">
                    <div class="mockup-window">
                        <div class="window-header">
                            <div class="window-controls">
                                <span class="control red"></span>
                                <span class="control yellow"></span>
                                <span class="control green"></span>
                            </div>
                            <div class="window-title">
                                <i class="fas fa-school"></i>
                                <span>RA AL-HIDA</span>
                                <span class="dashboard-label">Dashboard</span>
                            </div>
                        </div>

                        <div class="dashboard-content">
                            <div class="sidebar-mock">
                                <div class="nav-item active">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <span>Dashboard</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-user-graduate"></i>
                                    <span>Students</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>Teachers</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>Schedule</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-chart-bar"></i>
                                    <span>Reports</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-cog"></i>
                                    <span>Settings</span>
                                </div>
                            </div>

                            <div class="main-content-mock">
                                <div class="stats-section">
                                    <div class="stat-card">
                                        <div class="stat-number">6025</div>
                                        <div class="stat-label">Total Students</div>
                                        <div class="stat-chart">
                                            <div class="chart-line"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="overview-section">
                                    <h3>Overview</h3>
                                    <div class="revenue-card">
                                        <span class="revenue-amount">$138,500</span>
                                        <span class="revenue-period">This Month</span>
                                    </div>
                                </div>

                                <div class="schedule-section">
                                    <h4>Today Schedule</h4>
                                    <div class="schedule-items">
                                        <div class="schedule-item"></div>
                                        <div class="schedule-item"></div>
                                        <div class="schedule-item"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Login Container */
.login-container {
    min-height: 100vh;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    position: relative;
    overflow: hidden;
}

.login-wrapper {
    display: flex;
    width: 100%;
    max-width: 1200px;
    min-height: 600px;
    background: var(--card-bg);
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    position: relative;
}

/* Left Side - Login Form */
.login-form-section {
    flex: 1;
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: var(--card-bg);
    position: relative;
}

.login-card {
    max-width: 400px;
    width: 100%;
    margin: 0 auto;
}

.login-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 40px;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 12px;
}

.app-logo {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 18px;
}

.app-name {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-primary);
    margin: 0;
}

.login-subtitle {
    font-size: 14px;
    color: var(--text-secondary);
    margin: 0;
}

.signup-link {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}

.signup-link:hover {
    text-decoration: underline;
}

/* Form Styles */
.form-title {
    font-size: 28px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.form-subtitle {
    font-size: 16px;
    color: var(--text-secondary);
    margin-bottom: 32px;
}

/* Social Login */
.social-login-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 24px;
}

.social-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 12px 16px;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    background: var(--card-bg);
    color: var(--text-primary);
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.social-btn:hover {
    border-color: #667eea;
    background: rgba(102, 126, 234, 0.05);
}

.google-btn i {
    color: #4285f4;
}

.apple-btn i {
    color: #000;
}

[data-theme="dark"] .apple-btn i {
    color: #fff;
}

/* Divider */
.divider {
    display: flex;
    align-items: center;
    margin: 24px 0;
    color: var(--text-muted);
    font-size: 14px;
}

.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--border-color);
}

.divider span {
    padding: 0 16px;
}

/* Form Groups */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.modern-input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid var(--border-color);
    border-radius: 8px;
    font-size: 14px;
    background: var(--card-bg);
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.modern-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.modern-input::placeholder {
    color: var(--text-muted);
}

/* Password Input */
.password-input-wrapper {
    position: relative;
}

.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: var(--text-muted);
    cursor: pointer;
    padding: 4px;
}

.password-toggle:hover {
    color: var(--text-primary);
}

/* Form Options */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    font-size: 14px;
}

.remember-me {
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-check-input {
    width: 16px;
    height: 16px;
    border: 2px solid var(--border-color);
    border-radius: 4px;
}

.form-check-label {
    color: var(--text-secondary);
    margin: 0;
}

.forgot-password {
    color: #667eea;
    text-decoration: none;
    font-weight: 500;
}

.forgot-password:hover {
    text-decoration: underline;
}

/* Login Button */
.btn-login {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-bottom: 24px;
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.login-footer {
    text-align: center;
    color: var(--text-muted);
}

/* Right Side - Dashboard Preview */
.dashboard-preview-section {
    flex: 1;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.preview-content {
    width: 100%;
    max-width: 500px;
    text-align: center;
    color: white;
}

.preview-header h2 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 24px;
    line-height: 1.2;
    color: white;
}

.preview-dots {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-bottom: 40px;
}

.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.dot.active {
    background: white;
    width: 24px;
    border-radius: 4px;
}

/* Dashboard Mockup */
.dashboard-mockup {
    perspective: 1000px;
}

.mockup-window {
    background: var(--card-bg);
    border-radius: 12px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    transform: rotateY(-5deg) rotateX(5deg);
    transition: all 0.3s ease;
    overflow: hidden;
}

.mockup-window:hover {
    transform: rotateY(-2deg) rotateX(2deg);
}

.window-header {
    background: var(--bg-secondary);
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid var(--border-color);
}

.window-controls {
    display: flex;
    gap: 6px;
}

.control {
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.control.red { background: #ff5f57; }
.control.yellow { background: #ffbd2e; }
.control.green { background: #28ca42; }

.window-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
}

.dashboard-label {
    background: #667eea;
    color: white;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 12px;
}

.dashboard-content {
    display: flex;
    height: 300px;
}

.sidebar-mock {
    width: 200px;
    background: var(--bg-secondary);
    padding: 16px;
    border-right: 1px solid var(--border-color);
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 4px;
    transition: all 0.3s ease;
}

.nav-item.active {
    background: #667eea;
    color: white;
}

.nav-item i {
    width: 16px;
    font-size: 12px;
}

.main-content-mock {
    flex: 1;
    padding: 16px;
    background: var(--card-bg);
}

.stats-section {
    margin-bottom: 16px;
}

.stat-card {
    background: var(--bg-secondary);
    padding: 16px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.stat-label {
    font-size: 12px;
    color: var(--text-secondary);
    margin-bottom: 8px;
}

.chart-line {
    height: 40px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 4px;
    opacity: 0.1;
}

.overview-section {
    margin-bottom: 16px;
}

.overview-section h3 {
    font-size: 14px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.revenue-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--bg-secondary);
    padding: 12px;
    border-radius: 6px;
    border: 1px solid var(--border-color);
}

.revenue-amount {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-primary);
}

.revenue-period {
    font-size: 12px;
    color: var(--text-secondary);
}

.schedule-section h4 {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.schedule-items {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.schedule-item {
    height: 20px;
    background: var(--bg-secondary);
    border-radius: 4px;
    border: 1px solid var(--border-color);
}

/* Custom Alert */
.custom-alert {
    background: rgba(220, 53, 69, 0.1);
    border: 1px solid rgba(220, 53, 69, 0.2);
    color: #dc3545;
    border-radius: 8px;
    padding: 12px 16px;
    margin-bottom: 20px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .login-container {
        padding: 10px;
    }

    .login-wrapper {
        flex-direction: column;
        min-height: auto;
    }

    .dashboard-preview-section {
        order: -1;
        padding: 30px 20px;
        min-height: 300px;
    }

    .login-form-section {
        padding: 30px 20px;
    }

    .preview-header h2 {
        font-size: 24px;
    }

    .dashboard-mockup {
        display: none;
    }

    .form-title {
        font-size: 24px;
    }

    .social-login-section {
        flex-direction: column;
    }

    .form-options {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
    }
}

@media (max-width: 480px) {
    .login-header {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
    }

    .social-btn {
        font-size: 13px;
        padding: 10px 14px;
    }

    .modern-input {
        padding: 10px 14px;
    }

    .btn-login {
        padding: 12px;
    }
}
</style>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
    }
}

// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate form elements on load
    const formElements = document.querySelectorAll('.form-group, .social-btn, .btn-login');
    formElements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';

        setTimeout(() => {
            element.style.transition = 'all 0.6s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Add floating animation to dashboard mockup
    const mockup = document.querySelector('.mockup-window');
    if (mockup) {
        setInterval(() => {
            mockup.style.transform = 'rotateY(-5deg) rotateX(5deg) translateY(-5px)';
            setTimeout(() => {
                mockup.style.transform = 'rotateY(-5deg) rotateX(5deg) translateY(0px)';
            }, 2000);
        }, 4000);
    }
});
</script>
@endsection
