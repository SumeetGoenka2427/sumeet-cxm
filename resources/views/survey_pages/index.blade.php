@extends('survey_pages.app')

@section('content')
    <div class="mainBg" style="background-image: url('{{ asset('survey/images/bg-login.png') }}');">
        <div class="container">
            <div class="sectionMain">
                <div class="text-center mb-5">
                    <img src="{{ asset('survey/images/Birla-opus-logo.png') }}" width="165" class="logoHeader">
                </div>

                <form class="formFill page_1_form" action="{{ route('survey.start') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="tel" pattern="^(\+91[\-\s]?)?[0]?(91)?[789]\d{9}$" name="mobile"
                            class="form-control phone_input" placeholder="Enter mobile number" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Profile of the customer</label>
                        <input type="text" id="profileText" class="form-control selectDesn" placeholder="Select Profile"
                            data-bs-target="#selctProfile" data-bs-toggle="modal" readonly>
                        <input type="hidden" name="profile" id="profileValue" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Purpose of visit</label>
                        <input type="text" id="purposeText" class="form-control selectDesn"
                            placeholder="Select Purpose of visit" data-bs-target="#perposeVisit" data-bs-toggle="modal"
                            readonly required>
                        <input type="hidden" name="purpose" id="purposeValue" required>
                    </div>

                    <div class="pt-3">
                        <button type="submit" class="btn btn-primary w-100 start_survey_cta">Start Survey</button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="selctProfile">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h1 class="modal-title fs-6">Select Profile</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="selectRadio mx-4">
                        <li><input type="radio" name="radio" id="profileSlect1"><label
                                for="profileSlect1"><span>Consumer</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect2"><label
                                for="profileSlect2"><span>Contractor</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect3"><label
                                for="profileSlect3"><span>Painter</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect5"><label
                                for="profileSlect5"><span>Architecture</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect6"><label
                                for="profileSlect6"><span>Interior Designer</span></label></li>
                        <li><input type="radio" name="radio" id="profileSlect7"><label
                                for="profileSlect7"><span>Builder</span></label></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="perposeVisit">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h1 class="modal-title fs-6">Purpose of visit</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <ul class="selectRadio mx-4" id="purposeOptions">
                        <!-- Consumer only -->
                        <li class="consumer-only"><input type="radio" name="visitPurpose" id="purpose1"><label
                                for="purpose1"><span>Purchase planned immediately</span></label></li>
                        <li class="consumer-only"><input type="radio" name="visitPurpose" id="purpose2"><label
                                for="purpose2"><span>Purchase later</span></label></li>
                        <li class="consumer-only"><input type="radio" name="visitPurpose" id="purpose3"><label
                                for="purpose3"><span>Store Walkthrough</span></label></li>

                        <!-- Non-consumer -->
                        <li class="non-consumer"><input type="radio" name="visitPurpose" id="purpose4"><label
                                for="purpose4"><span>Purchase planned immediately</span></label></li>
                        <li class="non-consumer"><input type="radio" name="visitPurpose" id="purpose5"><label
                                for="purpose5"><span>Purchase later</span></label></li>
                        <li class="non-consumer"><input type="radio" name="visitPurpose" id="purpose6"><label
                                for="purpose6"><span>Store Walkthrough</span></label></li>
                        <li class="non-consumer"><input type="radio" name="visitPurpose" id="purpose7"><label
                                for="purpose7"><span>Client Consultation</span></label></li>
                        <li class="non-consumer"><input type="radio" name="visitPurpose" id="purpose8"><label
                                for="purpose8"><span>Work Independent</span></label></li>
                    </ul>

                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            let selectedProfile = "";

            $('#selctProfile input[type="radio"]').on('change', function() {
                selectedProfile = $(this).next('label').text().trim();

                $('#selctProfile').modal('hide');
                $('#perposeVisit').modal('show');

                if (selectedProfile === 'Consumer') {
                    $('.consumer-only').show();
                    $('.non-consumer').hide();
                } else {
                    $('.consumer-only').hide();
                    $('.non-consumer').show();
                }
            });
        });
    </script>

    <script>
        document.querySelectorAll('#selctProfile input[type="radio"]').forEach((input) => {
            input.addEventListener('change', function() {
                const label = this.nextElementSibling.textContent.trim();
                document.getElementById('profileText').value = label;
                document.getElementById('profileValue').value = label;
                const modal = bootstrap.Modal.getInstance(document.getElementById('selctProfile'));
                modal.hide();
            });
        });

        document.querySelectorAll('#perposeVisit input[type="radio"]').forEach((input) => {
            input.addEventListener('change', function() {
                const label = this.nextElementSibling.textContent.trim();
                document.getElementById('purposeText').value = label;
                document.getElementById('purposeValue').value = label;
                const modal = bootstrap.Modal.getInstance(document.getElementById('perposeVisit'));
                modal.hide();
            });
        });
        $(function() {
            $('.start_survey_cta').click(function(e) {
                e.preventDefault();
                let breakStop = false;

                let phone = $('.phone_input').val();
                let regex = /^(\+91[\-\s]?)?[0]?(91)?[789]\d{9}$/;
                if (!regex.test(phone)) {
                    $('.phone_input').focus();
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please enter the correct phone number.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    breakStop = true;
                } else if ($('#profileValue').val() == "") {
                    $('#selctProfile').modal('show');
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please choose Profile.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    breakStop = true;
                } else if ($('#purposeValue').val() == "") {
                    $('#perposeVisit').modal('show');
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please choose Purpose of visit.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    breakStop = true;
                }

                if (!breakStop) {
                    $('.page_1_form').submit();
                }
            });
        });
    </script>
@endsection
