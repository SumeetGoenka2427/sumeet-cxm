<!DOCTYPE html>
<html>

<head>
    <title>Delivery Feedback</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f7fa;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .btn {
            padding: 10px 20px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .nps button {
            width: 42px;
            height: 42px;
            margin: 4px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
        }

        .nps button.active {
            background: #007bff;
            color: #fff;
        }

        textarea {
            width: 100%;
            min-height: 90px;
        }

        .nps button.red {
            background: #ef4444;
            color: #fff;
            border-color: #ef4444;
        }

        .nps button.yellow {
            background: #facc15;
            color: #000;
            border-color: #facc15;
        }

        .nps button.green {
            background: #22c55e;
            color: #fff;
            border-color: #22c55e;
        }

        .nps button.active {
            box-shadow: 0 0 0 2px #00000020;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Delivery Feedback Survey</h2>

        @if (session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('delivery.survey.store') }}">
            @csrf

            <div class="step active">
                <h3>Your Details</h3>
                <label>Name</label>
                <input type="text" name="customer_name" required>

                <label>Phone</label>
                <input type="text" name="customer_phone" id="customer_phone" maxlength="10"
                    placeholder="Enter phone number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                <small id="phoneError" style="color:red;display:none;">
                    Please enter a valid phone number
                </small>


                <br><br>
                <button type="button" class="btn" onclick="nextStep()">Next</button>
            </div>

            <div class="step">
                <h3>How likely are you to recommend our delivery?</h3>
                <p>0 = Not likely, 10 = Extremely likely</p>

                <div class="nps">
                    @for ($i = 0; $i <= 10; $i++)
                        <button type="button"
                            onclick="selectNPS({{ $i }}, this)">{{ $i }}</button>
                    @endfor
                </div>

                <input type="hidden" name="nps_score" id="nps_score">

                <br>
                <button type="button" class="btn" onclick="nextStep()">Next</button>
            </div>

            <div class="step">
                <h3>Delivery Experience</h3>

                <label><input type="radio" name="delivery_rating" value="Excellent" required> Excellent</label><br>
                <label><input type="radio" name="delivery_rating" value="Good"> Good</label><br>
                <label><input type="radio" name="delivery_rating" value="Average"> Average</label><br>
                <label><input type="radio" name="delivery_rating" value="Poor"> Poor</label>

                <br><br>
                <button type="button" class="btn" onclick="nextStep()">Next</button>
            </div>

            <div class="step">
                <h3>Additional Comments</h3>
                <textarea name="comments" placeholder="Tell us more..."></textarea>

                <br><br>
                <button type="submit" class="btn">Submit Feedback</button>
            </div>

        </form>
    </div>

    <script>
        document.querySelectorAll('.nps button').forEach(btn => {
            const score = parseInt(btn.innerText);

            if (score <= 6) {
                btn.style.borderColor = '#ef4444';
            } else if (score <= 8) {
                btn.style.borderColor = '#facc15';
            } else {
                btn.style.borderColor = '#22c55e';
            }
        });
    </script>

    <script>
        function selectNPS(score, el) {
            document.getElementById('nps_score').value = score;

            document.querySelectorAll('.nps button').forEach(b => {
                b.classList.remove('active', 'red', 'yellow', 'green');
            });

            let colorClass = '';

            if (score <= 6) {
                colorClass = 'red';
            } else if (score <= 8) {
                colorClass = 'yellow';
            } else {
                colorClass = 'green';
            }

            el.classList.add('active', colorClass);
        }
    </script>


    <script>
        let currentStep = 0;
        const steps = document.querySelectorAll('.step');

        function nextStep() {

            /* STEP 1 VALIDATION */
            if (currentStep === 0) {
                const phone = document.getElementById('customer_phone').value;
                const phoneError = document.getElementById('phoneError');

                if (phone.length < 8 || phone.length > 15) {
                    phoneError.style.display = 'block';
                    return;
                } else {
                    phoneError.style.display = 'none';
                }
            }

            /* STEP 2 VALIDATION */
            if (currentStep === 1) {
                if (!document.getElementById('nps_score').value) {
                    alert('Please select an NPS score');
                    return;
                }
            }

            /* STEP 3 VALIDATION */
            if (currentStep === 2) {
                if (!document.querySelector('input[name="delivery_rating"]:checked')) {
                    alert('Please select delivery experience');
                    return;
                }
            }

            if (currentStep < steps.length - 1) {
                steps[currentStep].classList.remove('active');
                currentStep++;
                steps[currentStep].classList.add('active');
            }
        }
    </script>


</body>

</html>
