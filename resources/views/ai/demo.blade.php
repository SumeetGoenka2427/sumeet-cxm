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
                {{-- <img src="{{ asset('dashboard-img/birla-opus-logo.svg') }}" alt=""
                    style="width: 90px; height: auto;"> --}}
            </figure>
        </div>

    </header>

    <main>
        <div class="dashboardMain mainDiv" style="padding-left: 0;">
            <div class="chat-container">
                <!-- Chat header -->
                <div class="chat-header bg-white p-3 d-flex align-items-center border-bottom">
                    <div class="chatbot-icon mr-2">
                    </div>
                    <h5 class="mb-0">QDex AI</h5>
                </div>

                <!-- Chat messages area -->
                <div class="chat-box border" id="chatBox">
                    <!-- Welcome message -->
                    <div class="welcome-message text-center">
                        <div class="welcome-icon mb-3">
                            <lottie-player src="{{ asset('dashboard-img/ai-robot-chatbot.json') }}"
                                background="transparent" speed="1" style="width: 80px; height: 80px; margin: auto"
                                loop autoplay>
                            </lottie-player>
                        </div>
                        <h4>Hi! How can I help you today?</h4>
                        <p class="text-muted">Ask me anything about data or analytics</p>

                        <!-- Quick suggestion chips -->
                        <div class="suggestions d-flex flex-wrap justify-content-center gap-2 mt-3">
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                What are the top-performing branches based on response count?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                Top 5 branch with lowest nps score with response count ?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                Top 5 negative feedback ?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                Complaints trend by branch over last 7 days ?
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                NPS By Region
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                NPS By City
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                Top 10 Branch by NPS
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                Bottom 10 Service centers by NPS
                            </button>
                            <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill">
                                Most common words in negative feedback ?
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Input area -->
                <div class="chat-input bg-white p-3 border-top mt-auto">
                    <div class="input-group">
                        <input type="text" id="userMessage" class="form-control rounded-pill"
                            placeholder="Ask me anything..." autocomplete="off" style="height: 50px">
                        <div class="input-group-append position-absolute top-0 end-0 me-1 mt-1" style="z-index: 14">
                            <button class="btn btn-primary rounded-circle ml-2 z-2" id="sendMessageBtn"
                                style="width: 42px; height: 42px;min-width: 42px;padding: 0;">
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

    <style>
        .chat-container {
            display: flex;
            flex-direction: column;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .chat-box {
            overflow-y: auto;
            padding: 16px;
            background: #f7f7f8;
            display: flex;
            flex-direction: column;
            height: calc(100vh - 230px);
            overflow: hidden;
            overflow-y: auto;
        }

        .message {
            max-width: 85%;
            margin-bottom: 16px;
            line-height: 1.5;
            position: relative;
        }

        .user-message {
            align-self: flex-end;
            background: #248bf5;
            color: white;
            border-radius: 18px 18px 0 18px;
            padding: 12px 16px;
        }

        .bot-message {
            align-self: flex-start;
            background: #e5e5ea;
            color: #000;
            border-radius: 18px 18px 18px 0;
            padding: 12px 16px;
        }

        .welcome-message {
            margin: auto;
            max-width: 600px;
        }

        .suggestion-chip {
            transition: all 0.2s;
        }

        .suggestion-chip:hover {
            background: #248bf5;
            color: white;
        }

        .chat-input {
            position: relative;
        }

        #chatBox::-webkit-scrollbar {
            width: 8px;
        }

        #chatBox::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        #chatBox::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        #chatBox::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Data tables styling */
        .dataframe {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
            font-size: 0.9em;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        .dataframe th,
        .dataframe td {
            padding: 12px 15px;
            border: 1px solid #dddfe1;
            text-align: left;
        }

        .dataframe th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        .dataframe tr:nth-child(even) {
            background-color: #fbfcfd;
        }

        .dataframe tr:hover {
            background-color: #f1f3f5;
        }

        /* Loading animation */
        .typing-indicator {
            display: flex;
            padding: 12px 16px;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            margin: 0 2px;
            background-color: #8e8e8e;
            border-radius: 50%;
            opacity: 0;
            animation: typing-animation 1.4s infinite ease-in-out;
        }

        .typing-dot:nth-child(1) {
            animation-delay: 0s;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing-animation {
            0% {
                opacity: 0.2;
                transform: translateY(0);
            }

            20% {
                opacity: 1;
                transform: translateY(-3px);
            }

            100% {
                opacity: 0.2;
                transform: translateY(0);
            }
        }

        /* Markdown-like formatting */
        .bot-message pre {
            background: #f6f8fa;
            padding: 12px;
            border-radius: 6px;
            overflow-x: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            margin: 8px 0;
        }

        .bot-message code {
            background: #f6f8fa;
            padding: 2px 4px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
        }

        .bot-message strong {
            font-weight: 600;
        }

        .chat-box .bot-message {
            width: 70%
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.plot.ly/plotly-3.0.1.min.js"></script>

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
            function showTypingIndicator() {
                const typingDiv = $(`
                    <div class="message bot-message typing-indicator">
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                        <div class="typing-dot"></div>
                    </div>
                `);
                $('#chatBox').append(typingDiv);
                scrollToBottom();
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
