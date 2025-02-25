<div class="mt-4">
    @if ($ratingDesign == 'buttons')
        <div class="button-rating">
            @foreach (range(1, $ratingScale) as $score)
                <button type="button" wire:click="setRating({{ $score }})">
                    {{ $score }}
                </button>
            @endforeach
        </div>
    @elseif ($ratingDesign == 'slider')
        <div class="slider-rating">
            <label>Select Rating:</label>
            <input type="range" min="1" max="{{ $ratingScale }}" wire:model="selectedRating">
            <p>Selected Rating: {{ $selectedRating }}</p>
        </div>
    @elseif ($ratingDesign == 'stars')
        <div class="star-rating">
            @foreach (range(1, $ratingScale) as $score)
                <span wire:click="setRating({{ $score }})">
                    {{ $selectedRating >= $score ? '⭐' : '☆' }}
                </span>
            @endforeach
        </div>
    @endif
</div>
