<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SurevyCXM - QDegrees</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('dashboard-css/style.css') }}" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('dashboard-img/favicon.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui-pro@5.9.0/dist/css/coreui.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link href="{{ asset('dashboard-css/ai-style.css') }}" rel="stylesheet">
    <link href="{{ asset('dashboard-css/ai-style-2.css') }}" rel="stylesheet">
</head>

<body>
    <header class="mainHeader">
        <div class="container-fluid">
            <figure class="mb-0">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="" style="width: 90px; height: auto;">
            </figure>
        </div>
    </header>

    <main>
        <div class="dashboardMain mainDiv" style="padding-left: 0;">
            <div class="chat-container">

                <div class="chat-header bg-white p-3 d-flex align-items-center border-bottom">
                    <div class="chatbot-icon mr-2">
                    </div>
                    <h5 class="mb-0">QDex AI</h5>
                </div>

                <div class="chat-box border" id="chatBox">
                    <div class="welcome-message text-center">
                        <div class="welcome-icon mb-3">
                            <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}"
                                background="transparent" speed="1" style="width: 80px; height: 80px; margin: auto"
                                loop autoplay>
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
                                What are the most common words in negative feedback?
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" viewBox="0 0 16 16">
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
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.plot.ly/plotly-3.0.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.12.0/lottie.min.js"></script>

    <script>
        $(document).ready(function() {
            // Scroll to bottom of chat
            function scrollToBottom() {
                $('#chatBox').scrollTop($('#chatBox')[0].scrollHeight);
            }

            // Add message to chat
            function addMessage(role, content, isHtml = false) {
                const messageClass = role === 'user' ? 'user-message' : 'bot-message';
                const messageDiv = $(`<div class="message ${messageClass}"></div>`);

                if (isHtml) {
                    messageDiv.html(content);

                    const table = messageDiv.find('table');
                    if (table.length) {
                        table.css({
                            'width': '100%',
                            'text-align': 'center',
                            'margin': '10px 0',
                            'border-collapse': 'collapse'
                        });

                        table.find('th, td').css({
                            'text-align': 'center',
                            'padding': '8px',
                            'border': '1px solid #ccc'
                        });
                    }
                } else {
                    messageDiv.text(content);
                }

                $('#chatBox').append(messageDiv);
                scrollToBottom();
            }

            // Show typing indicator
            // function showTypingIndicator() {
            //     const typingDiv = $(`
        //         <div class="message bot-message typing-indicator">
        //             <div class="typing-dot"></div>
        //             <div class="typing-dot"></div>
        //             <div class="typing-dot"></div>
        //         </div>
        //     `);
            //     $('#chatBox').append(typingDiv);
            //     scrollToBottom();
            //     return typingDiv;
            // }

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

            // Handle suggestion chips click
            $('.suggestion-chip').click(function() {
                const text = $(this).text();
                $('#userMessage').val(text);
                $('#sendMessageBtn').click();
            });

            // Send message function
            function sendMessage() {
                const message = $('#userMessage').val().trim();
                if (!message) return;

                // Add user message
                addMessage('user', message);
                $('#userMessage').val('');

                // Show typing indicator
                const typingIndicator = showTypingIndicator();

                // Send to server
                $.ajax({
                    url: "{{ route('chat.query') }}",
                    method: 'POST',
                    data: {
                        query: message,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Remove typing indicator
                        typingIndicator.remove();

                        // Handle different response types
                        if (response.plot_html) {
                            addMessage('bot', response.plot_html, true);
                        }

                        if (response.result) {
                            addMessage('bot', response.result, true);
                        }

                        if (response.answer && !response.plot_html && !response.result) {
                            addMessage('bot', response.answer);
                        }

                        // Add suggestions if available
                        if (response.suggestions && response.suggestions.length > 0) {
                            let suggestionsHtml =
                                '<div class="mt-3"><p class="small text-muted">You may also ask:</p><div class="d-flex flex-wrap gap-2">';
                            response.suggestions.forEach(suggestion => {
                                suggestionsHtml +=
                                    `<button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">${suggestion}</button>`;
                            });
                            suggestionsHtml += '</div></div>';

                            addMessage('bot', suggestionsHtml, true);

                            // Reattach click handlers for new suggestions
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

            // Send button click handler
            $('#sendMessageBtn').click(sendMessage);

            // Enter key handler
            $('#userMessage').keypress(function(e) {
                if (e.which === 13 && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });

            // Focus input on load
            $('#userMessage').focus();
        });
    </script>

</body>

</html>
