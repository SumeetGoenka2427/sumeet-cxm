<div class="bg-light p-4 border rounded">

    @php
        $scores = $reverseRating ? range(10, 0) : range(0, 10);
    @endphp

    @if ($ratingScale == 1)
        <div class="d-flex gap-3 flex-wrap justify-content-center">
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
        </div>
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
        {{-- @elseif ($ratingScale == 3)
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
            @endforeach --}}
    @elseif ($ratingScale == 4)
        <div class="rating-circle">
            <div class="mainCircle">
                @for ($i = 0; $i <= 10; $i++)
                    <span class="countNumber count{{ $i }} @if ($selectedRating === $i) active @endif">
                        <input type="radio" value="{{ $i }}" name="count" id="count{{ $i }}"
                            wire:click="selectRating({{ $i }})">
                        <label for="count{{ $i }}">{{ $i }}</label>
                    </span>
                @endfor

                <div class="countNumber count11 transparent"></div>

                <div class="centerDiv">
                    @if ($selectedRating !== null)
                        @if ($selectedRating < 7)
                            <img class="img1" src="{{ asset('survey-images/sad.svg') }}" width="70">
                        @elseif ($selectedRating < 9)
                            <img class="img2" src="{{ asset('survey-images/neutral.svg') }}" width="70">
                        @else
                            <img class="img3" src="{{ asset('survey-images/happy.svg') }}" width="70">
                        @endif
                        <strong class="ratingValue">{{ $selectedRating }}</strong>
                    @endif
                </div>
            </div>

            <div class="bottomLagend">
                <span class="text-danger">
                    <img class="img1" src="{{ asset('survey-images/sad.svg') }}" width="25">
                    Not at all likely
                </span>
                <span class="text-warning">
                    <img class="img1" src="{{ asset('survey-images/neutral.svg') }}" width="25">
                    Maybe
                </span>
                <span class="text-success">
                    <img class="img1" src="{{ asset('survey-images/happy.svg') }}" width="25">
                    Extremely likely
                </span>
            </div>
        </div>
    @elseif ($ratingScale == 3)
        <div class="npsRating1">
            <ul class="ratingList">
                <li class="countNumber sademoji">
                    <input type="radio" value="0" name="count" id="count0">
                    <label for="count0">
                        <figure><img src="{{ asset('survey-images/img1.png') }}" width="60"></figure>
                        <b>0</b>
                    </label>
                </li>
                <li class="countNumber sademoji">
                    <input type="radio" value="1" name="count" id="count1">
                    <label for="count1">
                        <figure><img src="{{ asset('survey-images/img1.png') }}" width="60"></figure>
                        <b>1</b>
                    </label>
                </li>
                <li class="countNumber sademoji">
                    <input type="radio" value="2" name="count" id="count2">
                    <label for="count2">
                        <figure><img src="{{ asset('survey-images/img2.png') }}" width="60"></figure>
                        <b>2</b>
                    </label>
                </li>
                <li class="countNumber sademoji">
                    <input type="radio" value="3" name="count" id="count3">
                    <label for="count3">
                        <figure><img src="{{ asset('survey-images/img3.png') }}" width="60"></figure>
                        <b>3</b>
                    </label>
                </li>
                <li class="countNumber sademoji">
                    <input type="radio" value="4" name="count" id="count4">
                    <label for="count4">
                        <figure><img src="{{ asset('survey-images/img4.png') }}" width="60"></figure>
                        <b>4</b>
                    </label>
                </li>
                <li class="countNumber sademoji">
                    <input type="radio" value="5" name="count" id="count5">
                    <label for="count5">
                        <figure><img src="{{ asset('survey-images/img5.png') }}" width="60"></figure>
                        <b>5</b>
                    </label>
                </li>
                <li class="countNumber sademoji">
                    <input type="radio" value="6" name="count" id="count6">
                    <label for="count6">
                        <figure><img src="{{ asset('survey-images/img6.png') }}" width="60"></figure>
                        <b>6</b>
                    </label>
                </li>
                <li class="countNumber nuturalemoji">
                    <input type="radio" value="7" name="count" id="count7">
                    <label for="count7">
                        <figure><img src="{{ asset('survey-images/img7.png') }}" width="60"></figure>
                        <b>7</b>
                    </label>
                </li>
                <li class="countNumber nuturalemoji">
                    <input type="radio" value="8" name="count" id="count8">
                    <label for="count8">
                        <figure><img src="{{ asset('survey-images/img8.png') }}" width="60"></figure>
                        <b>8</b>
                    </label>
                </li>
                <li class="countNumber happyemoji">
                    <input type="radio" value="9" name="count" id="count9">
                    <label for="count9">
                        <figure><img src="{{ asset('survey-images/img9.png') }}" width="60"></figure>
                        <b>9</b>
                    </label>
                </li>
                <li class="countNumber happyemoji">
                    <input type="radio" value="10" name="count" id="count10">
                    <label for="count10">
                        <figure><img src="{{ asset('survey-images/img10.png') }}" width="60"></figure>
                        <b>10</b>
                    </label>
                </li>
            </ul>

            <div class="bottomLagend">
                <span class="text-danger">Detractors</span>
                <span class="text-warning">Passive</span>
                <span class="text-success">Promoters</span>
            </div>
        </div>

    @endif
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
