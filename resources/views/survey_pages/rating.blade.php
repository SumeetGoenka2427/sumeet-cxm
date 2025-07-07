@extends('survey_pages.app')

@section('content')
    <div class="mainBg"
        style="background-image: url('{{ asset('survey/images/bg-vector.png') }}'); background-size: contain;">
        <div class="container">
            <div class="sectionMain">
                <div class="text-center mb-5">
                    <img src="{{ asset('survey/images/Birla-opus-logo.png') }}" width="165" class="logoHeader">
                </div>
                <div class="surveyQuestion">
                    <h3>Hey there !</h3>
                    <strong>Based on your current visit to our Birla Opus Paint Studio, on a scale of 0 to 10 how likely
                        are
                        you to recommend our experience center to your friends & family.</strong>
                    <p class="mt-1">(0 being 'Not likely at all to recommend' and 10 being 'Extremely likely to
                        recommend')
                    </p>
                    <div class="npsRating9">
                        <div class="survey_Content">
                            @csrf
                            <input type="hidden" id="survey_entry_id" value="{{ $survey_entry_id }}">

                            <ul class="ratingList" id="ratingList">
                                <li class="countNumber sademoji" data-score="0">
                                    <input type="radio" name="count9" id="count9-4">
                                    <label for="count9-4">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">0</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber sademoji" data-score="1">
                                    <input type="radio" name="count9" id="count9-5">
                                    <label for="count9-5">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">1</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber sademoji" data-score="2">
                                    <input type="radio" name="count9" id="count9-6">
                                    <label for="count9-6">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">

                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">2</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber sademoji" data-score="3">
                                    <input type="radio" name="count9" id="count9-7">
                                    <label for="count9-7">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">3</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber sademoji" data-score="4">
                                    <input type="radio" name="count9" id="count9-8">
                                    <label for="count9-8">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">4</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber sademoji" data-score="5">
                                    <input type="radio" name="count9" id="count9-9">
                                    <label for="count9-9">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">5</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber sademoji" data-score="6">
                                    <input type="radio" name="count9" id="count9-10">
                                    <label for="count9-10">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-sad-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">6</h6>
                                        </div>
                                    </label>
                                </li>

                                <li class="countNumber nuturalemoji" data-score="7">
                                    <input type="radio" name="count9" id="count9-2">
                                    <label for="count9-2">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-meh-white-icon.svg') }}"
                                                alt="" width="55">
                                        </div>
                                        <div class="text-center number">
                                            <h6 class="my-1">7</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber nuturalemoji" data-score="8">
                                    <input type="radio" name="count9" id="count9-3">
                                    <label for="count9-3">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-meh-white-icon.svg') }}"
                                                alt="" width="55">
                                        </div>
                                        <div class="text-center number">
                                            <h6 class="my-1">8</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber happyemoji" data-score="9">
                                    <input type="radio" name="count9" id="count9-0">
                                    <label for="count9-0">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">9</h6>
                                        </div>
                                    </label>
                                </li>
                                <li class="countNumber happyemoji" data-score="10">
                                    <input type="radio" name="count9" id="count9-1">
                                    <label for="count9-1">
                                        <div class="option-bx">
                                            <img src="{{ asset('survey/images/smiley-white-icon.svg') }}" alt=""
                                                width="55">
                                        </div>
                                        <div class="number">
                                            <h6 class="my-1">10</h6>
                                        </div>
                                    </label>
                                </li>

                            </ul>
                            <div class="bottomLagend">
                                <span class="text-danger"> Need Improvement</span>
                                <span class="text-warning"> </span>
                                <span class="text-success"> Exeellent</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('#ratingList .countNumber').forEach(function(el) {
            el.addEventListener('click', function() {
                const score = this.dataset.score;
                const surveyId = document.getElementById('survey_entry_id').value;

                fetch("{{ route('survey.saveRating') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            survey_entry_id: surveyId,
                            score: score
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Redirect to next page
                            window.location.href = data.redirect_to;
                        } else {
                            alert("Something went wrong");
                        }
                    });
            }, {
                once: true
            });
        });
    </script>
@endsection
