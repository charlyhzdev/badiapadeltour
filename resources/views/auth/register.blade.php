<x-guest-layout>
    <h2 class="text-center mb-12" style="color: #C9FF00; font-size: 2.25rem; font-weight: 800; letter-spacing: -0.01em;">Crear Cuenta</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-6">
            <label for="name" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">Nombre</label>
            <input id="name" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autofocus 
                   autocomplete="given-name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Apellidos -->
        <div class="mb-6">
            <label for="apellidos" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">Apellidos</label>
            <input id="apellidos" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="text" 
                   name="apellidos" 
                   value="{{ old('apellidos') }}" 
                   required 
                   autocomplete="family-name" />
            <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
        </div>

        <!-- DNI -->
        <div class="mb-6">
            <label for="dni" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">DNI</label>
            <input id="dni" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="text" 
                   name="dni" 
                   value="{{ old('dni') }}" 
                   required />
            <x-input-error :messages="$errors->get('dni')" class="mt-2" />
        </div>

        <!-- Teléfono -->
        <div class="mb-6">
            <label for="telefono" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">Teléfono</label>
            <input id="telefono" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="tel" 
                   name="telefono" 
                   value="{{ old('telefono') }}" 
                   required 
                   autocomplete="tel" />
            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-6">
            <label for="email" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">Email</label>
            <input id="email" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">Contraseña</label>
            <input id="password" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-8">
            <label for="password_confirmation" class="block font-bold mb-2" style="color: #C9FF00; font-size: 0.95rem;">Confirmar Contraseña</label>
            <input id="password_confirmation" 
                   class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                   style="background-color: #f5f5f5; color: #000000; border: 2px solid transparent; padding: 0.875rem 1rem; font-size: 1rem;"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Botón Registrarse -->
        <button type="submit" 
                class="w-full rounded-lg font-bold transition-all hover:opacity-90"
                style="background-color: #C9FF00; color: #0f0f0f; padding: 0.875rem; font-size: 1rem; letter-spacing: 0.02em; text-transform: uppercase;">
            Registrarse
        </button>

        <!-- Separador y Login -->
        <div class="text-center pt-8 mt-8" style="border-top: 1px solid #333333;">
            <p class="text-sm mb-4" style="color: #999999;">¿Ya tienes una cuenta?</p>
            <a class="text-sm hover:opacity-80 transition-opacity font-semibold" 
               style="color: #C9FF00;"
               href="{{ route('login') }}">
                Inicia sesión aquí
            </a>
        </div>
    </form>
</x-guest-layout>
