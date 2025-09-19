<div style="padding: 1rem; border: 1px solid #ccc; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">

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

                    $isSelected = $selectedScore === $score;
                    $selectedStyle = $isSelected ? 'box-shadow:0 0 10px rgba(0,0,0,0.3); transform:scale(1.1);' : '';
                @endphp

                <button type="button" wire:click="selectScore({{ $score }})"
                    style="
                        padding:0.5rem 1rem;
                        border-radius:0.5rem;
                        transition:all 0.2s ease;
                        background: {{ $color }};
                        color:white;
                        border:none;
                        cursor:pointer;
                        {{ $selectedStyle }}
                    "
                    onmouseover="this.style.opacity='0.8';" onmouseout="this.style.opacity='1';">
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

                    $isSelected = $selectedScore === $score;
                    $selectedStyle = $isSelected ? 'transform:scale(1.3); text-shadow:0 0 5px #000;' : '';
                @endphp

                <button type="button" wire:click="selectScore({{ $score }})"
                    style="
                        font-size:2rem;
                        background:none;
                        border:none;
                        cursor:pointer;
                        transition:transform 0.2s;
                        {{ $selectedStyle }}
                    "
                    onmouseover="this.style.transform='scale(1.3)'"
                    onmouseout="if(!{{ $isSelected ? 'true' : 'false' }}) this.style.transform='scale(1)'">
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

                    $isSelected = $selectedScore === $score;
                    $selectedStyle = $isSelected ? 'transform:scale(1.3); text-shadow:0 0 5px orange;' : '';
                @endphp

                <button type="button" wire:click="selectScore({{ $score }})"
                    style="
                        font-size:2rem;
                        background:none;
                        border:none;
                        cursor:pointer;
                        transition:transform 0.2s;
                        {{ $selectedStyle }}
                    "
                    onmouseover="this.style.transform='scale(1.3)'"
                    onmouseout="if(!{{ $isSelected ? 'true' : 'false' }}) this.style.transform='scale(1)'">
                    {{ $emoji }}
                </button>
            @endforeach
        @endif
    </div>
    <script>
        function enlargeEmoji(button) {
            const buttons = button.parentNode.querySelectorAll('button');
            buttons.forEach(btn => {
                btn.style.fontSize = '2rem';
            });
            button.style.fontSize = '3rem';
            Livewire.dispatch('ratingSelected', {
                rating: button.textContent.trim()
            });
        }
    </script>
    <script>
        function enlargeBtn(clickedBtn) {
            const buttons = document.querySelectorAll('button');
            buttons.forEach(btn => {
                btn.style.transform = 'scale(1)';
                btn.style.fontSize = '0.5rem';
            });

            clickedBtn.style.transform = 'scale(1.3)';
            clickedBtn.style.fontSize = '1.25rem';

            const score = Array.from(clickedBtn.parentNode.children).indexOf(clickedBtn);

            Livewire.dispatch('ratingSelected', {
                rating: score
            });
        }
    </script>


</div>
