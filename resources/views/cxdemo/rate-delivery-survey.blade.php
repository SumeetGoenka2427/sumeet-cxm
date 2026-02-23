@extends('cxdemo.layout')

@section('content')
    @php
        // Rating options WITH images (same style as Q3)
        $ratingOptions = [
            'Very Bad' => 'img1.png',
            'Bad' => 'img4.png',
            'Neutral' => 'img8.png',
            'Good' => 'img9.png',
            'Very Good' => 'img10.png',
        ];
    @endphp

    <form method="POST" action="{{ route('delivery.survey.store', $id) }}">
        @csrf

        {{-- STEP 1 --}}
        <div id="step1">
            <div class="p-2">
                <h3>
                    Please rate your satisfaction on a scale of 1–5 for your recent delivery experience.
                </h3>

                <ul class="ratingList rating5">
                    @foreach ($ratingOptions as $label => $img)
                        <li class="countNumber">
                            <input type="radio" name="delivery_rating" value="{{ $label }}"
                                id="rate{{ $loop->index }}" required>

                            <label for="rate{{ $loop->index }}">
                                <img src="{{ asset('cx-demo/images/' . $img) }}" width="36">
                                <b>{{ $label }}</b>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="text-center mt-5 py-3 px-2 nextButton">
                <button type="button" class="btn btn-primary w-100" onclick="goToStep2()">
                    Next <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- STEP 2 --}}
        <div id="step2" style="display:none;">
            <div class="p-2">
                <h3>
                    How can we improve our delivery service to better serve you?
                </h3>

                @php
                    $improvements = [
                        'Delivery timelines were unclear / delayed',
                        'Lack of communication or updates on delivery status',
                        'Incorrect or incomplete delivery',
                        'Unprofessional behavior by delivery personnel',
                        'Difficulty in coordination or rescheduling',
                    ];
                @endphp

                <div class="customRadioSwitch">
                    @foreach ($improvements as $i => $text)
                        <span class="d-block mb-2">
                            <input type="radio" name="delivery_improve" id="imp{{ $i }}"
                                value="{{ $text }}" required>
                            <label for="imp{{ $i }}">{{ $text }}</label>
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 py-3 px-2">
                <button class="btn btn-primary w-100">
                    Submit
                </button>
            </div>
        </div>

    </form>

    {{-- STEP SWITCH SCRIPT --}}
    <script>
        function goToStep2() {
            const selected = document.querySelector('input[name="delivery_rating"]:checked');

            if (!selected) {
                alert('Please select a rating first');
                return;
            }

            document.getElementById('step1').style.display = 'none';
            document.getElementById('step2').style.display = 'block';
        }
    </script>
@endsection
