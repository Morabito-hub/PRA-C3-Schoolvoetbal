
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">
                    Welkom bij het schoolvoetbaltoernooi!
                </h3>

                <p class="mt-2 text-gray-600 dark:text-gray-300">
                    Vanuit hier kun je de verschillende onderdelen beheren.
                </p>

                <div class="mt-6 flex flex-wrap gap-4">
                    <a href="{{ route('admin.school-registrations.index') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                        Inschrijvingen beheren
                    </a>

                    <a href="{{ route('admin.tournaments.index') }}"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg">
                        Toernooien beheren
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
