@extends('cxdemo.layout')

@section('content')
    @php
        $ratingOptions = [
            'Very Bad' => 'img1.png',
            'Bad' => 'img4.png',
            'Neutral' => 'img8.png',
            'Good' => 'img9.png',
            'Very Good' => 'img10.png',
        ];

        $improvements = [
            'Delivery timelines were unclear / delayed',
            'Lack of communication or updates on delivery status',
            'Incorrect or incomplete delivery',
            'Unprofessional behavior by delivery personnel',
            'Difficulty in coordination or rescheduling',
        ];
    @endphp
    @php
        $emojiClasses = [
            'Very Bad' => 'sademoji',
            'Bad' => 'sademoji',
            'Neutral' => 'nuturalemoji',
            'Good' => 'happyemoji',
            'Very Good' => 'happyemoji',
        ];
    @endphp

    <form method="POST" action="{{ route('delivery.survey.store', $id) }}">
        @csrf

        {{-- STEP 1 : Rating --}}
        <div id="step1">
            <div class="p-2">
                <h3>
                    Please rate your satisfaction on a scale of 1–5 for your recent delivery experience.
                </h3>

                <ul class="ratingList rating5">
                    @foreach ($ratingOptions as $label => $img)
                        <li class="countNumber {{ $emojiClasses[$label] ?? '' }}">
                            <input type="radio" name="delivery_rating" id="rate{{ $loop->index }}"
                                value="{{ $label }}">
                            <label for="rate{{ $loop->index }}">
                                <img src="{{ asset('cx-demo/images/' . $img) }}" width="36">
                                <b>{{ $label }}</b>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- <div class="mt-5 px-2">
                <button type="button" class="btn btn-primary w-100" onclick="goToStep(1)">
                    Next <i class="bi bi-arrow-right"></i>
                </button>
            </div> --}}
        </div>

        {{-- STEP 2 : Improvement --}}
        <div id="step2" style="display:none;">
            <div class="p-2">
                <h3>
                    How can we improve our delivery service to better serve you?
                </h3>

                <div class="customRadioSwitch mt-3">
                    @foreach ($improvements as $i => $text)
                        <span class="d-block mb-2">
                            <input type="radio" name="delivery_improve" id="imp{{ $i }}"
                                value="{{ $text }}">
                            <label for="imp{{ $i }}">{{ $text }}</label>
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- <div class="mt-4 px-2">
                <button type="button" class="btn btn-primary w-100" onclick="goToStep(2)">
                    Next <i class="bi bi-arrow-right"></i>
                </button>
            </div> --}}
        </div>

        {{-- STEP 3 : Free Text --}}
        <div id="step3" style="display:none;">
            <div class="p-2">
                <h3>
                    Any suggestions or recommendations that you would like us to work upon?
                </h3>

                <textarea name="delivery_text" class="form-control mt-3" rows="4" placeholder="Type your suggestions here..."></textarea>
            </div>

            <div class="mt-4 px-2">
                <button type="submit" class="btn btn-primary w-100">
                    Submit
                </button>
            </div>
        </div>

    </form>

    {{-- STEP CONTROL SCRIPT --}}
    <script>
        function goToStep(step) {
            if (step === 1) {
                if (!document.querySelector('input[name="delivery_rating"]:checked')) {
                    alert('Please select a rating');
                    return;
                }
                document.getElementById('step1').style.display = 'none';
                document.getElementById('step2').style.display = 'block';
            }

            if (step === 2) {
                if (!document.querySelector('input[name="delivery_improve"]:checked')) {
                    alert('Please select one option');
                    return;
                }
                document.getElementById('step2').style.display = 'none';
                document.getElementById('step3').style.display = 'block';
            }
        }
    </script>

    <script>
        // STEP 1 → STEP 2
        document.querySelectorAll('input[name="delivery_rating"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                document.getElementById('step1').style.display = 'none';
                document.getElementById('step2').style.display = 'block';
            });
        });

        // STEP 2 → STEP 3 (TEXT BOX ONLY)
        document.querySelectorAll('input[name="delivery_improve"]').forEach((radio) => {
            radio.addEventListener('change', function() {
                document.getElementById('step2').style.display = 'none';
                document.getElementById('step3').style.display = 'block';

                // focus cursor inside textarea
                document.querySelector('textarea[name="delivery_text"]').focus();
            });
        });
    </script>
@endsection
