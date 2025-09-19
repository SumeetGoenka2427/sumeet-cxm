<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SurveyCXM ChatBot</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            font-family: 'Montserrat', sans-serif;
        }

        .app-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            background-color: #f8f9fa;
        }

        .chat-header {
            padding: 1rem;
            background-color: white;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .chatbot-icon {
            width: 40px;
            height: 40px;
            background-color: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            color: white;
        }

        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .suggestions-container {
            padding: 1rem;
            background-color: white;
            border-bottom: 1px solid #eee;
        }

        .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .chat-area {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
            background-color: #f9f9f9;
        }

        .message-container {
            display: flex;
            margin-bottom: 1rem;
        }

        .message-container.user {
            justify-content: flex-end;
        }

        .message-container.bot {
            justify-content: flex-start;
        }

        .message {
            max-width: 80%;
            padding: 12px 16px;
            border-radius: 18px;
            line-height: 1.4;
            position: relative;
            word-wrap: break-word;
        }

        .bot-message {
            background-color: white;
            color: #333;
            border: 1px solid #e0e0e0;
            border-bottom-left-radius: 4px;
        }

        .user-message {
            background-color: #007bff;
            color: white;
            border-bottom-right-radius: 4px;
        }

        .welcome-message {
            text-align: center;
            padding: 2rem 1rem;
            margin-bottom: 1rem;
        }

        .chat-input-container {
            padding: 1rem;
            background-color: white;
            border-top: 1px solid #eee;
        }

        .typing-indicator {
            display: flex;
            align-items: center;
            padding: 10px 15px;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background-color: #999;
            border-radius: 50%;
            margin: 0 2px;
            animation: typingAnimation 1.4s infinite ease-in-out;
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

        @keyframes typingAnimation {

            0%,
            60%,
            100% {
                transform: translateY(0);
            }

            30% {
                transform: translateY(-5px);
            }
        }

        .disclaimer {
            font-size: 0.65rem;
            color: #999;
            margin-top: 0.5rem;
            text-align: center;
        }

        .suggestion-chip {
            white-space: nowrap;
        }

        .timestamp {
            font-size: 0.65rem;
            color: #999;
            margin-top: 0.25rem;
            text-align: right;
        }
    </style>
</head>

<body>
    <div class="app-container">
        <div class="chat-header">
            <div class="chatbot-icon">
                <i class="bi bi-robot"></i>
            </div>
            <h5 class="mb-0">SurveyCXM Assistant</h5>
        </div>

        <div class="chat-main">
            <div class="suggestions-container">
                <div class="suggestions">
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q1">
                        How likely would you be to recommend Atlas Copco?
                    </button>
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q2">
                        Were you satisfied with maintenance quality?
                    </button>
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q4">
                        ¿Qué probabilidad hay de recomendar Atlas Copco?
                    </button>
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q5">
                        ¿Cuáles son las principales razones?
                    </button>
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q6">
                        Comentario adicional
                    </button>
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q7">
                        Estás satisfecho con el desempeño general del producto?
                    </button>
                    <button class="suggestion-chip btn btn-outline-primary btn-sm rounded-pill" data-key="q8">
                        Estaban disponibles las herramientas y repuestos?
                    </button>
                </div>
            </div>

            <div class="chat-area" id="chatBox">
                <div class="welcome-message">
                    <div class="mb-3">
                        <i class="bi bi-chat-square-text" style="font-size: 2.5rem; color: #007bff;"></i>
                    </div>
                    <h4>Hi! How can I help you with survey responses?</h4>
                    <p class="text-muted">Select a question above to view detailed response analysis</p>
                </div>
            </div>
        </div>

        <div class="chat-input-container">
            <div class="input-group">
                <input type="text" id="userMessage" class="form-control rounded-pill"
                    placeholder="Ask about survey responses..." autocomplete="off">
                <button class="btn btn-primary rounded-pill ms-2" id="sendMessageBtn">
                    <i class="bi bi-send"></i>
                </button>
            </div>
            <div class="disclaimer">
                SurveyCXM Assistant can make mistakes. Consider verifying important information.
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const data = {
            q1: {
                Question: "How likely would you be to recommend Atlas Copco to other business contacts?",
                ReasonText: "NULL",
                QuestionType: "NPS Question",
                ResponseValue: "5",
                sentiment_qc: "",
                category_qc: "",
                score: "",
                category_reason: "NULL"
            },
            q2: {
                Question: "Were you satisfied with the quality of the maintenance performed?",
                ReasonText: "I am down a compresser.",
                QuestionType: "GRID",
                ResponseValue: "No",
                sentiment_qc: "Negative",
                category_qc: "Service Quality",
                score: "-5",
                category_reason: "[{'Category': 'Service Quality', 'Category_text': 'I am down a compresser', 'Sentiment': 'Negative'}]"
            },
            q3: {
                Question: "Do you feel the maintenance job was completed on time, as expected?",
                ReasonText: "The compresser was not worked on because somrone forgot to orderparts for the annual maintenance.",
                QuestionType: "GRID",
                ResponseValue: "No",
                sentiment_qc: "Negative",
                category_qc: "Competence",
                score: "-5",
                category_reason: "[{'Category': 'Competence', 'Category_text': 'The compresser was not worked on because somrone forgot to orderparts for the annual maintenance', 'Sentiment': 'Negative'}]"
            },
            q4: {
                Question: "¿Qué probabilidad existe de que recomiende Atlas Copco a otros contactos de negocios?",
                ReasonText: "NULL",
                QuestionType: "NPS Question",
                ResponseValue: "8",
                sentiment_qc: "",
                category_qc: "",
                score: "",
                category_reason: "NULL"
            },
            q5: {
                Question: "¿Cuáles son las principales razones para esta puntuación?",
                ReasonText: "NULL",
                QuestionType: "NPS Reason Question",
                ResponseValue: "Previously the service and monitoring we received left much to be desired, the programming times were not fulfilled and the contact with us was almost null; But I have seen that they have had some changes and we have been given greater importance. In the emergency situations they have had a good response and the technical personnel who have mostly attended are well prepared and know their teams well. I put a score of 8 for the bad experiences we had and because I still think that it is necessary to improve the part of the monitoring, but we have noticed a difference for good in the last 6 months approx.",
                sentiment_qc: "Neutral",
                category_qc: "Commitment",
                score: "0",
                category_reason: "[{'Category': 'Commitment', 'Category_text': 'Anteriormente el servicio y seguimiento que recibíamos dejaba mucho que desear, los tiempos de programación no se cumplían y el contacto con nosotros era casi nulo; pero he visto que han tenido algunos cambios y se nos ha dado mayor importancia. Ante las situaciones de urgencia han tenido una buena respuesta y el personal técnico que ha asistido en su mayoría están bien preparados y conocen bien sus equipos. Les pongo una puntuación de 8 por las malas experiencias que tuvimos y porque aún creo que falta mejorar la parte del seguimiento, pero si hemos notado una diferencia para bien en los últimos 6 meses aprox.', 'Sentiment': 'Neutral'}]"
            },
            q6: {
                Question: "Por favor comparta cualquier comentario adicional",
                ReasonText: "NULL",
                QuestionType: "FFT",
                ResponseValue: "The spare parts usually have very long delivery times.",
                sentiment_qc: "Negative",
                category_qc: "Commitment",
                score: "-5",
                category_reason: "[{'Category': 'Commitment', 'Category_text': 'Las refacciones suelen tener tiempos de entrega muy prolongados.', 'Sentiment': 'Negative'}]"
            },
            q7: {
                Question: "Estás satisfecho con el desempeño general del producto?",
                ReasonText: "By general performance if you refer to the SI team, they are reliable teams that work well with their respective periodic maintenance. But if general performance also evaluates monitoring and programming, it can still improve.",
                QuestionType: "GRID",
                ResponseValue: "Necesita mejoras",
                sentiment_qc: "Positive",
                category_qc: "Competence,Suggestion",
                score: "5",
                category_reason: "[{'Category': 'Suggestion', 'Category_text': 'Pero si el desempeño general también evalúa el seguimiento y programaciones, aún puede mejorar.', 'Sentiment': 'Neutral'}, {'Category': 'Competence', 'Category_text': 'Por desempeño general si se refiere al equipo si, son equipos confiables que trabajan bien con sus respectivos mantenimientos periódicos.', 'Sentiment': 'Positive'}]"
            },
            q8: {
                Question: "Estaban disponibles las herramientas y repuestos basados en la urgencia de tu requerimiento?",
                ReasonText: "We had a fault and despite the fact that the income teams could react quickly, the rent team did not work as it should work and made us pass many complications with the commercial commitments that we already had closed.",
                QuestionType: "GRID",
                ResponseValue: "No",
                sentiment_qc: "Negative",
                category_qc: "Service Quality",
                score: "-5",
                category_reason: "[{'Category': 'Service Quality', 'Category_text': 'Tuvimos una falla y a pesar de que los equipos de renta pudieron reaccionar rápido, el equipo de renta no sirvió como debiera de funcionar y nos hizo pasar muchas complicaciones con los compromisos comerciales que ya teníamos cerrados.', 'Sentiment': 'Negative'}]"
            }
        };

        $(document).ready(function() {
            // Add message to chat
            function addMessage(text, type = 'bot') {
                // Remove welcome message if it's the first interaction
                if ($('.welcome-message').length && $('.message-container').length === 0) {
                    $('.welcome-message').remove();
                }

                const timestamp = new Date().toLocaleTimeString([], {
                    hour: '2-digit',
                    minute: '2-digit'
                });
                const messageContainer = $(`<div class="message-container ${type}"></div>`);
                const messageBubble = $(
                    `<div class="message ${type === 'user' ? 'user-message' : 'bot-message'}"></div>`);

                // Use .html() for bot to render HTML, .text() for user input
                type === 'bot' ? messageBubble.html(text) : messageBubble.text(text);

                messageContainer.append(messageBubble);

                if (type === 'user') {
                    const timeElement = $(`<div class="timestamp">${timestamp}</div>`);
                    messageContainer.append(timeElement);
                }

                $('#chatBox').append(messageContainer);
                $('#chatBox').scrollTop($('#chatBox')[0].scrollHeight);
            }

            // Show typing indicator
            function showTypingIndicator() {
                const typingContainer = $(`<div class="message-container bot"></div>`);
                const typingDiv = $(`
            <div class="message bot-message typing-indicator">
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
                <div class="typing-dot"></div>
            </div>
        `);

                typingContainer.append(typingDiv);
                $('#chatBox').append(typingContainer);
                $('#chatBox').scrollTop($('#chatBox')[0].scrollHeight);
                return typingContainer;
            }

            // Handle suggestion chips click
            $('.suggestion-chip').click(function() {
                const key = $(this).data('key');
                const item = data[key];

                addMessage($(this).text(), 'user');

                const typingIndicator = showTypingIndicator();

                setTimeout(() => {
                    typingIndicator.remove();

                    let msg = `<strong>Question:</strong> ${item.Question}<br>`;
                    msg += `<strong>Response:</strong> ${item.ResponseValue}<br>`;

                    if (item.ReasonText && item.ReasonText !== "NULL") {
                        msg += `<strong>Reason:</strong> ${item.ReasonText}<br>`;
                    }

                    if (item.sentiment_qc) {
                        msg += `<strong>Sentiment:</strong> ${item.sentiment_qc}<br>`;
                    }

                    if (item.category_qc) {
                        msg += `<strong>Category:</strong> ${item.category_qc}<br>`;
                    }

                    if (item.score) {
                        msg += `<strong>Score Impact:</strong> ${item.score}<br>`;
                    }

                    if (item.category_reason && item.category_reason !== "NULL") {
                        try {
                            const formattedJson = item.category_reason.replace(/'/g, '"');
                            const reasons = JSON.parse(formattedJson);

                            msg += `<strong>Category Analysis:</strong><ul>`;
                            reasons.forEach(reason => {
                                msg +=
                                    `<li><strong>Category:</strong> ${reason.Category}, <strong>Sentiment:</strong> ${reason.Sentiment}, <strong>Text:</strong> ${reason.Category_text}</li>`;
                            });
                            msg += `</ul>`;
                        } catch (e) {
                            msg += `<strong>Category Analysis:</strong> ${item.category_reason}`;
                        }
                    }

                    addMessage(msg.trim(), 'bot');
                }, 1000);
            });


            // Handle manual message sending
            $('#sendMessageBtn').click(function() {
                const message = $('#userMessage').val().trim();
                if (message) {
                    addMessage(message, 'user');
                    $('#userMessage').val('');

                    const typingIndicator = showTypingIndicator();

                    setTimeout(() => {
                        typingIndicator.remove();
                        addMessage(
                            "I'm a demo chatbot focused on survey responses. Please use the suggestion buttons above to view specific survey response analyses.",
                            'bot'
                        );
                    }, 1500);
                }
            });

            // Handle Enter key
            $('#userMessage').keypress(function(e) {
                if (e.which === 13) {
                    $('#sendMessageBtn').click();
                }
            });
        });
    </script>
</body>

</html>
