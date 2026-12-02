@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <div class="auth-head">
        <h1>Welcome back</h1>
        <p>Sign in to manage your portfolio.</p>
    </div>

    @if (session('status'))
        <div class="auth-alert is-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="auth-alert" role="alert">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate>
        @csrf

        <div class="auth-field">
            <label for="email">Email</label>
            <div class="auth-input @error('email') is-invalid @enderror">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M4 6h16v12H4z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                    <path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" />
                </svg>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com"
                    autocomplete="username" required autofocus>
            </div>
        </div>

        <div class="auth-field">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="auth-link-sm">Forgot password?</a>
                @endif
            </div>
            <div class="auth-input @error('password') is-invalid @enderror">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="5" y="10" width="14" height="10" rx="2" fill="none" stroke="currentColor"
                        stroke-width="1.6" />
                    <path d="M8 10V7a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="1.6" />
                </svg>
                <input type="password" id="password" name="password" placeholder="••••••••"
                    autocomplete="current-password" required>
                <button type="button" class="auth-eye" id="togglePassword" aria-label="Show password"
                    aria-pressed="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" fill="none" stroke="currentColor"
                            stroke-width="1.6" />
                        <circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.6" />
                    </svg>
                </button>
            </div>
        </div>

        <label class="auth-check">
            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
            <span>Keep me signed in</span>
        </label>

        <button type="submit" class="auth-submit" id="loginBtn">
            <span>Sign in</span>
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </form>
@endsection

@push('scripts')
    <script>
        (function() {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            btn.addEventListener('click', function() {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show);
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                btn.classList.toggle('is-on', show);
            });

            document.querySelector('.auth-form').addEventListener('submit', function() {
                var submit = document.getElementById('loginBtn');
                submit.disabled = true;
                submit.querySelector('span').textContent = 'Signing in...';
            });
        })();
    </script>
@endpush
