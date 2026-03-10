<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection ">
        @include('layouts.survey-nav-header')
        <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="fs-5 mb-0">SMS Channel Settings</h2>
                <p class="mb-0 fs-8">Configure how SMS surveys are delivered and manage sender identity and provider
                    credentials.</p>
            </div>
            <span class="badge-resolved"><i class="bi bi-circle-fill me-1"
                    style="font-size: 7px;display:inline-block;vertical-align: middle"></i> Connected</span>
        </div>


        <div class="row px-lg-1">

            <!-- LEFT SIDE -->

            <div class="col-lg-8 px-lg-2">

                <div class="cardBox mb-3">

                    <div class="mb-3 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">SMS Provider Configuration</h5>
                            <small class="text-muted">Connect your SMS gateway provider</small>
                        </div>

                        <span class="badge-purple">Required</span>

                    </div>

                    <div class="surveyForm">

                        <div class="mb-3">

                            <label class="form-label">SMS Provider</label>

                            <select class="form-select">
                                <option>Twilio</option>
                                <option>MSG91</option>
                                <option>TextLocal</option>
                            </select>

                            <div class="form-text text-body-tertiary">
                                <i class="bi bi-info-circle"></i>
                                Choose the SMS gateway provider you have an active account with.
                            </div>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">Provider API Key</label>

                            <div class="input-group flex-nowrap">

                                <input type="password" class="form-control" value="••••••••••••••••••••••••••">

                                <span class="input-group-text">
                                    <i class="bi bi-eye"></i>
                                </span>

                            </div>

                            <div class="form-text text-body-tertiary">
                                <i class="bi bi-lock"></i>
                                Your API key is encrypted and stored securely. Never share it publicly.
                            </div>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Route
                                <i class="bi bi-question-circle text-muted"></i>
                            </label>

                            <select class="form-select">
                                <option>Transactional</option>
                                <option>Promotional</option>
                            </select>

                            <div class="form-text text-body-tertiary">
                                Select the route based on the message type required by your SMS provider.
                            </div>

                        </div>

                    </div>

                </div>

                <div class="cardBox mb-3">

                    <!-- Header -->

                    <div class="d-flex justify-content-between align-items-center mb-3">



                        <div class="">
                            <h5 class="fs-6 fw-semibold text-capitalize mb-0">Sender Identity</h5>
                            <small class="text-muted">DLT registration and sender configuration</small>
                        </div>


                        <span class="badge-progress">
                            <i class="bi bi-exclamation-triangle"></i> India DLT Required
                        </span>

                    </div>

                    <!-- Body -->

                    <div class="surveyForm">

                        <!-- Sender ID -->

                        <div class="mb-3">

                            <label class="form-label">
                                Sender ID <i class="bi bi-question-circle text-muted"></i>
                            </label>

                            <div class="position-relative">
                                <input type="text" class="form-control pe-5 mb-0" value="SRFLOW">
                                <span class="charCount">6 / 6</span>
                            </div>

                            <div class="text-body-tertiary mt-1 fs-8">
                                Max 6 characters for India. Must match your DLT-registered sender ID exactly.
                            </div>

                        </div>


                        <div class="row">

                            <!-- DLT Entity ID -->

                            <div class="col-md-6 mb-2">

                                <label class="form-label">
                                    DLT Entity ID <i class="bi bi-question-circle text-muted"></i>
                                </label>

                                <input type="text" class="form-control" value="1101XXXXXXXXXX">

                            </div>


                            <!-- DLT Template ID -->

                            <div class="col-md-6 mb-2">

                                <label class="form-label">
                                    DLT Template ID <i class="bi bi-question-circle text-muted"></i>
                                </label>

                                <input type="text" class="form-control" value="1107XXXXXXXXXXXX">

                            </div>

                        </div>


                        <!-- Warning Alert -->

                        <div class="alert-dlt">

                            <i class="bi bi-info-circle text-warning"></i>

                            <div>
                                DLT registration is required for sending SMS in India to prevent spam and ensure
                                compliance.
                                Register at the TRAI-mandated DLT portal of your telecom operator.
                            </div>

                        </div>

                    </div>

                </div>

                <div class="cardBox mb-3">
                    <div class="mb-3">
                        <h5 class="fs-6 fw-semibold text-capitalize mb-0">Default Message Template</h5>
                        <small class="text-muted">Personalize your survey invitation message</small>
                    </div>
                    <div class="d-flex justify-content-between mb-2">

                        <small class="text-uppercase text-muted">Personalization Tags</small>
                        <small class="text-body-tertiary">Click to insert</small>

                    </div>
                    <div class="mb-3">

                        <button class="tagBtn"><i class="bi bi-person"></i> name </button>
                        <button class="tagBtn"><i class="bi bi-link"></i> survey_link </button>
                        <button class="tagBtn"><i class="bi bi-calendar"></i> expiry_date </button>
                        <button class="tagBtn"><i class="bi bi-ticket"></i> coupon_code </button>

                    </div>
                    <textarea class="form-control editorBox mb-2">Hi  name , we value your feedback! Please complete our quick survey:  survey_link . Reply STOP to opt out.
                        </textarea>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="char-info">
                            <strong>110</strong> / 160 characters &nbsp;&nbsp; 1 SMS segment
                        </div>
                        <div style="width:120px;">
                            <div class="progress">
                                <div class="progress-bar bg-orange" style="width:70%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="preview-box">

                        <small class="text-uppercase text-muted">
                            <i class="bi bi-phone"></i> Message Preview
                        </small>

                        <div class="mt-3">

                            <div class="sms-bubble">
                                Hi John, we value your feedback! Please complete our quick survey:
                                <br><br>
                                https://srflow.io/s/abc123
                                Reply STOP to opt out.
                            </div>

                            <div class="sms-time">
                                SRFLOW · Just now
                            </div>

                        </div>

                    </div>
                </div>


            </div>


            <!-- RIGHT SIDE -->

            <div class="col-lg-4 px-lg-2">

                <div class="cardBox mb-3">

                    <div class="mb-3">


                        <h6 class="fs-6 fw-semibold text-capitalize mb-0">Quick Compliance Tips</h6>
                        <small class="text-muted">Best practices for SMS delivery</small>

                    </div>

                    <div class="card-body">

                        <div class="tipItem">
                            <div class="checkIcon">
                                <i class="bi bi-check"></i>
                            </div>
                            <div>Sender ID must match your DLT registration exactly.</div>
                        </div>

                        <div class="tipItem">
                            <div class="checkIcon">
                                <i class="bi bi-check"></i>
                            </div>
                            <div>Template must be pre-approved on the DLT portal before use.</div>
                        </div>

                        <div class="tipItem">
                            <div class="checkIcon">
                                <i class="bi bi-check"></i>
                            </div>
                            <div>Always include an opt-out instruction like <b>Reply STOP</b>.</div>
                        </div>

                        <div class="tipItem">
                            <div class="checkIcon">
                                <i class="bi bi-check"></i>
                            </div>
                            <div>Avoid sending messages during quiet hours (9 PM – 9 AM).</div>
                        </div>

                        <div class="tipItem">
                            <div class="warningIcon">
                                <i class="bi bi-exclamation-triangle"></i>
                            </div>
                            <div>Promotional messages are restricted on national holidays.</div>
                        </div>
                        <div class="text-center">
                            <a href="#" class="text-orange d-inline-flex align-items-center gap-1">
                                <i class="bi bi-box-arrow-up-right"></i>
                                View full compliance guide
                            </a>

                        </div>
                    </div>
                </div>


                <!-- Provider Status -->

                <div class="cardBox mb-3 providerStatus">

                    <h6 class="fs-6 fw-semibold text-capitalize mb-3">Provider Status</h6>


                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">API Connection</span>
                        <span class="text-success">
                            <span class="status-dot"></span>Active
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">DLT Verification</span>
                        <span class="text-success">
                            <span class="status-dot"></span>Verified
                        </span>
                    </div>

                    <div class="mb-2">
                        <span class="text-muted">Monthly SMS Used</span>
                        <span class="float-end fw-semibold">8,240 / 25,000</span>
                    </div>

                    <div class="progress mb-2">
                        <div class="progress-bar bg-primary" style="width:33%"></div>
                    </div>

                    <small class="text-muted">
                        16,760 messages remaining this month
                    </small>


                </div>

            </div>
        </div>

    </div>
</div>
