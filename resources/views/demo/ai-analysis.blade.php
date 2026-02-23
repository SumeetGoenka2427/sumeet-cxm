@php
    $questions = getNpsAnalysisData();
@endphp

{{-- Intro Modal --}}
<div class="modal fade insightsModal" id="exampleModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body text-center position-relative">
                <figure class="position-absolute top-0 mt-3 left-0"><img src="{{ asset('dashboard-img/logo.png') }}"
                        width="65"></figure>
                <lottie-player src="{{ asset('dashboard-img//ai-robot-chatbot.json') }}" background="transparent"
                    speed="1" style="width: 220px; height:220px;margin: -90px auto 20px;" loop
                    autoplay></lottie-player>
                <h2 class="m-0 mt-4">Hey! </h2>
                <h2 class="m-0">Genie has as update for you.</h2>
                <p class="mt-2 text-center">
                    {{ $questions['question_1']['question'] ?? 'Your performance summary is ready.' }}</p>
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <a id="startReviewBtn" href="#" class="btn-primary text-center  rounded-2 w-75 d-block"
                        style="cursor: pointer;">Yes,
                        Let's Review</a>
                    <a class="notNow" style="cursor: pointer;">Not Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Chat Section --}}
<div class="bottomChat" id="chatStart" style="display: none;">
    <div class="chatHead">
        <a href="" class="backicon"><i class="bi bi-arrow-left"></i></a>
        <div class="d-flex align-items-center gap-2">
            <figure class="botimg">
                <img src="{{ asset('dashboard-img/bot-img.png') }}" alt="">
            </figure>
            <p>Welcome to AI Chat <span>Hey, John</span></p>
        </div>
    </div>

    <div class="chatBody">
        @php $step = 0; @endphp
        @foreach ($questions as $key => $q)
            @if (!str_starts_with($key, 'question_'))
                @continue
            @endif

            <div class="chat-step {{ $step === 0 ? 'show' : '' }}" data-step="{{ $step }}"
                style="{{ $step !== 0 ? 'display: none;' : '' }}">
                <div class="msgIn">
                    <div class="d-flex align-items-end gap-2">
                        <figure class="msgInImg">
                            <img src="{{ asset('dashboard-img/cxm-logo-light.png') }}" alt="">
                        </figure>
                        <div class="msginBody">
                            <p>{{ $q['question'] }}</p>

                            @if (is_array($q['answer']))
                                @if (isset($q['answer'][0]))
                                    @foreach ($q['answer'] as $item)
                                        <p>{{ $item['message'] ?? '' }}</p>
                                    @endforeach
                                @else
                                    <p>{{ $q['answer']['message'] ?? '' }}</p>
                                @endif
                            @else
                                <p>{{ $q['answer'] }}</p>
                            @endif

                            @if ($loop->last)
                                <strong class="mt-4 d-block fw-semibold">All relevant details for this topic have been
                                    covered.</strong>
                                <div class="d-flex align-items-center gap-2 mt-3">
                                    <a href="#experienceModal" data-bs-toggle="modal" class="btn btn-info">Rate your
                                        experience</a>
                                </div>
                            @else
                                @php
                                    $nextKey = 'question_' . ($step + 2);
                                    $nextQuestion = $questions[$nextKey]['question'] ?? null;
                                @endphp

                                @if ($nextQuestion)
                                    <strong class="mt-4 d-block fw-semibold">
                                        {{ $nextQuestion }}
                                    </strong>
                                @endif
                                <div class="d-flex align-items-center gap-2 mt-3">
                                    <a href="#" class="btn btn-primary btn-next-step">Yes, Continue</a>
                                    <a href="#" class="btn btn-secondary btn-skip-step">No, Thanks</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @php $step++; @endphp
        @endforeach
    </div>
</div>

{{-- Experience Modal --}}
<div class="modal fade experienceModal" id="experienceModal">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body">
                <h2 class="mb-4">How Helpful was that?</h2>
                <ul class="ratingemoji d-flex justify-content-between">
                    @for ($i = 1; $i <= 5; $i++)
                        <li>
                            <input type="radio" class="d-none rating-input" name="rating"
                                id="rating{{ $i }}" value="{{ $i }}">
                            <label for="rating{{ $i }}">
                                <img src="{{ asset('dashboard-img/' . ['angry', 'upset', 'neutral', 'happy', 'excited'][$i - 1] . '_mini.svg') }}"
                                    alt="" width="40">
                            </label>
                        </li>
                    @endfor
                </ul>

                <textarea class="form-control mt-3" id="feedback-textbox" name="feedback" placeholder="Add Feedback"></textarea>

                <button type="button" id="submitFeedbackBtn" class="btn btn-primary mt-4 w-75 d-none">Submit</button>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-step {
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .chat-step.show {
        opacity: 1;
        display: block !important;
    }
</style>

<script>
    document.querySelectorAll('.btn-next-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const currentStepEl = this.closest('.chat-step');
            const currentStep = parseInt(currentStepEl.getAttribute('data-step'));
            const nextStepEl = document.querySelector(`.chat-step[data-step="${currentStep + 1}"]`);

            const userResponse = document.createElement('div');
            userResponse.className = 'msgOut d-flex justify-content-end';
            userResponse.innerHTML = '<span class="badge text-bg-primary">Yes, Continue</span>';

            if (nextStepEl) {
                currentStepEl.parentNode.insertBefore(userResponse, nextStepEl);

                nextStepEl.classList.add('show');
                nextStepEl.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            } else {
                currentStepEl.parentNode.appendChild(userResponse);
                const modal = new bootstrap.Modal(document.getElementById('experienceModal'));
            }
        });
    });
</script>
<script>
    $(() => {
        if (!localStorage.getItem('modal_presented')) {
            $('#exampleModal').modal('show');
        }

        $('.notNow').on('click', function(e) {
            $('#exampleModal').modal('hide');
            localStorage.setItem('modal_presented', 0);
        });

        $('#startReviewBtn').on('click', function(e) {
            e.preventDefault();
            $('#exampleModal').modal('hide');
            $('#chatStart').fadeIn();
            localStorage.setItem('modal_presented', 0);
        });

        $(document).on('click', ".feedback-submit", function() {
            $('#experienceModal').modal('hide');
        });

        $(document).on('click', ".btn-skip-step", function() {
            $('#chatStart').fadeOut();
            $('#experienceModal').modal('show');
            localStorage.setItem('modal_presented', 1);
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ratingInputs = document.querySelectorAll('.rating-input');
        const submitBtn = document.getElementById('submitFeedbackBtn');

        ratingInputs.forEach(input => {
            input.addEventListener('change', () => {
                submitBtn.classList.remove('d-none');
            });
        });

        submitBtn.addEventListener('click', function() {
            const selectedRating = document.querySelector('input[name="rating"]:checked')?.value;
            const feedback = document.getElementById('feedback-textbox').value;
            console.log(selectedRating, feedback);

            fetch('/submit-feedback', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        rating: selectedRating,
                        feedback: feedback
                    })
                })
                .then(response => response.json())
                .then(data => {
                    $('#experienceModal').modal('hide');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Something went wrong.');
                });
        });
    });
</script>
