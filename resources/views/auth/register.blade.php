<x-guest-layout>
    <h2 class="text-3xl font-bold text-center mb-8" style="color: #C9FF00;">Crear Cuenta</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <style>
            .bpt-input {
                background-color: #0f0f0f;
                color: #ffffff;
                border: 1px solid #C9FF00;
                padding: 0.625rem 0.75rem;
            }
            .bpt-input:focus {
                border-color: #C9FF00;
                ring-color: #C9FF00;
            }
            .bpt-label {
                color: #ffffff;
                font-weight: bold;
                font-size: 0.875rem;
            }
        </style>

        <!-- Name -->
        <div class="mb-5">
            <label for="name" class="block mb-3 bpt-label">Nombre</label>
            <input id="name" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autofocus 
                   autocomplete="given-name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Apellidos -->
        <div class="mb-5">
            <label for="apellidos" class="block mb-3 bpt-label">Apellidos</label>
            <input id="apellidos" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   type="text" 
                   name="apellidos" 
                   value="{{ old('apellidos') }}" 
                   required 
                   autocomplete="family-name" />
            <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
        </div>

        <!-- DNI -->
        <div class="mb-5">
            <label for="dni" class="block mb-3 bpt-label">DNI</label>
            <input id="dni" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   type="text" 
                   name="dni" 
                   value="{{ old('dni') }}" 
                   required />
            <x-input-error :messages="$errors->get('dni')" class="mt-2" />
        </div>

        <!-- Teléfono -->
        <div class="mb-5">
            <label for="telefono" class="block mb-3 bpt-label">Teléfono</label>
            <input id="telefono" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   type="tel" 
                   name="telefono" 
                   value="{{ old('telefono') }}" 
                   required 
                   autocomplete="tel" />
            <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-5">
            <label for="email" class="block mb-3 bpt-label">Email</label>
            <input id="email" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   type="email" 
                   name="email" 
                   value="{{ old('email') }}" 
                   required 
                   autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-5">
            <label for="password" class="block mb-3 bpt-label">Contraseña</label>
            <input id="password" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block mb-3 bpt-label">Confirmar Contraseña</label>
            <input id="password_confirmation" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col items-center mt-8">
            <button type="submit" 
                    class="w-full px-6 py-3 rounded-md font-bold transition-colors hover:opacity-90 text-lg"
                    style="background-color: #C9FF00; color: #111111;">
                Registrarse
            </button>

            <div class="mt-6 text-center w-full border-t-2 pt-6" style="border-color: #333333;">
                <a class="text-sm hover:underline" 
                   style="color: #C9FF00;"
                   href="{{ route('login') }}">
                    ¿Ya estás registrado? Inicia sesión aquí
                </a>
            </div>
        </div>
    </form>
</x-guest-layout>
