<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <h2 class="text-3xl font-bold text-center mb-8" style="color: #C9FF00;">Iniciar Sesión</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block font-bold text-sm mb-3" style="color: #ffffff;">Email</label>
            <input id="email" 
                   class="block mt-1 w-full rounded-md border-gray-700 focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   style="background-color: #0f0f0f; color: #ffffff; border: 1px solid #C9FF00;"
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autofocus 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block font-bold text-sm mb-3" style="color: #ffffff;">Contraseña</label>
            <input id="password" 
                   class="block mt-1 w-full rounded-md border-gray-700 focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   style="background-color: #0f0f0f; color: #ffffff; border: 1px solid #C9FF00;"
                   type="password"
                   name="password"
                   required 
                   autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" 
                       type="checkbox" 
                       class="rounded border-[#C9FF00] text-[#C9FF00] shadow-sm focus:ring-[#C9FF00]" 
                       name="remember">
                <span class="ms-2 text-sm" style="color: #ffffff;">Recordarme</span>
            </label>
        </div>

        <div class="flex items-center justify-between mb-8">
            @if (Route::has('password.request'))
                <a class="text-sm hover:underline" 
                   style="color: #C9FF00;"
                   href="{{ route('password.request') }}">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif

            <button type="submit" 
                    class="px-6 py-2 rounded-md font-bold transition-colors hover:opacity-90"
                    style="background-color: #C9FF00; color: #111111;">
                Iniciar Sesión
            </button>
        </div>

        <!-- Botón de Registro -->
        <div class="text-center border-t-2 pt-6" style="border-color: #333333;">
            <p class="text-sm mb-4" style="color: #ffffff;">¿No tienes una cuenta?</p>
            <a href="{{ route('register') }}" 
               class="block w-full px-6 py-3 rounded-md font-bold text-center transition-colors border-2"
               style="background-color: transparent; color: #C9FF00; border-color: #C9FF00;"
               onmouseover="this.style.backgroundColor='#C9FF00'; this.style.color='#111111';"
               onmouseout="this.style.backgroundColor='transparent'; this.style.color='#C9FF00';">
                Crear Cuenta
            </a>
        </div>
    </form>
</x-guest-layout>
