<div>
    <div class="mainDiv d-flex flex-column h-100">
        <div class="contentDiv d-flex justify-content-center overflow-hidden {{ $selectTemplatePreview }} ">
            {{-- previewShow --}}
            <div class="newChatLeft w-100 d-flex flex-column justify-content-center overflow-hidden align-items-start">
                <div class="maintxt d-flex flex-column w-100">
                    <div class="chatInner text-center d-flex flex-wrap ">
                        <div class="w-100 my-auto">
                            <figure class="lottieFigure">
                                <lottie-player src="{{ asset('ai-images/hand.json') }}" background="transparent"
                                    speed="1" style="width: 35px; height: 35px;margin: auto;" loop
                                    autoplay></lottie-player>
                            </figure>
                            <h1 class="mb-3">
                                <b class="d-block">Welcome !</b>
                                Share what you're looking for, <br>and I’ll build it for you in a right way.
                            </h1>
                            <p>Use newly added prompts below to start a conversation</p>
                        </div>

                        @if ($chatOn)
                            <div class="queryBody mt-4 w-100">
                                <div class="queryGroup">
                                    <div class="queryOut">
                                        <div class="d-flex align-items-center gap-2 justify-content-end w-100">
                                            <div class="queryTxt">
                                                <h4>📘 {{ $typeOfSurvey }}</h4>
                                            </div>
                                            <div class="profile">
                                                <img src="{{ asset('ai-images/user-1.png') }}" alt="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="queryBody text-start">
                                        @foreach ($chatMessages as $index => $chat)
                                            @if ($chat['type'] === 'ai')
                                                <div class="queryIn ">
                                                    <div class="profile">
                                                        <img src="{{ asset('ai-images/cxm.png') }}" alt="">
                                                    </div>
                                                    <div>
                                                        <div class="queryTxt mb-2">
                                                            <p> {{ $chat['question'] }}</p>
                                                        </div>

                                                        @if (!empty($chat['options']))
                                                            <div class="queryTxt">
                                                                <div
                                                                    class="d-flex align-items-center gap-2 questionButton">
                                                                    @foreach ($chat['options'] as $opt)
                                                                        <button type="button" class="option-btn"
                                                                            wire:click="answerOption(@js($opt))"
                                                                            @if (count($chat['options']) === 1) disabled @endif>
                                                                            {{ $opt }}
                                                                        </button>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endif

                                            @if ($chat['type'] === 'user')
                                                <div class="queryOut">
                                                    <div
                                                        class="d-flex align-items-center gap-2 justify-content-end w-100">
                                                        <div class="queryTxt">
                                                            {{ $chat['answer'] }}
                                                        </div>
                                                        <div class="profile">
                                                            <img src="{{ asset('ai-images/user-1.png') }}"
                                                                alt="">
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    @if ($isTyping)
                                        <div class="queryIn">
                                            <div class="profile">
                                                <img src="{{ asset('ai-images/cxm.png') }}" alt="">
                                            </div>
                                            <div class="queryTxt mb-2">
                                                <div class="d-flex" style="min-width:32px;padding-top:2px">
                                                    <span class="typing-loader"></span>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($isTemplateMore)
                                        @if (!empty($surveyTemplates))
                                            <div class="surveyQBox text-start p-3">
                                                <div
                                                    class="d-inline-block align-items-center questionButton questionTabbing mb-3 w-auto p-0">
                                                    @foreach ($surveyTemplates as $index => $template)
                                                        <!--[if BLOCK]><![endif]--> <button type="button"
                                                            class="option-btn pt-1 me-4 {{ $selectTemplatePreview == $index ? 'active' : '' }}"
                                                            wire:click="selectTemplate({{ $index }})">
                                                            {{ $template['title'] }}
                                                        </button>
                                                        <!--[if ENDBLOCK]><![endif]-->

                                                        {{-- <div class="col-md-12 px-md-2 mb-3">
                                                            <div class="questionCard text-start h-100">
                                                                <h3>{{ $template['title'] }}</h3>
                                                                <p><strong>Purpose:</strong> {{ $template['purpose'] }}
                                                                </p>
                                                                <p><strong>Duration:</strong>
                                                                    {{ $template['duration'] }}
                                                                </p>
                                                                <div class="mt-2">
                                                                    @foreach ($template['questions'] as $q)
                                                                        <div
                                                                            class="question-row d-flex align-items-center justify-content-between mb-3">
                                                                            <label>{{ $q['question'] }}</label>
                                                                            <div style="margin-left:12px">
                                                                                <span class="badge bg-light text-dark">
                                                                                    {{ strtoupper($q['scale_type']) }}
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
 
                                                                <div class="d-flex gap-2 mx-auto w-50 mt-3">
                                                                    <button wire:click="generateMoreLoad"
                                                                        class="btn btn-secondary w-100">
                                                                        Generate More
                                                                    </button>
                                                                    <button
                                                                        wire:click="selectTemplate({{ $index }})"
                                                                        class="btn orangeBtn w-100">
                                                                        Select
                                                                    </button>
                                                                    @if ($chatFlag !== '')
                                                                        <p>{{ $chatFlag }}</p>
                                                                    @endif
 
                                                                </div>
                                                                <div class="d-flex flex-column gap-2 mx-auto w-50 mt-3">
                                                                    <div class="d-flex gap-2">
                                                                        <button
                                                                            wire:click="generateMoreLoad({{ $index }})"
                                                                            class="btn btn-secondary w-100">
                                                                            Generate More
                                                                        </button>
 
                                                                        <button
                                                                            wire:click="selectTemplate({{ $index }})"
                                                                            class="btn orangeBtn w-100">
                                                                            Select
                                                                        </button>
                                                                    </div>
 
 
                                                                </div>
                                                            </div>
                                                        </div> --}}
                                                    @endforeach
                                                </div>
                                                @if ($selectedTemplate)
                                                    <div class="questionCard text-start bg-light border-0">
                                                        <div class="">

                                                            <h3 class="fw-bold"> {{ $selectedTemplate['title'] }}
                                                            </h3>

                                                            <p><strong>Purpose:</strong>
                                                                {{ $selectedTemplate['purpose'] }}</p>
                                                            <p><strong>Duration:</strong>
                                                                {{ $selectedTemplate['duration'] }}</p>

                                                            <div style="margin-top:8px">
                                                                @foreach ($selectedTemplate['questions'] as $q)
                                                                    <div
                                                                        class="question-row d-flex align-items-center justify-content-between mb-3">
                                                                        <label>{{ $q['question'] }}</label>
                                                                        <div style="margin-left:12px">
                                                                            <span class="badge bg-light text-dark">
                                                                                {{ strtoupper($q['scale_type']) }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <div class="d-flex gap-2">
                                                                <button type="button" class="btn orangeBtn"
                                                                    wire:click="finalizeTemplate">Finalize
                                                                    Template</button>

                                                                <button
                                                                    wire:click="generateMoreLoad({{ $index }})"
                                                                    class="btn btn-secondary">
                                                                    Generate More
                                                            </div>
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                        @if (!empty($activeIndex))
                                            <div class="queryIn ">
                                                <div class="profile">
                                                    <img src="{{ asset('ai-images/cxm.png') }}" alt="">
                                                </div>
                                                <div>
                                                    <div class="queryTxt mb-2">
                                                        <p> {{ $chatFlag }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="entertxt">
                    <div class="position-relative">
                        <input type="text" id="userTypedInput" class="form-control"
                            placeholder="Ask me anything..." />


                        <button type="button" class="sendBtn orangeBtn" onclick="sendTypedMessage()">
                            Send <img src="{{ asset('ai-images/send-white-icon.svg') }}" alt="" width="16">
                        </button>
                    </div>
                </div>
            </div>
            <div class="chatRightside position-relative ">
                <div class="previewToggle" wire:click="togglePreview">
                    <i class="fa-solid fa-angle-right"></i>
                </div>

                <div class="d-flex h-100 flex-column iframe-mobile ">
                    <div class="aiSurveyPrivew h-100 d-flex flex-column">
                        <div class="overflow-x-auto h-100">
                            <div class="questionCard">
                                @if ($selectedTemplate)
                                    <div class="">
                                        <h3 class="fw-bold"> {{ $selectedTemplate['title'] }}</h3>
                                        {{-- <p><strong>Purpose:</strong> {{ $selectedTemplate['purpose'] }}</p> --}}
                                        {{-- <p><strong>Duration:</strong> {{ $selectedTemplate['duration'] }}</p> --}}

                                        <div style="margin-top:8px">
                                            @foreach ($selectedTemplate['questions'] as $q)
                                                <div
                                                    class="question-row d-flex align-items-center justify-content-between mb-3">
                                                    <label>{{ $q['question'] }}</label>
                                                    <div style="margin-left:12px">
                                                        <span class="badge bg-light text-dark">
                                                            {{ strtoupper($q['scale_type']) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                    {{-- Your old static preview stays visible until template is selected --}}
                                    <div class="">
                                        <h3 class="fw-bold"> Employee Feedback Template 1</h3>
                                        <p><strong>Purpose:</strong> Gather feedback on overall job satisfaction</p>
                                        <p><strong>Duration:</strong> 3–5 mins</p>
                                        <div style="margin-top:8px">
                                            <div
                                                class="question-row d-flex align-items-center justify-content-between mb-3">
                                                <label>On a of 1-10, how satisfied are you with your job?</label>
                                                <div style="margin-left:12px">
                                                    <select class="form-select fs-8">
                                                        <option selected="">0–10</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="survey-footer text-center "
                            style="
                            background-color: transparent;
                            color: #000000;
                            padding: 8px 0 0 ;
                        ">
                            <ul class="btmBtn">
                                <li>
                                    <button type="button" class="orangeBtn" wire:click="finalizeTemplate">Finalize
                                        Template</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function sendTypedMessage() {
            const input = document.getElementById('userTypedInput');
            const value = input.value;

            if (!value.trim()) {
                Livewire.dispatch('jsWarning', {
                    message: 'Please type something'
                });
                return;
            }

            Livewire.dispatch('processUserTypedJs', {
                input: value
            });

            input.value = '';
        }

        document.getElementById('userTypedInput')
            .addEventListener('keydown', function(e) {
                if (e.key === 'Enter') sendTypedMessage();
            });

        document.addEventListener('livewire:init', () => {
            Livewire.on('clarificationCompleted', () => {
                Livewire.dispatch('generateSurveyFromClient');
            });
        });
    </script>
    <script>
        (function() {
            const DEBUG = true;
            const DELAY_AFTER_UPDATE = 60;
            const INTERVAL_FALLBACK = false;

            function log(...args) {
                if (DEBUG) console.log('[autoscroll]', ...args);
            }

            function isVerticallyScrollable(el) {
                if (!el) return false;
                const style = window.getComputedStyle(el);
                const overflowY = style.overflowY;
                const scrollable = (overflowY === 'auto' || overflowY === 'scroll' || overflowY === 'overlay');
                return scrollable && el.scrollHeight > el.clientHeight + 1;
            }

            function findScrollableAncestor(el) {
                if (!el) return null;
                let cur = el;
                while (cur && cur !== document.documentElement) {
                    if (isVerticallyScrollable(cur)) return cur;
                    cur = cur.parentElement;
                }
                if (isVerticallyScrollable(document.body)) return document.body;
                if (isVerticallyScrollable(document.documentElement)) return document.documentElement;
                return null;
            }

            const CANDIDATE_SELECTORS = [
                ".queryGroup .queryBody.text-start",
                ".queryBody.mt-4 .queryBody.text-start",
                ".queryGroup .queryBody",
                ".queryBody.text-start",
                ".queryGroup",
                ".contentDiv",
                ".mainDiv",
                "#chatScrollBox"
            ];

            function locateChatElement() {
                for (const sel of CANDIDATE_SELECTORS) {
                    try {
                        const el = document.querySelector(sel);
                        if (el) {
                            log('Found candidate element for selector', sel, el);
                            return el;
                        }
                    } catch (e) {}
                }
                const possible = document.querySelectorAll(".queryIn, .queryOut");
                if (possible && possible.length) {
                    const el = possible[0].closest("div");
                    log("Fallback found via .queryIn/.queryOut, element:", el);
                    return el;
                }
                return null;
            }

            function debugElement(el) {
                if (!el) {
                    log("debugElement: el is null");
                    return;
                }
                const rect = el.getBoundingClientRect();
                const style = window.getComputedStyle(el);
                log("DEBUG ELEMENT:", el);
                log(" - selector hint:", el.tagName.toLowerCase(), el.className);
                log(" - clientHeight:", el.clientHeight, "scrollHeight:", el.scrollHeight, "scrollTop:", el.scrollTop);
                log(" - rect:", rect);
                log(" - overflowY:", style.overflowY, "overflow:", style.overflow);
            }

            function scrollElementToBottom(el, smooth = true) {
                if (!el) return false;
                try {
                    if (typeof el.scrollTo === "function") {
                        el.scrollTo({
                            top: el.scrollHeight,
                            behavior: smooth ? "smooth" : "auto"
                        });
                    } else {
                        el.scrollTop = el.scrollHeight;
                    }
                    log("scrollElementToBottom called on", el);
                    return true;
                } catch (e) {
                    el.scrollTop = el.scrollHeight;
                    log("scrollElementToBottom fallback assignment used", el);
                    return false;
                }
            }

            function performAutoScroll() {
                const msgEl = locateChatElement();
                if (!msgEl) {
                    log("performAutoScroll: no message element found");
                    return;
                }
                debugElement(msgEl);

                const scrollable = findScrollableAncestor(msgEl);
                if (scrollable) {
                    debugElement(scrollable);
                    scrollElementToBottom(scrollable, true);
                    setTimeout(() => {
                        scrollElementToBottom(scrollable, false);
                    }, 120);
                    log("Auto-scrolled ancestor:", scrollable);
                } else {
                    log("No scrollable ancestor found for message element. Trying window scroll.");
                    window.scrollTo({
                        top: document.body.scrollHeight,
                        behavior: "smooth"
                    });
                    log("Tried window.scrollTo");
                }
            }

            function attachLivewireHooks() {
                if (!window.Livewire) {
                    log("Livewire not present yet");
                    return;
                }
                try {
                    if (typeof Livewire.hook === 'function') {
                        Livewire.hook("request", (req) => {
                            const uri = req?.uri ?? req?.options?.url ?? req?.options?.uri ?? "(no-uri)";
                            log("Livewire.request ->", uri);
                        });

                        Livewire.hook("message.processed", (message, component) => {
                            log("Livewire.message.processed ->", message?.name ?? message);
                            setTimeout(performAutoScroll, DELAY_AFTER_UPDATE);
                        });

                        log("Livewire hooks attached");
                    } else {
                        log("Livewire.hook not available");
                    }
                } catch (e) {
                    console.error("[autoscroll] error attaching hooks", e);
                }
            }

            function attachMutationObserver() {
                const root = document.querySelector(".queryGroup") || document.body;
                if (!root) {
                    log("No root found for MutationObserver");
                    return;
                }

                const observer = new MutationObserver((mutations) => {
                    let added = false;
                    for (const m of mutations) {
                        if (m.addedNodes && m.addedNodes.length) {
                            added = true;
                            break;
                        }
                    }
                    if (added) {
                        log("MutationObserver detected added nodes under", root);
                        setTimeout(performAutoScroll, 40);
                    }
                });

                observer.observe(root, {
                    childList: true,
                    subtree: true
                });
                log("MutationObserver attached to", root);
            }

            document.addEventListener("livewire:update", () => {
                log("DOM event livewire:update received");
                setTimeout(performAutoScroll, DELAY_AFTER_UPDATE);
            });

            document.addEventListener("livewire:init", () => {
                log("livewire:init received");
                attachLivewireHooks();
                attachMutationObserver();
            });

            if (window.Livewire) {
                attachLivewireHooks();
                attachMutationObserver();
            }

            if (INTERVAL_FALLBACK) {
                setInterval(() => {
                    log("Interval fallback scroll running");
                    performAutoScroll();
                }, 3000);
            }

            window.__performAutoScroll = performAutoScroll;
            window.__locateChatElement = locateChatElement;
            window.__findScrollableAncestor = findScrollableAncestor;
            log("Auto-scroll debug helper initialized. Call window.__performAutoScroll() to force run.");
        })();
    </script>

</div>
