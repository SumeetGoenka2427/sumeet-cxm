<div style="padding: 1rem; border: 1px solid #ccc; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);">

    <div style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center;">
        @php
            $scores = $reverseRating ? range(10, 0) : range(0, 10);
        @endphp

        @if ($ratingScale == 1)
            @foreach ($scores as $score)
                @php
                    $color = '#e5e7eb';
                    if ($score <= 6) {
                        $color = '#ef4444';
                    } elseif ($score <= 8) {
                        $color = '#facc15';
                    } else {
                        $color = '#22c55e';
                    }
                @endphp
                <button type="button"
                    style="padding: 0.5rem 1rem; border-radius: 0.5rem; transition: background 0.2s; background: {{ $color }}; color: white; border: none; cursor: pointer;">
                    {{ $score }}
                </button>
            @endforeach
        @elseif ($ratingScale == 2)
            @foreach ($scores as $score)
                @php
                    $smiley = match (true) {
                        $score === 0 => '😡',
                        in_array($score, [1, 2]) => '😞',
                        in_array($score, [3, 4]) => '😟',
                        $score === 5 => '😐',
                        in_array($score, [6, 7]) => '🙂',
                        $score === 8 => '😊',
                        $score === 9 => '😁',
                        default => '😍',
                    };
                @endphp
                <button type="button" style="font-size: 2rem; background: none; border: none; cursor: pointer;">
                    {{ $smiley }}
                </button>
            @endforeach
        @elseif ($ratingScale == 3)
            @foreach ($scores as $score)
                @php
                    $emoji = match (true) {
                        $score === 0 => '👎',
                        in_array($score, [1, 2]) => '😟',
                        in_array($score, [3, 4]) => '😐',
                        $score === 5 => '🙂',
                        in_array($score, [6, 7]) => '👍',
                        $score === 8 => '😊',
                        $score === 9 => '🤩',
                        default => '🔥',
                    };
                @endphp
                <button type="button" style="font-size: 2rem; background: none; border: none; cursor: pointer;">
                    {{ $emoji }}
                </button>
            @endforeach
        @endif
    </div>
</div>
