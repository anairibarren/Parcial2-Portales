<x-guest-layout>
    <div>
        <div class="w-full max-w-md space-y-8">

            <!-- Título -->
            <div class="text-left">
                <h2 class="mt-6 text-3xl font-bold text-[#1F315C]">
                    Crea tu cuenta
                </h2>
                <p class="mt-2 text-sm text-[#808080]">
                    Con tu cuenta podrás explorar y contratar el servicio que necesites de forma rápida y segura.
                </p>
            </div>

            {{-- Formulario --}}
            <form class="mt-2" method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nombre -->
                <div>
                    <x-input-label for="name" :value="__('Nombre')" class="text-sm font-semibold" />
                    <x-text-input id="name"
                        class="block mt-1 mb-4 w-full rounded-[5rem] border-gray-300
                               focus:border-[#1F315C] focus:ring focus:ring-[#1F315C]/50"
                        type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-sm font-semibold" />
                    <x-text-input id="email"
                        class="block mt-1 mb-4 w-full rounded-[5rem] border-gray-300
                               focus:border-[#1F315C] focus:ring focus:ring-[#1F315C]/50"
                        type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Contraseña -->
                <div>
                    <x-input-label for="password" :value="__('Contraseña')" class="text-sm font-semibold" />
                    <x-text-input id="password"
                        class="block mt-1 mb-4 w-full rounded-[5rem] border-gray-300
                               focus:border-[#1F315C] focus:ring focus:ring-[#1F315C]/50"
                        type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirmar contraseña -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirmar contraseña')" class="text-sm font-semibold" />
                    <x-text-input id="password_confirmation"
                        class="block mt-1 mb-4 w-full rounded-[5rem] border-gray-300
                               focus:border-[#1F315C] focus:ring focus:ring-[#1F315C]/50"
                        type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Botón -->
                <div>
                    <button type="submit"
                        class="w-full mt-6 font-bold rounded-[5rem] py-3 bg-[#1F315C] text-white
                               hover:bg-[#C1C9DF] hover:text-[#1F315C] transition">
                        Registrarse
                    </button>
                </div>

                <!-- Ya tenés cuenta -->
                <div class="text-left mt-4 text-sm flex justify-start gap-2">
                    <span class="text-[#808080]">¿Ya tenés cuenta?</span>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">
                        Inicia sesión
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-guest-layout>
