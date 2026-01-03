<x-guest-layout>
    <h2 class="text-center mb-10" style="color: #C9FF00; font-size: 2.75rem; font-weight: 800; letter-spacing: -0.02em;">Crear Cuenta</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Grid de 2 columnas uniforme -->
        <div class="grid grid-cols-2 gap-4">
            <!-- Columna Izquierda -->
            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <input id="name" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="text" 
                           name="name" 
                           placeholder="Nombre"
                           value="{{ old('name') }}" 
                           required 
                           autofocus 
                           autocomplete="given-name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- DNI -->
                <div>
                    <input id="dni" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="text" 
                           name="dni" 
                           placeholder="DNI"
                           value="{{ old('dni') }}" 
                           required />
                    <x-input-error :messages="$errors->get('dni')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div>
                    <input id="email" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="email" 
                           name="email" 
                           placeholder="Email"
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <input id="password" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="password"
                           name="password"
                           placeholder="Contraseña"
                           required 
                           autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
            </div>

            <!-- Columna Derecha -->
            <div class="space-y-4">
                <!-- Apellidos -->
                <div>
                    <input id="apellidos" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="text" 
                           name="apellidos" 
                           placeholder="Apellidos"
                           value="{{ old('apellidos') }}" 
                           required 
                           autocomplete="family-name" />
                    <x-input-error :messages="$errors->get('apellidos')" class="mt-2" />
                </div>

                <!-- Teléfono -->
                <div>
                    <input id="telefono" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="tel" 
                           name="telefono" 
                           placeholder="Teléfono"
                           value="{{ old('telefono') }}" 
                           required 
                           autocomplete="tel" />
                    <x-input-error :messages="$errors->get('telefono')" class="mt-2" />
                </div>

                <!-- Espacio vacío (placeholder invisible) -->
                <div style="height: 60px;"></div>

                <!-- Confirm Password -->
                <div>
                    <input id="password_confirmation" 
                           class="block w-full rounded-lg focus:outline-none focus:ring-2 focus:ring-[#C9FF00]" 
                           style="background-color: #4a4a4a; color: #ffffff; border: none; padding: 0.875rem 1rem; font-size: 0.95rem;"
                           type="password"
                           name="password_confirmation" 
                           placeholder="Confirmar Contraseña"
                           required 
                           autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>
        </div>

        <!-- Botón Registrarse -->
        <button type="submit" 
                class="w-full rounded-xl font-black transition-all hover:opacity-90 mt-6 mb-8"
                style="background-color: #C9FF00; color: #000000; padding: 1rem; font-size: 1rem; letter-spacing: 0.05em; text-transform: uppercase;">
            CREAR CUENTA
        </button>

        <!-- Separador y Login -->
        <div class="text-center pt-6 mt-6" style="border-top: 1px solid #444444;">
            <p class="text-sm mb-4" style="color: #999999;">¿Ya tienes una cuenta?</p>
            <a class="text-sm hover:opacity-80 transition-opacity font-semibold" 
               style="color: #C9FF00;"
               href="{{ route('login') }}">
                Inicia sesión aquí
            </a>
        </div>
    </form>
</x-guest-layout>
