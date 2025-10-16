@extends('layouts.app')

@section('title', 'Sign Up - SMS RA AL-HIDA')

@section('content')
<div class="login-container">
    <div class="login-wrapper">
        <!-- Left Side - Signup Form -->
        <div class="login-form-section">
            <div class="login-card">
                <div class="login-header">
                    <div class="logo-section">
                        <div class="app-logo">
                            <i class="fas fa-school"></i>
                        </div>
                        <h4 class="app-name">RA AL-HIDA</h4>
                    </div>
                    <p class="login-subtitle">Already have an account? <a href="{{ route('login') }}" class="signup-link">Sign In</a></p>
                </div>

                <div class="login-form-wrapper">
                    <h2 class="form-title">Create Account</h2>
                    <p class="form-subtitle">Please fill in your information to create your account.</p>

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
                    <a href="{{ route('login') }}" class="social-btn google-btn">
                            <i class="fab fa-google"></i>
                            <span>Home</span>
                        </a>
                    </div>

                    <div class="divider">
                        <span>or</span>
                    </div>

                    <!-- Signup Form -->
                    <form method="POST" action="{{ route('register') }}" class="login-form" enctype="multipart/form-data">
                        @csrf

                        <div class="form-group">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="modern-input @error('name') is-invalid @enderror"
                                   placeholder="Enter your full name"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="username" class="form-label">Username</label>
                            <input type="text"
                                   id="username"
                                   name="username"
                                   class="modern-input @error('username') is-invalid @enderror"
                                   placeholder="Enter your username"
                                   value="{{ old('username') }}"
                                   required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   class="modern-input @error('email') is-invalid @enderror"
                                   placeholder="Enter your email"
                                   value="{{ old('email') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="password-input-wrapper">
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="modern-input password-input @error('password') is-invalid @enderror"
                                       placeholder="Enter your password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                    <i class="fas fa-eye" id="password-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <div class="password-input-wrapper">
                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       class="modern-input password-input"
                                       placeholder="Confirm your password"
                                       required>
                                <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                    <i class="fas fa-eye" id="password_confirmation-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="avatar" class="form-label">Avatar</label>
                            <div class="avatar-upload-wrapper">
                                <div class="avatar-preview" id="avatarPreview">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="avatar-upload-content">
                                    <input type="file"
                                           id="avatar"
                                           name="avatar"
                                           class="avatar-input @error('avatar') is-invalid @enderror"
                                           accept="image/*"
                                           onchange="previewAvatar(this)">
                                    <label for="avatar" class="avatar-upload-btn">
                                        <i class="fas fa-camera"></i>
                                        <span>Choose Avatar</span>
                                    </label>
                                    <p class="avatar-help-text">JPG, PNG or GIF (max 2MB)</p>
                                </div>
                            </div>
                            @error('avatar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="role" class="form-label">Role</label>
                            <select id="role"
                                    name="role"
                                    class="modern-input @error('role') is-invalid @enderror"
                                    required>
                                <option value="">Select your role</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="siswa" {{ old('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <div class="checkbox-wrapper">
                                <input type="checkbox" id="terms" name="terms" class="custom-checkbox" required>
                                <label for="terms" class="checkbox-label">
                                    I agree to the <a href="#" class="signup-link">Terms of Service</a> and <a href="#" class="signup-link">Privacy Policy</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="login-btn">
                            <span>Create Account</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Side - Info Panel -->
        <div class="login-info-section">
            <div class="info-content">
                <div class="info-header">
                    <div class="theme-toggle" onclick="toggleTheme()">
                        <i class="fas fa-sun" id="theme-icon"></i>
                    </div>
                </div>

                <div class="info-main">
                    <h3 class="info-title">Join RA AL-HIDA Community</h3>
                    <p class="info-subtitle">Create your account to access our comprehensive school management system</p>

                    <div class="features-list">
                        <div class="feature-item">
                            <i class="fas fa-users"></i>
                            <span>Student & Teacher Management</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Schedule & Activities</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-line"></i>
                            <span>Progress Tracking</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-bell"></i>
                            <span>Real-time Notifications</span>
                        </div>
                    </div>
                </div>

                <div class="dashboard-preview">
                    <div class="preview-window">
                        <div class="window-header">
                            <div class="window-controls">
                                <span class="control red"></span>
                                <span class="control yellow"></span>
                                <span class="control green"></span>
                            </div>
                            <div class="window-title">
                                <i class="fas fa-school"></i>
                                <span>RA AL-HIDA</span>
                                <span class="badge">Dashboard</span>
                            </div>
                        </div>
                        <div class="window-content">
                            <div class="sidebar-preview">
                                <div class="nav-item active">
                                    <i class="fas fa-tachometer-alt"></i>
                                    <span>Dashboard</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-users"></i>
                                    <span>Students</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>Teachers</span>
                                </div>
                                <div class="nav-item">
                                    <i class="fas fa-calendar"></i>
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
                            <div class="main-preview">
                                <div class="stats-row">
                                    <div class="stat-card">
                                        <div class="stat-number">6025</div>
                                        <div class="stat-label">Total Students</div>
                                    </div>
                                </div>
                                <div class="chart-preview">
                                    <div class="chart-header">Overview</div>
                                    <div class="chart-amount">$138,500</div>
                                    <div class="chart-period">This Month</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="info-footer">
                    <p>&copy; 2024. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Reuse existing login styles */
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

/* Left Side - Signup Form */
.login-form-section {
    flex: 1;
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    background: var(--card-bg);
    position: relative;
    max-height: 100vh;
    overflow-y: auto;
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
    margin-bottom: 30px;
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
    margin-bottom: 24px;
}

/* Social Login */
.social-login-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 20px;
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
    margin: 20px 0;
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
    margin-bottom: 16px;
}

.form-label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: var(--text-primary);
    margin-bottom: 6px;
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

.modern-input.is-invalid {
    border-color: #dc3545;
}

.invalid-feedback {
    display: block;
    font-size: 12px;
    color: #dc3545;
    margin-top: 4px;
}

/* Password Input */
.password-input-wrapper {
    position: relative;
}

.password-input {
    padding-right: 45px;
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
    border-radius: 4px;
    transition: color 0.3s ease;
}

.password-toggle:hover {
    color: var(--text-primary);
}

/* Avatar Upload Styles */
.avatar-upload-wrapper {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    border: 2px dashed #e1e5e9;
    border-radius: 12px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.avatar-upload-wrapper:hover {
    border-color: #667eea;
    background: #f0f2ff;
}

.avatar-preview {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    color: #6c757d;
    overflow: hidden;
    flex-shrink: 0;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.avatar-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-upload-content {
    flex: 1;
}

.avatar-input {
    display: none;
}

.avatar-upload-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #667eea;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s ease;
    border: none;
}

.avatar-upload-btn:hover {
    background: #5a6fd8;
    transform: translateY(-1px);
}

.avatar-help-text {
    margin: 8px 0 0 0;
    font-size: 12px;
    color: #6c757d;
}

/* Checkbox */
.checkbox-wrapper {
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

.custom-checkbox {
    margin-top: 2px;
}

.checkbox-label {
    font-size: 14px;
    color: var(--text-secondary);
    line-height: 1.4;
}

/* Login Button */
.login-btn {
    width: 100%;
    padding: 14px 24px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 8px;
}

.login-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
}

/* Right Side - Info Panel */
.login-info-section {
    flex: 1;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 40px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.info-content {
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.info-header {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 20px;
}

.theme-toggle {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.theme-toggle:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.1);
}

.info-main {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.info-title {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 16px;
    line-height: 1.2;
}

.info-subtitle {
    font-size: 18px;
    opacity: 0.9;
    margin-bottom: 40px;
    line-height: 1.5;
}

.features-list {
    margin-bottom: 40px;
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
    font-size: 16px;
    opacity: 0.9;
}

.feature-item i {
    width: 20px;
    text-align: center;
}

/* Dashboard Preview */
.dashboard-preview {
    margin: 40px 0;
}

.preview-window {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    overflow: hidden;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.window-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    background: rgba(255, 255, 255, 0.1);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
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
    font-weight: 500;
}

.badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
}

.window-content {
    display: flex;
    height: 200px;
}

.sidebar-preview {
    width: 120px;
    background: rgba(255, 255, 255, 0.05);
    padding: 16px 8px;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 8px;
    border-radius: 6px;
    font-size: 12px;
    margin-bottom: 4px;
    opacity: 0.7;
    transition: all 0.3s ease;
}

.nav-item.active {
    background: rgba(255, 255, 255, 0.2);
    opacity: 1;
}

.nav-item i {
    width: 12px;
    font-size: 10px;
}

.main-preview {
    flex: 1;
    padding: 16px;
}

.stats-row {
    margin-bottom: 16px;
}

.stat-card {
    background: rgba(255, 255, 255, 0.1);
    padding: 12px;
    border-radius: 8px;
    text-align: center;
}

.stat-number {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 10px;
    opacity: 0.8;
}

.chart-preview {
    background: rgba(255, 255, 255, 0.1);
    padding: 12px;
    border-radius: 8px;
    text-align: center;
}

.chart-header {
    font-size: 12px;
    opacity: 0.8;
    margin-bottom: 8px;
}

.chart-amount {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 4px;
}

.chart-period {
    font-size: 10px;
    opacity: 0.7;
}

.info-footer {
    text-align: center;
    opacity: 0.7;
    font-size: 14px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .login-wrapper {
        flex-direction: column;
        min-height: auto;
    }

    .login-info-section {
        order: -1;
        padding: 30px 20px;
    }

    .login-form-section {
        padding: 30px 20px;
    }

    .info-title {
        font-size: 24px;
    }

    .info-subtitle {
        font-size: 16px;
    }

    .dashboard-preview {
        display: none;
    }
}

/* Dark Mode Support */
[data-theme="dark"] .login-container {
    background: #1a1a1a;
}

[data-theme="dark"] .login-wrapper {
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}
</style>

<script>
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const eye = document.getElementById(inputId + '-eye');

    if (input.type === 'password') {
        input.type = 'text';
        eye.classList.remove('fa-eye');
        eye.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        eye.classList.remove('fa-eye-slash');
        eye.classList.add('fa-eye');
    }
}

function previewAvatar(input) {
    const preview = document.getElementById('avatarPreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Avatar Preview">`;
        }

        reader.readAsDataURL(input.files[0]);
    } else {
        preview.innerHTML = '<i class="fas fa-user"></i>';
    }
}

function toggleTheme() {
    const html = document.documentElement;
    const themeIcon = document.getElementById('theme-icon');

    if (html.getAttribute('data-theme') === 'dark') {
        html.removeAttribute('data-theme');
        themeIcon.classList.remove('fa-moon');
        themeIcon.classList.add('fa-sun');
        localStorage.setItem('theme', 'light');
    } else {
        html.setAttribute('data-theme', 'dark');
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
        localStorage.setItem('theme', 'dark');
    }
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme');
    const themeIcon = document.getElementById('theme-icon');

    if (savedTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        themeIcon.classList.remove('fa-sun');
        themeIcon.classList.add('fa-moon');
    }
});
</script>
</div>
@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

@endsection
