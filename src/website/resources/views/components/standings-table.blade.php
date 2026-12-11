@props(['standings'])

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
                        <td class="py-1 pr-2">{{ $position + 1 }}</td>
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
