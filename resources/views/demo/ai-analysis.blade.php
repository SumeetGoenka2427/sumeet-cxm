@php
    $questions = getNpsAnalysisData();
@endphp

{{-- Intro Modal --}}
<div class="modal fade insightsModal" id="exampleModal" style="display: block; background: rgba(0, 0, 0, 0.5);">
    <div class="modal-dialog">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body text-center">
                <figure><img src="{{ asset('dashboard-img/cxm-logo.png') }}" alt=""></figure>
                <h2>Access Insights on your Performance</h2>
                <p>{{ $questions['question_1']['question'] ?? 'Your performance summary is ready.' }}</p>
                <div class="d-flex flex-column justify-content-center align-items-center">
                    <a id="startReviewBtn" class="btn-primary text-center">Yes, Let's Review</a>
                    <a class="notNow">Not Now</a>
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
                                <strong class="mt-4 d-block fw-semibold">Would you like to break this down
                                    further?</strong>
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
                <ul class="ratingemoji">
                    @for ($i = 1; $i <= 5; $i++)
                        <li>
                            <input type="radio" class="d-none" name="rating" id="rating{{ $i }}">
                            <label for="rating{{ $i }}">
                                <img src="{{ asset('dashboard-img/' . ['angry', 'upset', 'neutral', 'happy', 'excited'][$i - 1] . '_mini.svg') }}"
                                    alt="" width="40">
                            </label>
                        </li>
                    @endfor
                </ul>
                <textarea class="form-control" placeholder="Add Feedback"></textarea>
                <button type="button" class="btn-primary mt-4 w-75 feedback-submit">Submit</button>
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
    // document.addEventListener('DOMContentLoaded', function() {
    //     if (!localStorage.getItem('show_review_modal')) {
    //         var modal = document.getElementById('exampleModal');
    //         if (modal) {
    //             modal.style.display = 'block';
    //             modal.classList.add('show');
    //         }
    //     }

    //     document.getElementById('startReviewBtn').addEventListener('click', function(e) {
    //         e.preventDefault();

    //         const modal = document.getElementById('exampleModal');
    //         if (modal) {
    //             modal.style.display = 'none';
    //             modal.classList.remove('show');
    //             modal.classList.add('fade');
    //             document.body.classList.remove('modal-open');
    //             document.querySelector('.modal-backdrop')?.remove();
    //         }

    //         const chatSection = document.getElementById('chatStart');
    //         if (chatSection) {
    //             chatSection.style.display = 'block';
    //             chatSection.classList.add('show');
    //         }
    //         if (chatSection) {
    //             chatSection.scrollIntoView({
    //                 behavior: 'smooth'
    //             });
    //         }
    //         localStorage.setItem('show_review_modal', 'true');
    //     });
    // });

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
                // modal.show();
            }
        });
    });

    // document.querySelectorAll('.btn-skip-step').forEach(button => {
    //     button.addEventListener('click', function(e) {
    //         e.preventDefault();

    //         const currentStepEl = this.closest('.chat-step');
    //         const currentStep = parseInt(currentStepEl.getAttribute('data-step'));
    //         const nextStepEl = document.querySelector(`.chat-step[data-step="${currentStep + 1}"]`);

    //         const userResponse = document.createElement('div');
    //         userResponse.className = 'msgOut d-flex justify-content-end';
    //         userResponse.innerHTML = '<span class="badge text-bg-secondary">No, Thanks</span>';
    //         currentStepEl.parentNode.appendChild(userResponse);

    //         const chatSection = document.getElementById('chatStart');
    //         if (chatSection) {
    //             chatSection.style.display = 'none';
    //         }

    //         const experienceModal = document.getElementById('experienceModal');
    //         if (experienceModal) {
    //             const modal = new bootstrap.Modal(experienceModal);
    //             modal.show();


    //             experienceModal.addEventListener('hidden.bs.modal', function() {
    //                 if (chatSection) {
    //                     chatSection.style.display = 'none';
    //                 }
    //             });
    //         }
    //     });
    // });
</script>
<script>
    // document.querySelectorAll('.btn-close').forEach(button => {
    //     button.addEventListener('click', function() {
    //         const modal = this.closest('.modal');
    //         if (modal) {
    //             modal.style.display = 'none';
    //             document.querySelector('.modal-backdrop')?.remove();
    //             document.body.style.overflow = 'auto';
    //             document.body.style.paddingRight = '0';
    //         }
    //     });
    // });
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

        $(document).on('click',".feedback-submit", function(){
            $('#experienceModal').modal('hide');
        });

        $(document).on('click',".btn-skip-step", function(){
            $('#chatStart').fadeOut();
            $('#experienceModal').modal('show');
            localStorage.setItem('modal_presented', 1);
        });
    });
</script>
