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
                    <span class="countNumber count0">
                        <input type="radio" value="0" name="count" id="count0">
                        <label for="count0">0</label>
                    </span>
                    <span class="countNumber count1 ">
                        <input type="radio" value="1" name="count" id="count1">
                        <label for="count1">1</label>
                    </span>
                    <span class="countNumber count2">
                        <input type="radio" value="2" name="count" id="count2">
                        <label for="count2">2</label>
                    </span>
                    <span class="countNumber count3">
                        <input type="radio" value="3" name="count" id="count3">
                        <label for="count3">3</label>
                    </span>
                    <span class="countNumber count4">
                        <input type="radio" value="4" name="count" id="count4">
                        <label for="count4">4</label>
                    </span>
                    <span class="countNumber count5">
                        <input type="radio" value="5" name="count" id="count5">
                        <label for="count5">5</label>
                    </span>
                    <span class="countNumber count6">
                        <input type="radio" value="6" name="count" id="count6">
                        <label for="count6">6</label>
                    </span><span class="countNumber count7">
                        <input type="radio" value="7" name="count" id="count7">
                        <label for="count7">7</label>
                    </span><span class="countNumber count8">
                        <input type="radio" value="8" name="count" id="count8">
                        <label for="count8">8</label>
                    </span><span class="countNumber count9">
                        <input type="radio" value="9" name="count" id="count9">
                        <label for="count9">9</label>
                    </span><span class="countNumber count10">
                        <input type="radio" value="10" name="count" id="count10">
                        <label for="count10">10</label>
                    </span>
                    <div class="countNumber count11 transparent"></div>
                    <div class="centerDiv">
                        <img class="img1" src="images/sad.svg" width="70" style="display: none;">
                        <img class="img2" src="images/neutral.svg" width="70" style="display: none;">
                        <img class="img3" src="images/happy.svg" width="70" style="display: none;">
                        <strong class="ratingValue" style="display: none;">1</strong>
                    </div>

                </div>
                <div class="bottomLagend">
                    <span class="text-danger">
                        <img class="img1" src="{{ asset('survey-images/sad.svg') }}" width="25">
                        Not at all likely
                    </span>
                    <span class="text-warning"> <img class="img1" src="{{ asset('survey-images/neutral.svg') }}"
                            width="25">
                        Maybe</span>
                    <span class="text-success"> <img class="img1" src="{{ asset('survey-images/happy.svg') }}"
                            width="25 "> Extremely
                        likely</span>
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
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+" crossorigin="anonymous">
    </script>

    <script>
        // Get all countNumber elements
        const countNumbers = document.querySelectorAll('.countNumber');
        const img1 = document.querySelector('.img1');
        const img2 = document.querySelector('.img2');
        const img3 = document.querySelector('.img3');

        // Get the centerDiv
        const centerDiv = document.querySelector('.centerDiv');
        const strongElement = centerDiv.querySelector('.ratingValue');

        // Function to update the display based on the selected radio input
        function updateDisplay(selectedValue) {
            strongElement.textContent = selectedValue;
            if (selectedValue >= 0 && selectedValue < 7) {
                img1.style.display = 'block';
                img2.style.display = 'none';
                img3.style.display = 'none';
            } else if (selectedValue >= 7 && selectedValue < 9) {
                img1.style.display = 'none';
                img2.style.display = 'block';
                img3.style.display = 'none';
            } else if (selectedValue >= 9) {
                img1.style.display = 'none';
                img2.style.display = 'none';
                img3.style.display = 'block';
            }
        }

        // Loop through each countNumber element
        countNumbers.forEach((countNumber) => {
            countNumber.addEventListener('click', () => {
                // Display the centerDiv
                strongElement.style.display = 'flex';
                // Get the value of the clicked input[type="radio"]
                const radioInput = countNumber.querySelector('input[type="radio"]');
                if (radioInput) {
                    const radioValue = radioInput.value;
                    updateDisplay(radioValue);

                    // Remove 'active' class from all elements
                    countNumbers.forEach((el) => {
                        el.classList.remove('active');
                    });

                    // Add 'active' class to the clicked countNumber element
                    countNumber.classList.add('active');
                }
            });
        });
    </script>
    


</div>
