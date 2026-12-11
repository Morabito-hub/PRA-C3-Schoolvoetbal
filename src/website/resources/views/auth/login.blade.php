
<x-guest-layout>
    <div class="min-h-screen bg-[#FFF3CD] flex items-center justify-center px-4 py-12">

        <div class="w-full max-w-md">

            
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#2E7D32] rounded-2xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-9 h-9 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M12 3l2.5 5.5L20 9l-4 4 1 6-5-3-5 3 1-6-4-4 5.5-.5L12 3z"/>
                    </svg>
                </div>

                <h1 class="text-3xl font-bold text-[#263238]">
                    Schoolvoetbaltoernooi
                </h1>

                <p class="text-[#526052] mt-2">
                    Welkom terug! Log in op je account.
                </p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border border-[#E5E7EB]">

                <x-auth-session-status
                    class="mb-4"
                    :status="session('status')"
                />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email"
                               class="block text-sm font-semibold text-[#263238] mb-2">
                            E-mailadres
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="naam@school.nl"
                            class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-[#263238] focus:border-[#2E7D32] focus:ring-2 focus:ring-[#2E7D32]/20 outline-none transition"
                        >

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-2"
                        />
                    </div>

                    <!-- Password -->
                    <div class="mt-5">
                        <label for="password"
                               class="block text-sm font-semibold text-[#263238] mb-2">
                            Wachtwoord
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Voer je wachtwoord in"
                            class="block w-full rounded-lg border border-gray-300 px-4 py-3 text-[#263238] focus:border-[#2E7D32] focus:ring-2 focus:ring-[#2E7D32]/20 outline-none transition"
                        >

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />
                    </div>

                    <!-- Remember Me -->
                    <div class="mt-5 flex items-center">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-gray-300 text-[#2E7D32] focus:ring-[#2E7D32]"
                        >

                        <label for="remember_me"
                               class="ms-2 text-sm text-gray-600">
                            Onthoud mij
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="mt-7 space-y-4">

                        <button
                            type="submit"
                            class="w-full bg-[#2E7D32] hover:bg-[#256628] text-white font-semibold py-3 rounded-lg transition duration-200 shadow-sm">
                            Inloggen
                        </button>

                        @if (Route::has('password.request'))
                            <div class="text-center">
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-sm text-[#2E7D32] hover:text-[#256628] hover:underline transition">
                                    Wachtwoord vergeten?
                                </a>
                            </div>
                        @endif

                        <div class="tetx-end">
                            <p class="text-sm text-gray-500">
                                Nog geen account? 
                                <a href="{{ route('register') }}"
                                   class="text-[#2E7D32] hover:text-[#256628] hover:underline transition">
                                    Registreer hier
                                </a>
                            </p>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Back to Home -->
            <div class="text-center mt-6">
                <a href="{{ url('/') }}"
                   class="text-sm text-[#526052] hover:text-[#2E7D32] transition">
                    ← Terug naar de homepagina
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>

