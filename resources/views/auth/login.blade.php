<x-guest-layout>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email"
                class="block mt-1 w-full rounded-[5rem] border-gray-300"
                type="email" name="email"
                :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Contraseña')" />
            <x-text-input id="password"
                class="block mt-1 w-full rounded-[5rem] border-gray-300"
                type="password" name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded-[5rem] border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                    name="remember">
                <span class="ms-2 text-sm text-[#808080]">{{ __('Recordarme') }}</span>
            </label>
        </div>

        <!-- Botón + Recuperar contraseña -->
        <div class="flex items-center justify-between mt-6">

            @if (Route::has('password.request'))
                <a class="text-sm text-[#808080] hover:text-gray-900"
                    href="{{ route('password.request') }}">
                    {{ __('¿Olvidaste tu contraseña?') }}
                </a>
            @endif

            <button type="submit"
                class="px-6 py-2 rounded-[5rem] font-semibold bg-[#1F315C] text-white 
                       hover:bg-[#C1C9DF] hover:text-[#1F315C] transition">
                Iniciar sesión
            </button>
        </div>

        <!-- Registro -->
        <div class="text-center mt-6">
            <p class="text-sm text-gray-700">
                ¿No tenés cuenta?
                <a href="{{ route('register') }}"
                    class="text-[#1F315C] font-semibold hover:underline">
                    Registrate
                </a>
            </p>
        </div>

    </form>

</x-guest-layout>
