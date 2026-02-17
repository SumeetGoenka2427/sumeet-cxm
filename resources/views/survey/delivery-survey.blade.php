<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Fest - Delivery Feedback</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1e293b;
            --error: #ef4444;
            --detractor: #ff7e7e;
            --passive: #ffcf56;
            --promoter: #44ce7b;
        }

        * {
            box-sizing: border-box;
            transition: all 0.2s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            background-image: radial-gradient(circle at 2px 2px, #e2e8f0 1px, transparent 0);
            background-size: 40px 40px;
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .survey-card {
            background: var(--card);
            width: 100%;
            max-width: 550px;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Progress Bar */
        .progress-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: #e2e8f0;
        }

        #progress-bar {
            height: 100%;
            width: 25%;
            background: linear-gradient(90deg, var(--primary), #a855f7);
        }

        .step {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .step.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        /* Inputs */
        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 8px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            outline: none;
        }

        input:focus {
            border-color: var(--primary);
        }

        .invalid {
            border-color: var(--error) !important;
            animation: shake 0.3s;
        }

        /* NPS Section */
        .emoji-display {
            font-size: 4rem;
            margin: 10px 0 20px;
            text-align: center;
            height: 80px;
        }

        .nps-grid {
            display: grid;
            grid-template-columns: repeat(11, 1fr);
            gap: 4px;
        }

        .nps-btn {
            aspect-ratio: 1;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }

        .nps-btn.det {
            background: var(--detractor);
        }

        .nps-btn.pas {
            background: var(--passive);
            color: #856404;
        }

        .nps-btn.pro {
            background: var(--promoter);
        }

        .nps-btn.active {
            transform: scale(1.2);
            box-shadow: 0 0 0 3px #1e293b;
            z-index: 2;
        }

        .nps-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.7rem;
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Radio Options */
        .rating-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .rating-option input {
            margin-right: 15px;
            width: 18px;
            height: 18px;
        }

        .rating-option:has(input:checked) {
            border-color: var(--primary);
            background: #f5f3ff;
        }

        /* Navigation */
        .btn-footer {
            margin-top: 30px;
            display: flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-outline {
            background: transparent;
            color: #64748b;
            border: 2px solid #e2e8f0;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-6px);
            }

            75% {
                transform: translateX(6px);
            }
        }

        @media (max-width: 500px) {
            .nps-grid {
                grid-template-columns: repeat(6, 1fr);
                gap: 8px;
            }

            .survey-card {
                padding: 30px 20px;
            }

            .btn-footer {
                flex-direction: column-reverse;
            }
        }
    </style>
</head>

<body>

    <div class="survey-card">
        <div class="progress-container">
            <div id="progress-bar"></div>
        </div>

        <form id="surveyForm" method="POST" action="{{ route('delivery.survey.store') }}">
            @csrf

            <div class="step active">
                <h2>Welcome! 👋</h2>
                <p class="subtitle">Please provide your details to begin.</p>

                <div class="input-group">
                    <label>Full Name</label>
                    <input type="text" name="customer_name" id="name" placeholder="Enter your name" required>
                </div>

                <div class="input-group">
                    <label>Phone Number</label>
                    <input type="text" name="customer_phone" id="phone" placeholder="10-digit mobile number"
                        maxlength="10">
                    <small id="phone-error" style="color:var(--error); display:none; font-size:0.75rem;">Invalid phone
                        number</small>
                </div>

                <div class="btn-footer">
                    <button type="button" class="btn btn-primary" onclick="validateStep(0)">Next</button>
                </div>
            </div>

            <div class="step">
                <h2>How was our service?</h2>
                <p class="subtitle">0 = Not likely, 10 = Extremely likely</p>

                <div class="emoji-display" id="nps-emoji">😶</div>

                <div class="nps-grid">
                    <button type="button" class="nps-btn det" onclick="setNPS(0, this)">0</button>
                    <button type="button" class="nps-btn det" onclick="setNPS(1, this)">1</button>
                    <button type="button" class="nps-btn det" onclick="setNPS(2, this)">2</button>
                    <button type="button" class="nps-btn det" onclick="setNPS(3, this)">3</button>
                    <button type="button" class="nps-btn det" onclick="setNPS(4, this)">4</button>
                    <button type="button" class="nps-btn det" onclick="setNPS(5, this)">5</button>
                    <button type="button" class="nps-btn det" onclick="setNPS(6, this)">6</button>
                    <button type="button" class="nps-btn pas" onclick="setNPS(7, this)">7</button>
                    <button type="button" class="nps-btn pas" onclick="setNPS(8, this)">8</button>
                    <button type="button" class="nps-btn pro" onclick="setNPS(9, this)">9</button>
                    <button type="button" class="nps-btn pro" onclick="setNPS(10, this)">10</button>
                </div>

                <div class="nps-labels">
                    <span style="color:var(--detractor)">Detractors</span>
                    <span style="color:#bca100">Passives</span>
                    <span style="color:var(--promoter)">Promoters</span>
                </div>

                <input type="hidden" name="nps_score" id="nps_score">

                <div class="btn-footer">
                    <button type="button" class="btn btn-outline" onclick="changeStep(-1)">Back</button>
                    <button type="button" class="btn btn-primary" onclick="validateStep(1)">Next</button>
                </div>
            </div>

            <div class="step">
                <h2>Rate Experience 📦</h2>
                <p class="subtitle">How would you describe the overall delivery?</p>

                <label class="rating-option">
                    <input type="radio" name="delivery_rating" value="Excellent"> Excellent
                </label>
                <label class="rating-option">
                    <input type="radio" name="delivery_rating" value="Good"> Good
                </label>
                <label class="rating-option">
                    <input type="radio" name="delivery_rating" value="Average"> Average
                </label>
                <label class="rating-option">
                    <input type="radio" name="delivery_rating" value="Poor"> Poor
                </label>

                <div class="btn-footer">
                    <button type="button" class="btn btn-outline" onclick="changeStep(-1)">Back</button>
                    <button type="button" class="btn btn-primary" onclick="validateStep(2)">Final Step</button>
                </div>
            </div>

            <div class="step">
                <h2>Any suggestions? ✍️</h2>
                <p class="subtitle">We value your thoughts.</p>

                <textarea name="comments" rows="5" placeholder="Tell us more..."></textarea>

                <div class="btn-footer">
                    <button type="button" class="btn btn-outline" onclick="changeStep(-1)">Back</button>
                    <button type="submit" class="btn btn-primary">Submit Feedback</button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll('.step');
        const progressBar = document.getElementById('progress-bar');

        function updateProgress() {
            const percent = ((currentStep + 1) / steps.length) * 100;
            progressBar.style.width = percent + '%';
        }

        function changeStep(n) {
            steps[currentStep].classList.remove('active');
            currentStep += n;
            steps[currentStep].classList.add('active');
            updateProgress();
        }

        function setNPS(score, el) {
            document.getElementById('nps_score').value = score;
            document.querySelectorAll('.nps-btn').forEach(b => b.classList.remove('active'));
            el.classList.add('active');

            const emoji = document.getElementById('nps-emoji');
            if (score <= 6) emoji.innerText = "☹️";
            else if (score <= 8) emoji.innerText = "😐";
            else emoji.innerText = "🤩";
        }

        function validateStep(index) {
            if (index === 0) {
                const name = document.getElementById('name');
                const phone = document.getElementById('phone');
                let valid = true;

                if (name.value.trim() === "") {
                    name.classList.add('invalid');
                    valid = false;
                } else {
                    name.classList.remove('invalid');
                }

                if (phone.value.length !== 10) {
                    phone.classList.add('invalid');
                    document.getElementById('phone-error').style.display = 'block';
                    valid = false;
                } else {
                    phone.classList.remove('invalid');
                    document.getElementById('phone-error').style.display = 'none';
                }
                if (valid) changeStep(1);
            } else if (index === 1) {
                if (!document.getElementById('nps_score').value) alert("Please select a score!");
                else changeStep(1);
            } else if (index === 2) {
                if (!document.querySelector('input[name="delivery_rating"]:checked')) alert("Please select a rating!");
                else changeStep(1);
            }
        }

        document.getElementById('phone').oninput = function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        };
    </script>

</body>

</html>
