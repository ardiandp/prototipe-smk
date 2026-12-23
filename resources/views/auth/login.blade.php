<x-guest-layout>
    {{-- CSS Kustom untuk Tema SMK ISLAM --}}
    <style>
        .smk-login-card {
            background: #ffffff;
            padding: 40px 35px;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(13, 74, 58, 0.08);
            max-width: 420px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
            border-top: 4px solid #0d4a3a;
        }

        .smk-login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 4px;
            background: linear-gradient(90deg, #0d4a3a, #c9a84c);
        }

        .smk-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .smk-header h2 {
            color: #0d4a3a;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 5px;
            font-family: 'Poppins', sans-serif;
        }

        .smk-header p {
            color: #666;
            font-size: 0.88rem;
            font-family: 'Poppins', sans-serif;
        }

        /* Override Input Focus Breeze */
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #0d4a3a !important;
            box-shadow: 0 0 0 3px rgba(13, 74, 58, 0.15) !important;
        }

        /* Override Tombol Primary Breeze */
        button[type="submit"] {
            background-color: #0d4a3a !important;
            border: 2px solid #c9a84c;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #c9a84c !important;
            color: #0d4a3a !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(13, 74, 58, 0.2);
        }
    </style>

    {{-- Wrapper Card --}}
    <div class="smk-login-card">
        <div class="smk-header">
            <h2>Portal SMK ISLAM</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    {{-- Mengubah warna checkbox dari indigo ke hijau zamrud --}}
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#0d4a3a] shadow-sm focus:ring-[#0d4a3a]" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    {{-- Mengubah warna link dari gray/indigo ke hijau zamrud --}}
                    <a class="underline text-sm text-[#0d4a3a] hover:text-[#c9a84c] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0d4a3a]" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="ms-3">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>