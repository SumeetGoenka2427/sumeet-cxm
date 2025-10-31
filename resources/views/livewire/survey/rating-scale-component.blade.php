<div>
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
            <label class="fs-7 fw-medium">Select Rating:</label>
            <div class="d-flex align-items-center gap-3">
                <input type="range" min="1" max="{{ $ratingScale }}" wire:model="selectedRating"
                    class="range-slider">
                <span class="fs-6 fw-semibold">
                    {{ $selectedRating }}
                </span>
            </div>
        </div>
    @elseif ($ratingDesign == 'stars')
        <div class="star-rating">
            @foreach (range(1, $ratingScale) as $score)
                <span wire:click="setRating({{ $score }})" class="fs-4 text-warning">
                    {!! $selectedRating >= $score ? '<i class="fa-solid fa-star"></i>' : '<i class="fa-regular fa-star"></i>' !!}
                </span>
            @endforeach
        </div>
    @endif
</div>
