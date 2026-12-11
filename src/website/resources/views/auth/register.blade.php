<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-[#FDF6D8] px-4 py-8">
        
       
        <div class="flex flex-col items-center mb-6 text-center">
            <div class="w-12 h-12 bg-[#237A37] rounded-xl flex items-center justify-center shadow-sm mb-4">
           
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Schoolvoetbaltoernooi</h1>
            <p class="text-sm text-gray-600 mt-1">Maak een nieuw account aan.</p>
        </div>

        
        <div class="w-full max-w-md bg-white rounded-2xl shadow-sm p-8">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Имя (Naam) -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-800">Naam</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Voor- en achternaam"
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-[#237A37] focus:ring-1 focus:ring-[#237A37] outline-none transition" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <!-- E-mailadres -->
                <div class="mt-4">
                    <label for="email" class="block text-sm font-semibold text-gray-800">E-mailadres</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="naam@school.nl"
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-[#237A37] focus:ring-1 focus:ring-[#237A37] outline-none transition" />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- Wachtwoord -->
                <div class="mt-4">
                    <label for="password" class="block text-sm font-semibold text-gray-800">Wachtwoord</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Kies een wachtwoord"
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-[#237A37] focus:ring-1 focus:ring-[#237A37] outline-none transition" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <!-- Bevestig wachtwoord -->
                <div class="mt-4">
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-800">Bevestig wachtwoord</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Herhaal je wachtwoord"
                        class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-[#237A37] focus:ring-1 focus:ring-[#237A37] outline-none transition" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>

               
                <div class="mt-6">
                    <button type="submit" class="w-full bg-[#237A37] hover:bg-[#1c632c] text-white font-semibold py-2.5 px-4 rounded-lg transition duration-150 shadow-sm">
                        Registreren
                    </button>
                </div>

               
                <div class="mt-6 text-center text-sm text-gray-600">
                    Al een account? 
                    <a href="{{ route('login') }}" class="text-[#237A37] font-semibold hover:underline">
                        Log hier in
                    </a>
                </div>
            </form>
        </div>

        <div class="mt-6">
            <a href="/" class="text-sm text-gray-600 hover:text-gray-900 transition">
                &larr; Terug naar de homepagina
            </a>
        </div>
    </div>
</x-guest-layout>
