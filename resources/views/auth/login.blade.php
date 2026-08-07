<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address or NIS -->
        <div>
            <x-input-label for="email" :value="__('Email / NIS')" />
            <x-text-input id="email" class="block mt-1 w-full" type="text" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

<<<<<<< Updated upstream
            <x-text-input id="password" class="block mt-1 w-full"
=======
    /* ===== LEFT PANEL (FORM) ===== */
    .login-form-panel {
        flex: 1;
        padding: 3rem 3rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 0.4rem;
    }

    .login-brand-icon {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-brand-icon svg {
        width: 22px;
        height: 22px;
        fill: white;
    }

    .login-brand-name {
        font-size: 1.6rem;
        font-weight: 700;
        color: #0d3b5e;
        letter-spacing: -0.5px;
    }

    .login-brand-sub {
        font-size: 0.78rem;
        color: #64748b;
        line-height: 1.4;
        margin-bottom: 1.75rem;
        max-width: 260px;
    }

    .login-welcome-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.3rem;
    }

    .login-welcome-sub {
        font-size: 0.85rem;
        color: #64748b;
        margin-bottom: 1.75rem;
    }

    /* Form fields */
    .form-group {
        margin-bottom: 1.1rem;
    }

    .form-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        color: #475569;
        margin-bottom: 0.45rem;
        text-transform: uppercase;
    }

    .form-label a {
        text-transform: none;
        font-weight: 500;
        font-size: 0.8rem;
        color: #1a6b8a;
        text-decoration: none;
        letter-spacing: 0;
    }

    .form-label a:hover {
        color: #0d3b5e;
        text-decoration: underline;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        pointer-events: none;
    }

    .input-icon svg {
        width: 18px;
        height: 18px;
        stroke: #94a3b8;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.75rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        font-family: 'Inter', sans-serif;
        color: #1e293b;
        background: #f8fafc;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        box-sizing: border-box;
    }

    .form-input::placeholder {
        color: #b0bec5;
    }

    .form-input:focus {
        border-color: #1a6b8a;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(26, 107, 138, 0.12);
    }

    .password-toggle {
        position: absolute;
        right: 14px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        color: #94a3b8;
        display: flex;
        align-items: center;
    }

    .password-toggle svg {
        width: 18px;
        height: 18px;
        stroke: #94a3b8;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
        transition: stroke 0.2s;
    }

    .password-toggle:hover svg {
        stroke: #1a6b8a;
    }

    /* Remember me */
    .remember-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
    }

    .remember-checkbox {
        width: 16px;
        height: 16px;
        border: 1.5px solid #cbd5e1;
        border-radius: 4px;
        cursor: pointer;
        accent-color: #1a6b8a;
    }

    .remember-label {
        font-size: 0.85rem;
        color: #64748b;
        cursor: pointer;
    }

    /* Submit button */
    .btn-login {
        width: 100%;
        padding: 0.85rem 1rem;
        background: linear-gradient(135deg, #0d3b5e 0%, #1a6b8a 100%);
        color: white;
        font-size: 0.95rem;
        font-weight: 600;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        letter-spacing: 0.01em;
        transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 14px rgba(13, 59, 94, 0.3);
    }

    .btn-login:hover {
        opacity: 0.93;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(13, 59, 94, 0.38);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .btn-login svg {
        width: 16px;
        height: 16px;
        stroke: white;
        fill: none;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Help links */
    .login-help {
        text-align: center;
        margin-top: 1.5rem;
    }

    .login-help p {
        font-size: 0.82rem;
        color: #94a3b8;
        margin-bottom: 0.6rem;
    }

    .help-links {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
    }

    .help-link {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.82rem;
        color: #64748b;
        text-decoration: none;
        transition: color 0.2s;
    }

    .help-link:hover {
        color: #1a6b8a;
    }

    .help-link svg {
        width: 14px;
        height: 14px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    /* Error messages */
    .error-msg {
        font-size: 0.78rem;
        color: #ef4444;
        margin-top: 0.3rem;
    }

    .session-status {
        background: #ecfdf5;
        border: 1px solid #6ee7b7;
        color: #065f46;
        border-radius: 8px;
        padding: 0.6rem 1rem;
        font-size: 0.82rem;
        margin-bottom: 1rem;
    }

    /* ===== RIGHT PANEL (ILLUSTRATION) ===== */
    .login-promo-panel {
        flex: 0 0 360px;
        background: linear-gradient(180deg, #eef6fb 0%, #f0f7fa 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: space-between;
        padding: 2.5rem 2rem 2rem;
        position: relative;
    }

    .promo-illustration-wrap {
        position: relative;
        width: 100%;
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .promo-illustration {
        width: 90%;
        max-width: 280px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: 0 8px 32px rgba(13,59,94,0.12);
    }

    /* Floating badge - top right */
    .promo-badge-top {
        position: absolute;
        top: 10px;
        right: -10px;
        background: white;
        border-radius: 12px;
        padding: 0.5rem 0.85rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        animation: floatBadge 3s ease-in-out infinite;
    }

    .promo-badge-top .badge-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0d3b5e, #1a6b8a);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .promo-badge-top .badge-icon svg {
        width: 14px;
        height: 14px;
        fill: white;
    }

    .promo-badge-top .badge-text {
        line-height: 1.3;
    }

    .promo-badge-top .badge-label {
        font-size: 0.65rem;
        color: #94a3b8;
        display: block;
    }

    .promo-badge-top .badge-value {
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e293b;
    }

    /* Floating badge - bottom left */
    .promo-badge-bottom {
        position: absolute;
        bottom: 10px;
        left: -10px;
        background: white;
        border-radius: 12px;
        padding: 0.5rem 0.85rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        animation: floatBadge 3s ease-in-out infinite 1.5s;
    }

    .promo-badge-bottom .badge-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0f8c8c, #1a6b8a);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .promo-badge-bottom .badge-icon svg {
        width: 14px;
        height: 14px;
        stroke: white;
        fill: none;
        stroke-width: 2.2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .promo-badge-bottom .badge-text {
        line-height: 1.3;
    }

    .promo-badge-bottom .badge-label {
        font-size: 0.65rem;
        color: #94a3b8;
        display: block;
    }

    .promo-badge-bottom .badge-value {
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e293b;
    }

    @keyframes floatBadge {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    .promo-text {
        text-align: center;
        margin-top: 1.5rem;
    }

    .promo-text h3 {
        font-size: 1rem;
        font-weight: 700;
        color: #0d3b5e;
        margin-bottom: 0.4rem;
    }

    .promo-text p {
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.6;
        max-width: 240px;
        margin: 0 auto;
    }

    .promo-footer {
        font-size: 0.7rem;
        color: #94a3b8;
        letter-spacing: 0.05em;
        margin-top: 1.5rem;
        text-transform: uppercase;
    }

    /* Responsive */
    @media (max-width: 700px) {
        .login-promo-panel { display: none; }
        .login-form-panel { padding: 2rem 1.5rem; }
    }
</style>

<div class="login-bg">
    <div class="login-card">

        {{-- ===== LEFT: FORM PANEL ===== --}}
        <div class="login-form-panel">

            {{-- Brand --}}
            <div class="login-brand">
                <div class="login-brand-icon">
                    {{-- Mortarboard icon --}}
                    <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm7 13.18V13l-7 3.82L5 13v3.18L12 20l7-3.82z"/>
                    </svg>
                </div>
                <span class="login-brand-name">SIM-EKSIS</span>
            </div>
            <p class="login-brand-sub">Sistem Informasi Manajemen Ekstrakurikuler &amp; Prestasi Siswa</p>

            <h2 class="login-welcome-title">Selamat Datang</h2>
            <p class="login-welcome-sub">Silakan masuk menggunakan akun resmi sekolah Anda.</p>

            {{-- Session Status --}}
            @if(session('status'))
                <div class="session-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Username / NIS --}}
                <div class="form-group">
                    <label class="form-label" for="email">Username (NIS)</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </span>
                        <input
                            id="email"
                            type="text"
                            name="email"
                            class="form-input"
                            value="{{ old('email') }}"
                            placeholder="Contoh: 12345678"
                            required
                            autofocus
                            autocomplete="username"
                        />
                    </div>
                    @error('email')
                        <p class="error-msg">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">
                        <span>Kata Sandi</span>
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input
                            id="password"
>>>>>>> Stashed changes
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
