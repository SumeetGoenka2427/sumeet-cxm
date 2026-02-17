@extends('demo.app')

@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain  mainSection">
            @include('layouts.survey-nav-header')
            <div class="chat-container">

                <div class="chat-header bg-white p-3 d-flex align-items-center border-bottom">
                    <div class="chatbot-icon mr-2">
                    </div>
                    <h5 class="mb-0">QDex AI</h5>
                </div>

                <div class="chat-box border" id="chatBox">
                    <div class="welcome-message text-center">
                        <div class="welcome-icon mb-3">
                            <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}" background="transparent"
                                speed="1" style="width: 80px; height: 80px; margin: auto" loop autoplay>
                            </lottie-player>
                        </div>
                        <h4>Hi! How can I help you today?</h4>
                        <p class="text-muted">Ask me anything about data or analytics</p>

                        <div class="suggestions d-flex flex-wrap justify-content-center gap-2 mt-3">
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the top-performing branches based on response count?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the top 5 negative feedback comments?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What is the complaint trend by branch over the last 7 days?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What is the NPS by region?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What is the NPS by city?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the top 10 branches by NPS?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the bottom 10 service centers by NPS?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the most common negative feedback?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the most common positive feedback?
                            </button>
                        </div>
                    </div>
                </div>

                <div class="chat-input bg-white p-3 border-top mt-auto">
                    <div class="input-group">
                        <input type="text" id="userMessage" class="form-control rounded-pill"
                            placeholder="Ask me anything..." autocomplete="off" style="height: 50px">
                        <div class="input-group-append position-absolute top-0 end-0 me-1 mt-1" style="z-index: 14">
                            <button class="btn btn-primary rounded-circle ml-2 z-2" id="sendMessageBtn"
                                style="width: 42px; height: 42px;min-width: 42px;padding: 10px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576 6.636 10.07Zm6.787-8.201L1.591 6.602l4.339 2.76 7.494-7.493Z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="disclaimer text-muted small mt-2 text-center">
                        CXM Assistant can make mistakes. Consider checking important information.
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.plot.ly/plotly-3.0.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.0/lottie.min.js"></script>

    <script>
        $(document).ready(function() {
            function scrollToBottom() {
                $('#chatBox').scrollTop($('#chatBox')[0].scrollHeight);
            }

            function addMessage(role, content, isHtml = false) {
                const messageClass = role === 'user' ? 'user-message' : 'bot-message';
                const messageDiv = $(`<div class="message ${messageClass}">${content}</div>`);

                if (isHtml) {
                    messageDiv.html(content);
                }

                $('#chatBox').append(messageDiv);
                scrollToBottom();
            }

            function showTypingIndicator() {
                const typingDiv = $(`
                    <div class="message bot-message typing-indicator" style="display: flex; flex-direction: column; align-items: center;">
                        <div class="typing-text" style="margin-bottom: 8px; font-style: italic; color: #666;">
                            Please wait, analyzing your response...
                        </div>
                        <div class="lottie-container" style="width: 120px; height: 50px;"></div>
                    </div>
                `);
                $('#chatBox').append(typingDiv);
                scrollToBottom();

                lottie.loadAnimation({
                    container: typingDiv.find('.lottie-container')[0],
                    renderer: 'svg',
                    loop: true,
                    autoplay: true,
                    path: 'https://assets10.lottiefiles.com/packages/lf20_qp1q7mct.json'
                });

                return typingDiv;
            }

            $('.suggestion-chip').click(function() {
                const text = $(this).text();
                $('#userMessage').val(text);
                $('#sendMessageBtn').click();
            });

            function sendMessage() {
                const message = $('#userMessage').val().trim();
                if (!message) return;

                addMessage('user', message);
                $('#userMessage').val('');

                const typingIndicator = showTypingIndicator();

                $.ajax({
                    url: "{{ route('chat.query') }}",
                    method: 'POST',
                    data: {
                        query: message,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        typingIndicator.remove();

                        if (response.plot_html) {
                            addMessage('bot', response.plot_html, true);
                        }

                        if (response.result) {
                            addMessage('bot', response.result, true);
                        }

                        if (response.answer && !response.plot_html && !response.result) {
                            addMessage('bot', response.answer);
                        }

                        if (response.suggestions && response.suggestions.length > 0) {
                            let suggestionsHtml =
                                '<div class="mt-3"><p class="small text-muted">You may also ask:</p><div class="d-flex flex-wrap gap-2">';
                            response.suggestions.forEach(suggestion => {
                                suggestionsHtml +=
                                    `<button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">${suggestion}</button>`;
                            });
                            suggestionsHtml += '</div></div>';

                            addMessage('bot', suggestionsHtml, true);

                            $('.suggestion-chip').off('click').click(function() {
                                const text = $(this).text();
                                $('#userMessage').val(text);
                                $('#sendMessageBtn').click();
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        typingIndicator.remove();
                        addMessage('bot',
                            `Sorry, I encountered an error. Please try again. (${error})`);
                    }
                });
            }

            $('#sendMessageBtn').click(sendMessage);

            $('#userMessage').keypress(function(e) {
                if (e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            $('#userMessage').focus();
        });
    </script>
@endsection
