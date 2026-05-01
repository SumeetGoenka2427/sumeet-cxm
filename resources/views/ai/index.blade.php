@extends('demo.app')

@section('content')
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain  mainSection">
            @include('layouts.survey-nav-header')
            <div class="chat-container cardBox p-0">

                {{-- <div class="chat-header bg-white p-3 d-flex align-items-center border-bottom">
                    <div class="chatbot-icon mr-2">
                    </div>
                    <h5 class="mb-0">QDex AI</h5>
                </div> --}}

                <div class="chat-box " id="chatBox">
                    <div class="welcome-message text-center">
                        <div class="welcome-icon mb-3">
                            <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}" background="transparent"
                                speed="1" style="width: 80px; height: 80px; margin: auto" loop autoplay>
                            </lottie-player>
                        </div>
                        <h4>Hi! How can I help you today?</h4>
                        <p class="text-muted">Ask me anything about data or analytics</p>

                        <div class="suggestions d-flex flex-wrap justify-content-center gap-2 mt-3">
                            <button class="suggestion-chip">
                                Show me top 5 attributes which customers liked.
                            </button>
                            <button class="suggestion-chip">
                                Show me top 5 attributes which needs to be improved.
                            </button>
                            <button class="suggestion-chip">
                                Can you share further drill down for Application Process which customers highlighted the most.
                            </button>
                            <button class="suggestion-chip">
                                Show me NPS as per Initial Source.
                            </button>
                            <button class="suggestion-chip">
                                Give me Region wise NPS score.
                            </button>
                            <button class="suggestion-chip">
                                Show me ZSM wise NPS score
                            </button>
                            
                        </div>
                    </div>
                </div>

                <div class="chat-input entertxt w-100 mt-auto p-3 border-top mt-3">
                    <div class="position-relative">
                        <input type="text" id="userMessage" class="form-control"
                            placeholder="Ask me anything..." autocomplete="off" style="height: 50px">
                         <button type="button" class="sendBtn orangeBtn d-flex justify-content-center gap-2" id="sendMessageBtn"
                                style="">
                            Send 
                                <img src="{{ asset('ai-images/send-white-icon.svg') }}" alt="" width="15">
                            </button>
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
        let resultHtml = '';

        // Add title if exists
        if (response.result.title) {
            resultHtml += `<h6 class="mb-2">${response.result.title}</h6>`;
        }

        // Handle table type
        if (response.result.type === 'table') {
            resultHtml += '<div class="table-responsive">';
            resultHtml += '<table class="table table-bordered table-sm">';
            
            // Table header
            resultHtml += '<thead><tr>';
            response.result.columns.forEach(col => {
                resultHtml += `<th>${col}</th>`;
            });
            resultHtml += '</tr></thead>';

            // Table body
            resultHtml += '<tbody>';
            response.result.rows.forEach(row => {
                resultHtml += '<tr>';
                response.result.columns.forEach(col => {
                    resultHtml += `<td>${row[col] ?? '-'}</td>`;
                });
                resultHtml += '</tr>';
            });
            resultHtml += '</tbody>';

            resultHtml += '</table></div>';
        }

        addMessage('bot', resultHtml, true);
    }

    if (response.answer && !response.plot_html && !response.result) {
        addMessage('bot', response.answer);
    }

    if (response.suggestions && response.suggestions.length > 0) {
        let suggestionsHtml =
            '<div class="mt-3"><p class="small text-muted">You may also ask:</p><div class="d-flex flex-wrap gap-2">';

        response.suggestions.forEach(suggestion => {
            suggestionsHtml += `<button class="suggestion-chip">${suggestion}</button>`;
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
