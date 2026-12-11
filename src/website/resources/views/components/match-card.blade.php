@props([
    'match',
    'provisional' => false,
])

@php
    $homeTeam = $match->homeTeam;
    $awayTeam = $match->awayTeam;
    $result = $match->result;
    $homeScore = $result?->home_score;
    $awayScore = $result?->away_score;
    $homeInitial = mb_substr($homeTeam->schoolRegistration->school->name, 0, 1);
    $awayInitial = mb_substr($awayTeam->schoolRegistration->school->name, 0, 1);

    if ($match->starts_at === null) {
        $statusLabel = 'Nog niet ingepland';
        $statusClass = 'text-school-charcoal/60';
    } elseif ($provisional) {
        $statusLabel = 'Voorlopig';
        $statusClass = 'text-amber-600';
    } elseif ($match->isPublished()) {
        $statusLabel = 'Gepubliceerd';
        $statusClass = 'text-green-700';
    } else {
        $statusLabel = 'Niet gepubliceerd';
        $statusClass = 'text-amber-600';
    }
@endphp

<div class="bg-white rounded-2xl shadow-sm p-5 flex flex-col items-center text-center">
    <p class="text-sm font-bold text-school-charcoal">{{ $match->tournamentCategory->name }}</p>
    <p class="text-xs text-school-charcoal/70">{{ $match->pool?->name ?? '—' }}</p>

    <p class="text-sm font-semibold text-school-charcoal mt-2">
        {{ $match->starts_at?->format('H:i') ?? '—' }}
        <span class="text-xs font-normal text-school-charcoal/60">· {{ $match->field_name ?? '—' }}</span>
    </p>

    <div class="flex items-center justify-center gap-2 mt-4 w-full">
        <div class="flex flex-col items-center w-24 min-w-0">
            <div class="w-12 h-12 rounded-xl bg-school-cream flex items-center justify-center text-lg font-bold text-school-charcoal">
                {{ $homeInitial }}
            </div>
            <p class="mt-2 text-xs font-semibold text-school-charcoal break-words">{{ $homeTeam->name }}</p>
            <p class="text-[10px] text-school-charcoal/70 break-words">{{ $homeTeam->schoolRegistration->school->name }}</p>
        </div>

        <div class="flex items-center gap-1 shrink-0">
            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-sm font-bold text-school-charcoal">
                {{ $homeScore ?? '–' }}
            </div>
            <span class="text-school-charcoal/50">-</span>
            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center text-sm font-bold text-school-charcoal">
                {{ $awayScore ?? '–' }}
            </div>
        </div>

        <div class="flex flex-col items-center w-24 min-w-0">
            <div class="w-12 h-12 rounded-xl bg-school-cream flex items-center justify-center text-lg font-bold text-school-charcoal">
                {{ $awayInitial }}
            </div>
            <p class="mt-2 text-xs font-semibold text-school-charcoal break-words">{{ $awayTeam->name }}</p>
            <p class="text-[10px] text-school-charcoal/70 break-words">{{ $awayTeam->schoolRegistration->school->name }}</p>
        </div>
    </div>

    <p class="mt-4 text-xs font-semibold {{ $statusClass }}">{{ $statusLabel }}</p>
</div>
