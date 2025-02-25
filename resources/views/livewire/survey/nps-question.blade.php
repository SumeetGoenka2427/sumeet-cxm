<div style="padding: 1rem; border: 1px solid #ccc; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);">

    <div style="margin-top: 1rem; display: flex; gap: 0.5rem; justify-content: center;">

        @if ($ratingScale == 1)
            <div>
                @foreach (range(0, 10) as $score)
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
            </div>
        @elseif ($ratingScale == 2)
            <div>
                @foreach (range(0, 10) as $score)
                    @php
                        $smiley = '';
                        if ($score == 0) {
                            $smiley = '😡';
                        } elseif ($score == 1 || $score == 2) {
                            $smiley = '😞';
                        } elseif ($score == 3 || $score == 4) {
                            $smiley = '😟';
                        } elseif ($score == 5) {
                            $smiley = '😐';
                        } elseif ($score == 6 || $score == 7) {
                            $smiley = '🙂';
                        } elseif ($score == 8) {
                            $smiley = '😊';
                        } elseif ($score == 9) {
                            $smiley = '😁';
                        } else {
                            $smiley = '😍';
                        }
                    @endphp
                    <button type="button" style="font-size: 2rem; background: none; border: none; cursor: pointer;">
                        {{ $smiley }}
                    </button>
                @endforeach
            </div>
        @elseif ($ratingScale == 3)
            <div>
                @foreach (range(0, 10) as $score)
                    @php
                        $emoji = '';
                        if ($score == 0) {
                            $emoji = '👎';
                        } elseif ($score == 1 || $score == 2) {
                            $emoji = '😟';
                        } elseif ($score == 3 || $score == 4) {
                            $emoji = '😐';
                        } elseif ($score == 5) {
                            $emoji = '🙂';
                        } elseif ($score == 6 || $score == 7) {
                            $emoji = '👍';
                        } elseif ($score == 8) {
                            $emoji = '😊';
                        } elseif ($score == 9) {
                            $emoji = '🤩';
                        } else {
                            $emoji = '🔥';
                        }
                    @endphp
                    <button type="button" style="font-size: 2rem; background: none; border: none; cursor: pointer;">
                        {{ $emoji }}
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</div>
