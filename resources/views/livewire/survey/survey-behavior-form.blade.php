<div class="dashboardMain mainSection bg-light pb-4 ps-3">
    <div class="container">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <form wire:submit.prevent="save" class="surveyForm">
            {{-- Captions --}}
            <div class="cardBox mb-3">
                <h5 class="fs-6 fw-semibold mb-3">Captions & Language</h5>
                <div class="row ">
                    <div class="col-md-4">
                        <label class="form-label">Caption</label>
                        <input type="text" wire:model="caption" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Sub Caption</label>
                        <input type="text" wire:model="sub_caption" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Language</label>
                        <select wire:model="language" class="form-select">
                            <option value="">Select Language</option>
                            <option>English</option>
                            <option>Hindi</option>
                            <option>Bengali</option>
                            <option>Telugu</option>
                            <option>Marathi</option>
                            <option>Tamil</option>
                            <option>Gujarati</option>
                            <option>Urdu</option>
                            <option>Kannada</option>
                            <option>Odia</option>
                            <option>Malayalam</option>
                            <option>Punjabi</option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- Navigation --}}
            <div class="row  px-md-1">
                <div class="col-lg-6 mb-3 px-md-2">
                    <div class="cardBox h-100">
                        <h5 class="fs-6 fw-semibold mb-3">Navigation & Incomplete Surveys</h5>
                        <div class="mb-3">
                            <label class="form-label">Incomplete Survey Action</label>
                            <select wire:model="incomplete_action" class="form-select">
                                <option value="save_progress">Save Progress</option>
                                <option value="discard">Discard Responses</option>
                                <option value="remind_later">Remind Later</option>
                            </select>
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fs-8 fw-medium">Show Back/Next Buttons</span>
                            <input type="checkbox" class="form-check-input d-none" wire:model="show_back_next_buttons"
                                id="showNav">
                            <label class="form-check-label toggleSwitch" for="showNav"></label>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3 px-md-2">
                    <div class="cardBox">
                        <h5 class="fs-6 fw-semibold mb-3">Survey Validity & Deduplication</h5>
                        <div class="mb-3">
                            <label class="form-label">Survey Validity (Days)</label>
                            <input type="number" wire:model="validity_days" class="form-control" placeholder="e.g. 30">
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="fs-8 fw-medium">Enable Deduplication</span>
                            <input type="checkbox" class="form-check-input d-none" wire:model="dedupe_enabled"
                                id="dedupeCheck">
                            <label class="form-check-label toggleSwitch" for="dedupeCheck"></label>
                        </div>
                        @if ($dedupe_enabled)
                            <label class="form-label mt-2">Deduplication Period (Days)</label>
                            <input type="number" wire:model="dedupe_days" class="form-control" placeholder="e.g. 7">
                        @endif
                    </div>
                </div>
            </div>

            {{-- Messages --}}
            <div class="cardBox mb-3">
                <h5 class="fs-6 fw-semibold mb-3">Messages</h5>
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label">Error - Required</label>
                        <input type="text" wire:model="error_required" class="form-control"
                            placeholder="Required field missing">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Error - Expired</label>
                        <input type="text" wire:model="error_expired" class="form-control"
                            placeholder="Survey expired">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Error - Invalid Survey</label>
                        <input type="text" wire:model="error_invalid" class="form-control"
                            placeholder="Invalid survey link">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Success Message</label>
                        <input type="text" wire:model="success_message" class="form-control"
                            placeholder="Thank you for completing the survey!">
                    </div>
                </div>
            </div>



            {{-- Social Media --}}
            <div class="cstmCheckbox mb-3">
                <input type="checkbox" class="form-check-input d-none" wire:model="social_enabled" wire:change="showSocial"
                    id="socialToggle">
                <label class="form-check-label" for="socialToggle">Enable Social Media Links</label>
            </div>

            @if ($social_enabled)
                <div class="cardBox mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">LinkedIn URL</label>
                            <input type="url" wire:model="linkedin_url" class="form-control"
                                placeholder="https://linkedin.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">YouTube URL</label>
                            <input type="url" wire:model="youtube_url" class="form-control"
                                placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Instagram URL</label>
                            <input type="url" wire:model="instagram_url" class="form-control"
                                placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Google Page URL</label>
                            <input type="url" wire:model="google_page_url" class="form-control"
                                placeholder="https://g.page/...">
                        </div>
                    </div>
                </div>
            @endif

            <div class="text-center">
                <button type="submit" class="btn btn-primary px-4">Save Settings</button>
            </div>
        </form>
    </div>
</div>
