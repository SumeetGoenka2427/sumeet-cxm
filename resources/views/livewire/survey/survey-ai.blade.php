<div>
    <div class="mainDiv d-flex flex-column h-100">
        <div class="contentDiv d-flex justify-content-center overflow-hidden">
            <div class="newChatLeft w-100 d-flex flex-column justify-content-center overflow-hidden align-items-start">

                <div class="maintxt d-flex flex-column">
                    <div class="chatInner text-center d-flex flex-column">
                        <div class="w-100">
                            <figure class="lottieFigure">
                                <lottie-player src="{{ asset('ai-images/hand.json') }}" background="transparent"
                                    speed="1" style="width: 35px; height: 35px;margin: auto;" loop
                                    autoplay></lottie-player>
                            </figure>
                            <h1 class="mb-3">
                                <b class="d-block">Welcome</b>
                                What can I help you with today?
                            </h1>
                            <p>Use newly added prompts below to start a conversation</p>
                        </div>
                        <div class="maintxt d-flex justify-content-center">

                            <ul class="addList mt-auto">
                                @foreach ($staticInput as $data)
                                    <li>
                                        <button type="button" wire:click="genrateQuestionFlow('{{ $data['title'] }}')"
                                            class="addedprompts h-100">
                                            <figure class="mb-3">
                                                <img src="{{ asset('ai-images/' . $data['icon']) }}"
                                                    alt="{{ $data['title'] }}" width="28">
                                            </figure>
                                            <h3>{{ $data['title'] }}</h3>
                                            <p>{{ $data['desc'] }}</p>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    @if ($chatOn)
                        <div class="chatInner w-100">
                            <div class="queryBody">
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

                                    <div class="queryBody">
                                        @foreach ($chatMessages as $index => $chat)
                                            @if ($chat['type'] === 'ai')
                                                <div class="queryIn">
                                                    <div class="profile">
                                                        <img src="{{ asset('ai-images/cxm.png') }}" alt="">
                                                    </div>

                                                    <div>
                                                        @if ($index == 0 && !$directChat)
                                                            <div class="queryTxt mb-2">
                                                                <p>🧠 Generating clarifying questions...</p>
                                                            </div>
                                                            <div class="queryTxt mb-2">
                                                                <p>✅ Clarifying questions ready — answering one-by-one
                                                                    now.</p>
                                                            </div>
                                                        @endif

                                                        <div class="queryTxt mb-2">
                                                            <p>🧠 {{ $chat['question'] }}</p>
                                                        </div>

                                                        @if (!empty($chat['options']))
                                                            <div class="queryTxt">
                                                                <div
                                                                    class="d-flex align-items-center gap-2 questionButton">
                                                                    @foreach ($chat['options'] as $opt)
                                                                        <button type="button" class="option-btn"
                                                                            wire:click="answerOption('{{ $opt }}')">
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
                                                            <h4>📘 {{ $chat['answer'] }}</h4>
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
                                                <p>
                                                    <span class="typing-loader"></span> AI is typing...
                                                </p>
                                            </div>
                                        </div>
                                    @endif

                                    @if (!empty($surveyTemplates))
                                        <div class="surveyQBox">
                                            <div class="row px-md-1">
                                                @foreach ($surveyTemplates as $index => $template)
                                                    <div class="col-md-12 px-md-2 mb-3">
                                                        <div class="questionCard h-100">
                                                            <h3>📋 {{ $template['title'] }}</h3>
                                                            <p><strong>Purpose:</strong> {{ $template['purpose'] }}</p>
                                                            <p><strong>Duration:</strong> {{ $template['duration'] }}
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
                                                                <button wire:click="generateMore({{ $index }})"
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
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="entertxt">
                    <div class="position-relative">
                        <input type="text" class="form-control" wire:model.defer="userTypedInput"
                            wire:keydown.enter="processUserTyped" placeholder="Ask me anything..." />
                        <button type="button" class="sendBtn orangeBtn" wire:click="processUserTyped">
                            Send <img src="{{ asset('ai-images/send-white-icon.svg') }}" alt="" width="16">
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
