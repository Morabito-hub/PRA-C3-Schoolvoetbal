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

                @if (auth()->user()->isAdmin())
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

                    <h3 class="text-lg font-semibold mt-8 mb-4">
                        Overzicht schoolinschrijvingen
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left">School</th>
                                    <th class="px-4 py-3 text-left">Toernooi</th>
                                    <th class="px-4 py-3 text-left">Contactpersoon</th>
                                    <th class="px-4 py-3 text-left">Datum</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($registrations as $registration)
                                    <tr>
                                        <td class="px-4 py-3">
                                            {{ $registration->school?->name ?? 'Onbekend' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $registration->tournament?->name ?? 'Onbekend' }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $registration->contact_name }}
                                        </td>

                                        <td class="px-4 py-3">
                                            {{ $registration->registered_at?->format('d-m-Y H:i') }}
                                        </td>

                                        <td class="px-4 py-3">
                                            <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800">
                                                {{ ucfirst($registration->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                            Er zijn nog geen inschrijvingen.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $registrations->links() }}
                    </div>
                @else
                    <p class="mt-2 text-gray-600 dark:text-gray-300">
                        {{ __("You're logged in!") }}
                    </p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
