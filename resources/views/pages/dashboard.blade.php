@extends('layouts.app')

@section('content')
    {{-- Main application pages from index.html --}}
    {{-- Login Page --}}
    <div id="loginPage" class="page hidden">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="University Logo">
                </div>

                <div class="auth-header">
                    <h1>Welcome to Delta University!</h1>
                    <p>Sign in to your account</p>
                </div>

                <form id="loginForm">
                    <div class="form-group">
                        <label for="email">University Email</label>
                        <input type="email" id="email" name="email" class="form-control"
                            placeholder="your.email@university.edu" autocomplete="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                            placeholder="Enter your password" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Sign In</button>
                </form>

                <div class="auth-footer">
                    Don't have an account? <a href="#" id="goToRegister">Register here</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Register Page --}}
    <div id="registerPage" class="page hidden">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="University Logo">
                </div>

                <div class="auth-header">
                    <h1>Create Account</h1>
                    <p>Register as a new instructor</p>
                </div>

                <form id="registerForm">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <input type="text" id="fullName" class="form-control" placeholder="Dr. John Smith" required>
                    </div>

                    <div class="form-group">
                        <label for="department">Department</label>
                        <input type="text" id="department" class="form-control" placeholder="Computer Science" required>
                    </div>

                    <div class="form-group">
                        <label for="emailReg">University Email</label>
                        <input type="email" id="emailReg" class="form-control"
                            placeholder="john.smith@university.edu" required>
                    </div>

                    <div class="form-group">
                        <label for="employeeId">Employee ID</label>
                        <input type="text" id="employeeId" class="form-control" placeholder="EMP-12345" required>
                    </div>

                    <div class="form-group">
                        <label for="passwordReg">Password</label>
                        <input type="password" id="passwordReg" class="form-control"
                            placeholder="Create a strong password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <input type="password" id="confirmPassword" class="form-control"
                            placeholder="Re-enter your password" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>

                <div class="auth-footer">
                    Already have an account? <a href="#" id="goToLogin">Sign in here</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Dashboard Shell --}}
    <div id="dashboardPage" class="page hidden">
        @include('pages.partials.dashboard-shell')
    </div>

    {{-- Hidden page templates container (kept as-is for JS) --}}
    <div id="pageTemplates" style="display: none;">
        {{-- Content remains loaded dynamically by JS from public/pages/*.html --}}
    </div>

    {{-- Popup Modal --}}
    <div id="popupModal" class="popup-modal">
        <div class="popup-content">
            <div class="popup-header">
                <h3 id="popupTitle">View Details</h3>
                <button class="popup-close" id="popupClose">&times;</button>
            </div>
            <div class="popup-body" id="popupBody">
                <!-- Content will be dynamically inserted here -->
            </div>
        </div>
    </div>
@endsection



