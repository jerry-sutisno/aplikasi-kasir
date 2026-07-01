<x-guest-layout>
    {{-- Slot Logo --}}
    <x-slot name="logo">
        <div class="text-center mb-4">
            <a href="/" class="text-decoration-none">
                <h1 class="fw-black text-dark mb-0" style="letter-spacing: -3px; font-size: 3.5rem;">LOGIN</h1>
                <div class="bg-primary mx-auto mt-1" style="height: 6px; width: 50px; border-radius: 10px;"></div>
            </a>
        </div>
    </x-slot>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="p-2">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label small fw-bold text-muted text-uppercase">Email Address</label>
            <input id="email" class="form-control form-control-lg border-2 shadow-sm" 
                style="border-radius: 12px; font-size: 1rem;" 
                type="email" name="email" value="{{ old('email') }}" 
                required autofocus placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <label for="password" class="form-label small fw-bold text-muted text-uppercase">Password</label>
            <input id="password" class="form-control form-control-lg border-2 shadow-sm"
                style="border-radius: 12px; font-size: 1rem;"
                type="password" name="password" required placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input border-2" name="remember">
                <label for="remember_me" class="form-check-label small text-muted">Remember me</label>
            </div>

            @if (Route::has('password.request'))
                <a class="small text-primary fw-bold text-decoration-none" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="btn btn-primary w-100 py-3 fw-black shadow-sm text-uppercase" 
                style="border-radius: 12px; letter-spacing: 1px;">
                Log In
            </button>
        </div>
    </form>
</x-guest-layout>