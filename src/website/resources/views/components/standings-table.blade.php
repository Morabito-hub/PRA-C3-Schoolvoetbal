@props([
    'standings',
    'final' => false,
])

@if ($standings->isNotEmpty())
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-school-charcoal">
            <thead>
                <tr class="text-left text-xs uppercase text-school-charcoal/60">
                    <th class="py-1 pr-2">#</th>
                    <th class="py-1 pr-2">Team</th>
                    <th class="py-1 pr-2 text-right">Gespeeld</th>
                    <th class="py-1 pr-2 text-right">Winst</th>
                    <th class="py-1 pr-2 text-right">Gelijk</th>
                    <th class="py-1 pr-2 text-right">Verlies</th>
                    <th class="py-1 pr-2 text-right">Voor</th>
                    <th class="py-1 pr-2 text-right">Tegen</th>
                    <th class="py-1 pr-2 text-right">Saldo</th>
                    <th class="py-1 text-right">Punten</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($standings as $position => $row)
                    <tr class="border-t border-school-cream">
                        <td class="py-1 pr-2">
                            @if ($final && $position < 3)
                                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-bold {{ ['bg-yellow-100 text-yellow-800', 'bg-gray-200 text-gray-800', 'bg-amber-100 text-amber-800'][$position] }}"
                                      title="{{ $position + 1 }}e plaats">
                                    {{ $position + 1 }}e
                                </span>
                            @else
                                {{ $position + 1 }}
                            @endif
                        </td>
                        <td class="py-1 pr-2">
                            <span class="font-semibold">{{ $row['team']->name }}</span>
                            <span class="block text-xs text-school-charcoal/60">{{ $row['team']->schoolRegistration->school->name }}</span>
                        </td>
                        <td class="py-1 pr-2 text-right">{{ $row['played'] }}</td>
                        <td class="py-1 pr-2 text-right">{{ $row['won'] }}</td>
                        <td class="py-1 pr-2 text-right">{{ $row['drawn'] }}</td>
                        <td class="py-1 pr-2 text-right">{{ $row['lost'] }}</td>
                        <td class="py-1 pr-2 text-right">{{ $row['goals_for'] }}</td>
                        <td class="py-1 pr-2 text-right">{{ $row['goals_against'] }}</td>
                        <td class="py-1 pr-2 text-right">{{ $row['goal_difference'] }}</td>
                        <td class="py-1 text-right font-semibold">{{ $row['points'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
