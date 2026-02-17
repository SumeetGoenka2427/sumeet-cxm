<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CSAT Rating UI</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('demo-survey/css/style.css') }}" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7fa;
        }

        .survey-step {
            display: none;
        }

        .survey-step.active {
            display: block;
        }

        /* Professional Box */
        .survey-box {
            max-width: 700px;
            margin: auto;
            background: #ffffff;
            border-radius: 12px;
            padding: 35px 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .survey-title {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .survey-subtitle {
            font-size: 14px;
            color: #6c757d;
            margin-bottom: 25px;
        }

        .btn-group-footer {
            margin-top: 30px;
            text-align: right;
        }

        .thank-you-box {
            text-align: center;
            padding: 60px 20px;
        }

        .thank-you-box h3 {
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container mt-5 mb-5">
        <div class="survey-box p-3">
            <div class="nps5Rating6">

                <!-- STEP 1 -->
                <div class="survey-step active" id="step-1">
                    {{-- <h5 class="survey-title">Customer Satisfaction Survey</h5> --}}
                    <p class="survey-subtitle">
                        Please take a moment to share your experience with us.
                    </p>

                    <p>
                        <strong>
                            How satisfied are you with the resolution provided by our team on your recent claim
                            rejection?
                        </strong><br>
                        Kindly rate us between <strong>1 to 5</strong>
                    </p>

                    <div class="survey_Content">
                        <ul class="ratingList">

                            <li class="countNumber">
                                <input type="radio" name="rating" id="rate1" value="1">
                                <label for="rate1">
                                    <img src="{{ asset('demo-survey/images/terrible-img5.svg') }}" width="40">
                                </label>
                                <div class="number">
                                    <h6>Unsatisfied</h6>
                                </div>
                            </li>

                            <li class="countNumber">
                                <input type="radio" name="rating" id="rate2" value="2">
                                <label for="rate2">
                                    <img src="{{ asset('demo-survey/images/bad-img5.svg') }}" width="40">
                                </label>
                            </li>

                            <li class="countNumber">
                                <input type="radio" name="rating" id="rate3" value="3">
                                <label for="rate3">
                                    <img src="{{ asset('demo-survey/images/okay-img5.svg') }}" width="40">
                                </label>
                            </li>

                            <li class="countNumber">
                                <input type="radio" name="rating" id="rate4" value="4">
                                <label for="rate4">
                                    <img src="{{ asset('demo-survey/images/good-img5.svg') }}" width="40">
                                </label>
                            </li>

                            <li class="countNumber">
                                <input type="radio" name="rating" id="rate5" value="5">
                                <label for="rate5">
                                    <img src="{{ asset('demo-survey/images/great-img5.svg') }}" width="40">
                                </label>
                                <div class="number">
                                    <h6>Satisfied</h6>
                                </div>
                            </li>

                        </ul>
                    </div>

                    <div class="btn-group-footer text-center">
                        <button class="btn btn-primary px-4" id="next-1" disabled>Next</button>
                    </div>
                </div>

                <!-- STEP 2 -->
                <div class="survey-step text-start" id="step-2">
                    <p>
                        <strong>Choose the most relevant option based on your experience:</strong>
                    </p>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="reason" id="rA">
                        <label class="form-check-label" for="rA">
                            Difficulty in understanding the issue / miscommunication
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="reason" id="rB">
                        <label class="form-check-label" for="rB">
                            Incorrect information provided
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="reason" id="rC">
                        <label class="form-check-label" for="rC">
                            Irrelevant response for claim rejection
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="reason" id="rD">
                        <label class="form-check-label" for="rD">
                            Agent was not professional
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="reason" id="rE">
                        <label class="form-check-label" for="rE">
                            Higher TAT for claim decision
                        </label>
                    </div>

                    <div class="btn-group-footer text-center">
                        <button class="btn btn-primary px-4" id="next-2" disabled>Next</button>
                    </div>
                </div>

                <!-- STEP 3 -->
                <div class="survey-step" id="step-3">
                    <label class="form-label">
                        <strong>Any other feedback you would like to share with us?</strong>
                    </label>

                    <textarea class="form-control" rows="4" placeholder="Type your feedback here..."></textarea>

                    <div class="btn-group-footer text-center">
                        <button class="btn btn-success px-4" id="submitBtn">Submit</button>
                    </div>
                </div>

                <!-- THANK YOU -->
                <div class="survey-step" id="step-4">
                    <div class="thank-you-box">
                        <h3>Thank You 😊</h3>
                        <p class="mt-3">
                            We appreciate you taking the time to share your feedback.
                        </p>
                        <p class="text-muted">
                            Your response has been successfully submitted.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        const steps = document.querySelectorAll('.survey-step');

        const showStep = (i) => {
            steps.forEach(step => step.classList.remove('active'));
            steps[i].classList.add('active');
        };

        document.querySelectorAll('input[name="rating"]').forEach(el => {
            el.addEventListener('change', () => {
                document.getElementById('next-1').disabled = false;
            });
        });

        document.querySelectorAll('input[name="reason"]').forEach(el => {
            el.addEventListener('change', () => {
                document.getElementById('next-2').disabled = false;
            });
        });

        document.getElementById('next-1').onclick = () => showStep(1);
        document.getElementById('next-2').onclick = () => showStep(2);
        document.getElementById('submitBtn').onclick = () => showStep(3);
    </script>

</body>

</html>
