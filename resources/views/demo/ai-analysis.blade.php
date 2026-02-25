@php
    $questions = getNpsAnalysisData();
    // Filter only question keys
    $filteredQuestions = array_filter(
        $questions,
        function ($key) {
            return str_starts_with($key, 'question_');
        },
        ARRAY_FILTER_USE_KEY,
    );
    $totalSteps = count($filteredQuestions);
@endphp

<style>
    .helpful-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f5f7fa;
        padding: 10px 14px;
        border-radius: 10px;
        width: fit-content;
    }

    .helpful-text {
        font-size: 14px;
        font-weight: 500;
        color: #555;
    }

    .helpful-btn {
        border: 1px solid #ddd;
        background: #fff;
        border-radius: 50%;
        width: 34px;
        height: 34px;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }

    .helpful-btn:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
    }
</style>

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
                <h2 class="m-0">Genie has an update for you.</h2>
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

            @php $isLastStep = ($step + 1) === $totalSteps; @endphp

            <div class="chat-step {{ $step === 0 ? 'show' : '' }}" data-step="{{ $step }}"
                style="{{ $step !== 0 ? 'display: none;' : '' }}">
                <div class="msgIn">
                    <div class="d-flex align-items-end gap-2">
                        <figure class="msgInImg">
                            <img src="{{ asset('dashboard-img/cxm-logo-light.png') }}" alt="">
                        </figure>
                        <div class="msginBody">
                            <p>{{ $q['question'] }}</p>

                            {{-- Answer Rendering --}}
                            @if (isset($q['answer']['message']) && is_string($q['answer']['message']))
                                <p class="mt-2 fw-bold">{{ $q['answer']['message'] }}</p>
                            @endif

                            {{-- Messages list (Question 3) --}}
                            @if (isset($q['answer']['messages']) && is_array($q['answer']['messages']))
                                <table class="table table-sm mt-2">
                                    <thead>
                                        <tr>
                                            <th>Region Impact Summary</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($q['answer']['messages'] as $msg)
                                            <tr>
                                                <td>{{ $msg }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

                            {{-- Categories table (Question 4) --}}
                            @if (isset($q['answer']['categories']))
                                <table class="table table-sm mt-2">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Mentions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($q['answer']['categories'] as $cat)
                                            <tr>
                                                <td>{{ $cat['name'] }}</td>
                                                <td>{{ $cat['mentions'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

                            {{-- Sentiment table (Question 5) --}}
                            @if (isset($q['answer']['sentiments']))
                                <table class="table table-sm mt-2">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Positive</th>
                                            <th>Neutral</th>
                                            <th>Negative</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($q['answer']['sentiments'] as $sent)
                                            <tr>
                                                <td>{{ $sent['category'] }}</td>
                                                <td>{{ $sent['positive']['count'] }}
                                                    ({{ $sent['positive']['percentage'] }}%)
                                                </td>
                                                <td>{{ $sent['neutral']['count'] }}
                                                    ({{ $sent['neutral']['percentage'] }}%)</td>
                                                <td>{{ $sent['negative']['count'] }}
                                                    ({{ $sent['negative']['percentage'] }}%)</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @endif

                            @if ($isLastStep)
                                <strong class="mt-4 d-block fw-semibold">
                                    All relevant details for this topic have been covered.
                                </strong>

                                <div class="helpful-box mt-3">
                                    <span class="helpful-text">Was this helpful?</span>

                                    <button class="helpful-btn" data-value="yes" aria-label="Helpful">
                                        👍
                                    </button>

                                    <button class="helpful-btn" data-value="no" aria-label="Not helpful">
                                        👎
                                    </button>
                                </div>
                            @else
                                @php
                                    $nextKey = 'question_' . ($step + 2);
                                    $nextQuestion = $questions[$nextKey]['question'] ?? null;
                                @endphp

                                {{-- @if ($nextQuestion && $step < 1) --}}
                                    {{-- Show next question preview only for first step --}}
                                    <strong class="mt-4 d-block fw-semibold">
                                        {{ $nextQuestion }}
                                    </strong>
                                {{-- @endif --}}
                                <div class="d-flex align-items-center gap-2 mt-3">
                                    <a href="#" class="btn btn-primary btn-next-step">Yes</a>
                                    <a href="#" class="btn btn-secondary btn-skip-step">No</a>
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
{{-- <div class="modal fade experienceModal" id="experienceModal">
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
</div> --}}

<style>
    .chat-step {
        opacity: 0;
        transition: opacity 0.4s ease;
    }

    .chat-step.show {
        opacity: 1;
        display: block !important;
    }

    .msginBody p {
        margin-bottom: 8px;
    }

    .btn-primary,
    .btn-secondary {
        padding: 8px 20px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-primary {
        background-color: #007bff;
        color: white;
        border: 1px solid #007bff;
    }

    .btn-secondary {
        background-color: #6c757d;
        color: white;
        border: 1px solid #6c757d;
    }
</style>

<script>
    document.querySelectorAll('.btn-next-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            // Hide buttons after click
            const btnGroup = this.closest('.d-flex');
            if (btnGroup) btnGroup.style.display = 'none';

            const currentStepEl = this.closest('.chat-step');
            const currentStep = parseInt(currentStepEl.getAttribute('data-step'));
            const nextStepEl = document.querySelector(`.chat-step[data-step="${currentStep + 1}"]`);

            // Add user response indicator
            const userResponse = document.createElement('div');
            userResponse.className = 'msgOut d-flex justify-content-end mb-3';
            userResponse.innerHTML = '<span class="badge bg-primary">Yes</span>';
            currentStepEl.querySelector('.msginBody').appendChild(userResponse);

            if (nextStepEl) {
                setTimeout(() => {
                    nextStepEl.classList.add('show');
                    nextStepEl.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 500);
            }
        });
    });

    document.querySelectorAll('.btn-skip-step').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            // Hide buttons after click
            const btnGroup = this.closest('.d-flex');
            if (btnGroup) btnGroup.style.display = 'none';

            const currentStepEl = this.closest('.chat-step');

            // Add user response indicator
            const userResponse = document.createElement('div');
            userResponse.className = 'msgOut d-flex justify-content-end mb-3';
            userResponse.innerHTML = '<span class="badge bg-secondary">No</span>';
            currentStepEl.querySelector('.msginBody').appendChild(userResponse);

            // If this is the first step and user clicks No, skip to experience modal
            const currentStep = parseInt(currentStepEl.getAttribute('data-step'));
            if (currentStep === 0) {
                setTimeout(() => {
                    $('#chatStart').fadeOut();
                    // $('#experienceModal').modal('show');
                }, 500);
            }
        });
    });
</script>
<script>
    $(() => {
        setTimeout(() => {
            $('#exampleModal').modal('show');
        }, 300);

        $('.notNow').on('click', function() {
            $('#exampleModal').modal('hide');
        });

        $('#startReviewBtn').on('click', function(e) {
            e.preventDefault();
            $('#exampleModal').modal('hide');
            $('#chatStart').fadeIn();
        });
    });
</script>

<script>
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.helpful-btn');
        if (!btn) return;

        const value = btn.dataset.value;
        console.log('Helpful:', value);

        // Close Genie chat
        const chat = document.getElementById('chatStart');
        if (chat) {
            chat.style.display = 'none';
        }

        // Close Intro modal if still open
        const introModalEl = document.getElementById('exampleModal');
        if (introModalEl) {
            const modalInstance = bootstrap.Modal.getInstance(introModalEl);
            modalInstance?.hide();
        }
    });
</script>
{{-- <script>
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
    });
</script> --}}

{{-- <script>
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
</script> --}}
