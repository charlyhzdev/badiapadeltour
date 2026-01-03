<x-guest-layout>
    <h2 class="text-2xl font-bold text-center mb-6" style="color: #C9FF00;">Crear Cuenta</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <style>
            .bpt-input {
                background-color: #0f0f0f;
                color: #ffffff;
                border: 1px solid #C9FF00;
            }
            .bpt-input:focus {
                border-color: #C9FF00;
                ring-color: #C9FF00;
            }
            .bpt-label {
                color: #ffffff;
                font-weight: bold;
            }
        </style>

        <!-- Name -->
        <div>
            <label for="name" class="block text-sm mb-2 bpt-label">Nombre</label>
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
        <div class="mt-4">
            <label for="apellidos" class="block text-sm mb-2 bpt-label">Apellidos</label>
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
        <div class="mt-4">
            <label for="dni" class="block text-sm mb-2 bpt-label">DNI</label>
            <input id="dni" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50" 
                   type="text" 
                   name="dni" 
                   value="{{ old('dni') }}" 
                   required />
            <x-input-error :messages="$errors->get('dni')" class="mt-2" />
        </div>

        <!-- Teléfono -->
        <div class="mt-4">
            <label for="telefono" class="block text-sm mb-2 bpt-label">Teléfono</label>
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
        <div class="mt-4">
            <label for="email" class="block text-sm mb-2 bpt-label">Email</label>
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
        <div class="mt-4">
            <label for="password" class="block text-sm mb-2 bpt-label">Contraseña</label>
            <input id="password" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50"
                   type="password"
                   name="password"
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block text-sm mb-2 bpt-label">Confirmar Contraseña</label>
            <input id="password_confirmation" 
                   class="block mt-1 w-full rounded-md bpt-input focus:border-[#C9FF00] focus:ring focus:ring-[#C9FF00] focus:ring-opacity-50"
                   type="password"
                   name="password_confirmation" 
                   required 
                   autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex flex-col items-center mt-6">
            <button type="submit" 
                    class="w-full px-6 py-2 rounded-md font-bold transition-colors hover:opacity-90"
                    style="background-color: #C9FF00; color: #111111;">
                Registrarse
            </button>

            <a class="mt-4 text-sm hover:underline" 
               style="color: #C9FF00;"
               href="{{ route('login') }}">
                ¿Ya estás registrado?
            </a>
        </div>
    </form>
</x-guest-layout>
