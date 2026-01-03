<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-8" :status="session('status')" />

    <h2 class="text-center mb-12" style="color: #C9FF00; font-size: 2.5rem; font-weight: 800; letter-spacing: -0.01em;">Iniciar Sesión</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-8">
            <label for="email" class="block font-bold mb-3" style="color: #ffffff; font-size: 0.95rem; letter-spacing: 0.01em;">Email</label>
            <input id="email" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #0f0f0f; color: #ffffff; border: 2px solid #333333; padding: 1rem 1.25rem; font-size: 1rem;"
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-8">
            <label for="password" class="block font-bold mb-3" style="color: #ffffff; font-size: 0.95rem; letter-spacing: 0.01em;">Contraseña</label>
            <input id="password" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #0f0f0f; color: #ffffff; border: 2px solid #333333; padding: 1rem 1.25rem; font-size: 1rem;"
                   type="password"
                   name="password"
                   required 
                   autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me y Forgot Password -->
        <div class="flex items-center justify-between mb-10">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" 
                       type="checkbox" 
                       class="rounded border-[#333333] text-[#C9FF00] focus:ring-[#C9FF00] focus:ring-offset-0" 
                       style="background-color: #0f0f0f;"
                       name="remember">
                <span class="ms-2 text-sm" style="color: #ffffff;">Recordarme</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm hover:opacity-80 transition-opacity" 
                   style="color: #C9FF00; font-weight: 600;"
                   href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        <!-- Botón Iniciar Sesión -->
        <button type="submit" 
                class="w-full rounded-lg font-bold transition-all hover:opacity-90"
                style="background-color: #C9FF00; color: #0f0f0f; padding: 1rem; font-size: 1rem; letter-spacing: 0.02em; text-transform: uppercase;">
            Iniciar Sesión
        </button>

        <!-- Separador y Registro -->
        <div class="text-center pt-10 mt-10" style="border-top: 1px solid #333333;">
            <p class="text-sm mb-5" style="color: #999999;">¿No tienes una cuenta?</p>
            <a href="{{ route('register') }}" 
               class="inline-block px-8 py-3 rounded-lg font-bold transition-all border-2"
               style="background-color: transparent; color: #C9FF00; border-color: #C9FF00; letter-spacing: 0.01em;"
               onmouseover="this.style.backgroundColor='#C9FF00'; this.style.color='#0f0f0f';"
               onmouseout="this.style.backgroundColor='transparent'; this.style.color='#C9FF00';">
                Crear Cuenta
            </a>
        </div>
    </form>
</x-guest-layout>
