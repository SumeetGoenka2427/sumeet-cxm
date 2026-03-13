<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection surveyForm">
        @include('layouts.survey-nav-header')
        <div class="d-flex">
            <ul class="navtabs">
                <li class="tabitem">
                    <a class="{{ request()->routeIs('whatsapp-channel') ? 'active' : '' }}"
                        href="{{ route('whatsapp-channel') }}">Whatsapp</a>
                </li>
                <li class="tabitem">
                    <a class="{{ request()->routeIs('email-channel') ? 'active' : '' }}"
                        href="{{ route('email-channel') }}">Email Channel</a>
                </li>
                <li class="tabitem">
                    <a class="{{ request()->routeIs('transaction') ? 'active' : '' }}"
                        href="{{ route('transaction') }}">Transaction</a>
                </li>
            </ul>
        </div>
        <div class="d-sm-flex align-items-center justify-content-between gap-2">
            <div class=" mb-3">
                <h2 class="fs-5 mb-0">Email Channel Settings</h2>
                <p class="mb-0 fs-8">Configure your email provider, sender identity, templates, and delivery behavior.
                </p>
            </div>
            <button type="button" class="btn orangeBtn p-2 text-nowrap min-w-fit mb-3">Save Configuration</button>
        </div>
        <div class="cardBox mb-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h5 class="fs-6 fw-semibold text-capitalize mb-0">Email Provider Settings</h5>
                    <small class="text-muted">
                        Connect your email service provider to enable survey email delivery.
                    </small>
                </div>
                <span class="badge-resolved">Connected</span>
            </div>
            <div class="row px-md-1">
                <div class="col-md-6 px-md-2 mb-3">
                    <label class="form-label">Provider</label>
                    <select class="form-select">
                        <option>SendGrid</option>
                        <option>Amazon SES</option>
                        <option>Mailgun</option>
                    </select>
                </div>
                <div class="col-md-6 px-md-2 mb-3">
                    <label class="form-label">Provider API Key</label>
                    <div class="position-relative mb-1">
                        <input type="password" class="form-control mb-0" value="************************">
                        <div class="d-flex align-items-center copyBtn gap-2">
                            <button class=""><i class="bi bi-eye text-body-tertiary me-1"></i></button>
                            <button class=""><i class="bi bi-copy text-body-tertiary"></i></button>
                        </div>
                    </div>
                    <div class="text-success fs-8">
                        <i class="bi bi-check-circle"></i>
                        API Key is valid and active.
                    </div>
                </div>
                <div class="col-md-6 px-md-2 mb-3">
                    <label class="form-label">Sending Domain</label>
                    <input class="form-control" value="surveys.acmecorp.com">
                </div>

                <div class="col-md-6 px-md-2 mb-3">
                    <label class="form-label">Region</label>
                    <select class="form-select">
                        <option>US East (N. Virginia)</option>
                        <option>US West</option>
                        <option>Europe</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Sender Identity</h5>
                <small class="text-muted">
                    Define how emails appear in the recipient's inbox.
                </small>
            </div>
            <div class="row px-md-1">
                <div class="col-md-6 px-md-2 mb-3">
                    <label class="form-label">From Name</label>
                    <input class="form-control mb-1" value="Acme Survey Team">
                    <div class="fs-8 text-body-tertiary">
                        The name displayed in the recipient's inbox.
                    </div>
                </div>
                <div class="col-md-6 px-md-2 mb-3">
                    <label class="form-label">From Address</label>
                    <input class="form-control mb-1" value="feedback@surveys.acmecorp.com">
                    <div class="fs-8 text-body-tertiary">
                        Must match your verified sending domain.
                    </div>
                </div>
                <div class="col-md-12 px-md-2 mb-3">
                    <label class="form-label">Reply-To Address (Optional)</label>
                    <input class="form-control mb-1" value="support@acmecorp.com">
                    <div class="fs-8 text-body-tertiary">
                        Where recipient replies will be sent. Leave blank to use From Address.
                    </div>
                </div>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Email Template Content</h5>
                <small class="text-muted">
                    Customize the subject line and footer for your survey emails.
                </small>
            </div>
            <div class="mb-3">
                <label class="form-label">Subject Template</label>
                <div class="position-relative">
                    <input type="text" class="form-control pe-5" value="We’d love your feedback,  customer_name !">
                    <button class="copyBtn">
                        <i class="bi bi-plus"></i> Insert Placeholder
                    </button>
                </div>
            </div>
            <div class="mb-3">

                <label class="form-label">Default Email Footer / Signature</label>
                <textarea class="form-control"></textarea>
            </div>
        </div>
        <div class="cardBox mb-3">
            <div class="mb-3">
                <h5 class="fs-6 fw-semibold text-capitalize mb-0">Delivery Strategy</h5>
                <small class="text-muted">
                    Control when and how fast your emails are sent.
                </small>
            </div>
            <div class="settingRow">
                <div>
                    <div class="settingTitle">Link Validity Period</div>
                    <div class="settingDesc">
                        How long survey links remain active after sending.
                    </div>
                </div>
                <select class="form-select w-25">
                    <option value="">12 hours</option>
                    <option value="">24 hours</option>
                    <option value="">48 hours</option>
                </select>
            </div>
            <div class="settingRow">
                <div>
                    <div class="settingTitle">Quiet Hours Protection</div>
                    <div class="settingDesc">
                        Pause sending between 10PM – 8AM in recipient timezone.
                    </div>
                </div>
                <div>
                    <input class="form-check-input d-none" type="checkbox" id="flipCheck1">
                    <label for="flipCheck1" class="toggleSwitch"></label>
                </div>
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between mb-1">
                    <div>
                        <div class="settingTitle">Send Throttling</div>
                        <div class="settingDesc">Limit the number of emails sent per second.</div>
                    </div>
                    <div class="sliderValue">
                        50 messages / sec
                    </div>
                </div>
                <input type="range" class="form-range border-0 p-0 shadow-none mb-0 h-auto" min="1"
                    max="100" value="50">
                <div class="settingDesc d-flex justify-content-between align-items-center">
                    <span>1 msg/sec</span>
                    <span>100 msg/sec</span>
                </div>
            </div>
            <div class="settingRow">
                <div>
                    <div class="settingTitle">Retry Attempts</div>
                    <div class="settingDesc">
                        Number of retries if delivery fails initially.
                    </div>
                </div>
                <input type="number" class="form-control" value="3" style="width:120px;">
            </div>
        </div>
        <div class="cardBox mb-3 d-flex align-items-center justify-content-between">
            <div class="text-muted">
                <i class="bi bi-clock"></i> Last saved: Today at 2:45 PM
            </div>
            <div>
                <button class="btn btn-outline-secondary fs-8 me-2 py-2 rounded-2">
                    Discard Changes
                </button>
                <button class="btn orangeBtn fs-8 py-2 rounded-2">
                    Save Configuration
                </button>
            </div>
        </div>
    </div>
</div>
