@extends('survey_pages.app')

@section('content')
    <form action="{{ route('store.category') }}" class="page_3_form" method="POST">
        @csrf
        <input type="hidden" name="survey_entry_id" value="{{ $survey_entry_id }}">
        <div class="mainBg" style="background-image: url('{{ asset('survey/images/bg-vector.png') }}');">
            <div class="container">
                <div class="sectionMain">
                    <div class="text-center mb-5">
                        <img src="{{ asset('survey/images/Birla-opus-logo.png') }}" width="165" class="logoHeader">
                    </div>
                    <div class="surveyQuestion">
                        <strong class="mb-3 d-block">We are glad to know that you had a great experience! Please tell us
                            what all you liked?</strong>
                        <div class="selectMain">
                            <label>Select Category (L1)</label>
                            <div class="selectDiv" data-bs-target="#categoryOne" data-bs-toggle="modal" type="button">
                                <ul class="categoryUl" id="selectedCategoryOne">
                                    <li><b>Select Options</b></li>
                                </ul>
                                <input type="hidden" name="category_one" id="categoryOneInput" value="">
                            </div>
                            <label>Store Environment & Accessibility</label>
                            <div class="selectDiv" data-bs-target="#storeAccess" data-bs-toggle="modal" type="button">
                                <ul class="categoryUl" id="selectedStoreAccess">
                                    <li><b>Select Options</b></li>
                                </ul>
                                <input type="hidden" name="store_access" id="storeAccessInput" value="">
                            </div>
                            <div class="row selectMain">
                                <div class="col-md-12 mb-4">
                                    <label>Location Accessibility & Connectivity</label>
                                    <textarea class="form-control mb-1 location_accessibility" name="location_accessibility" rows="3" placeholder="Enter Remarks"
                                        maxlength="40"></textarea>
                                    <b class="d-block text-end opacity-50 fw-medium"><span class="charCount">0</span>/40</b>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label>Exterior & Storefront Appeal</label>
                                    <textarea class="form-control mb-1 exterior_storefront" name="exterior_storefront" rows="3" placeholder="Enter Remarks"
                                        maxlength="40"></textarea>
                                    <b class="d-block text-end opacity-50 fw-medium"><span class="charCount">0</span>/40</b>
                                </div>
                            </div>
                            <label>Customer Service & Consultation Quality</label>
                            <div class="selectDiv" data-bs-target="#serviceCustomer" data-bs-toggle="modal" type="button">
                                <ul class="categoryUl" id="selectedServiceCustomer">
                                    <li><b>Select Options</b></li>
                                </ul>
                                <input type="hidden" name="service_customer" id="serviceCustomerInput" value="">
                            </div>
                            <div class="row selectMain">
                                <div class="col-md-12 mb-4">
                                    <label>Consultation Quality & Expertise</label>
                                    <textarea class="form-control mb-1 consultation_quality" name="consultation_quality" rows="3" placeholder="Enter Remarks"
                                        maxlength="40"></textarea>
                                    <b class="d-block text-end opacity-50 fw-medium"><span class="charCount">0</span>/40</b>
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label>Session Experience & Engagement</label>
                                    <textarea class="form-control mb-1 session_experience" name="session_experience" rows="3" placeholder="Enter Remarks" maxlength="40"></textarea>
                                    <b class="d-block text-end opacity-50 fw-medium"><span class="charCount">0</span>/40</b>
                                </div>
                            </div>
                            <div class="text-center pb-3 pt-2">
                                <button type="submit" class="btn btn-primary save_survey">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modals -->
        <div class="modal fade" id="serviceCustomer">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h1 class="modal-title fs-6">Select Customer Service & Consultation Quality <span class="d-block">(You may select the Maximum 2
                                options as per your experience)</span></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="checkUl">
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="termCheck1" name="service_options[]"
                                        value="Consultation Quality & Expertise">
                                    <label for="termCheck1">Consultation Quality & Expertise</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="termCheck2" name="service_options[]"
                                        value="Session Experience & Engagement">
                                    <label for="termCheck2">Session Experience & Engagement</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="termCheck3" name="service_options[]"
                                        value="Responsiveness & Timeliness">
                                    <label for="termCheck3">Responsiveness & Timeliness</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="termCheck4" name="service_options[]"
                                        value="Staff Presentation & Behaviour">
                                    <label for="termCheck4">Staff Presentation & Behaviour</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="termCheck5" name="service_options[]"
                                        value="Customer Welcome & Hospitality">
                                    <label for="termCheck5">Customer Welcome & Hospitality</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="termCheck6" class="othersCheckbox"
                                        data-target="othersInput1">
                                    <label for="termCheck6">Others (Pls specify)</label>
                                </div>
                                <div id="othersInput1" class="mt-2" style="display: none;">
                                    <input type="text" class="form-control" name="service_options[]"
                                        placeholder="Please specify...">
                                </div>
                            </li>
                        </ul>
                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-primary" onclick="saveServiceCustomerOptions()"
                                data-bs-dismiss="modal">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="categoryOne">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h1 class="modal-title fs-6">Select Category (L1) <span class="d-block">(You may select the
                                Maximum 2
                                options as per your experience)</span></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="checkUl">
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck1" name="category_options[]"
                                        value="Store Environment & Accessibility">
                                    <label for="CategoryCheck1">Store Environment & Accessibility</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck2" name="category_options[]"
                                        value="Product Exploration, selection & Merchandising">
                                    <label for="CategoryCheck2">Product Exploration, selection & Merchandising</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck3" name="category_options[]"
                                        value="Customer Service & Consultation Quality">
                                    <label for="CategoryCheck3">Customer Service & Consultation Quality</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck4" name="category_options[]"
                                        value="Customer Comfort & Convenience">
                                    <label for="CategoryCheck4">Customer Comfort & Convenience <b> (Store facilities &
                                            billing convenience)</b></label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck5" name="category_options[]"
                                        value="Product Pricing & Offers">
                                    <label for="CategoryCheck5">Product Pricing & Offers</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck6" class="othersCheckbox"
                                        data-target="othersInput2">
                                    <label for="CategoryCheck6">Others (Pls specify)</label>
                                </div>
                                <div id="othersInput2" class="mt-2" style="display: none;">
                                    <input type="text" class="form-control" name="category_options[]"
                                        placeholder="Please specify...">
                                </div>
                            </li>
                        </ul>
                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-primary" onclick="saveCategoryOneOptions()"
                                data-bs-dismiss="modal">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="storeAccess">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <h1 class="modal-title fs-6">Select Store Environment & Accessibility <span class="d-block">(You may select the Maximum 2
                                options as per your experience)</span></h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <ul class="checkUl">
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck01" name="store_options[]"
                                        value="Location Accessibility & Connectivity">
                                    <label for="CategoryCheck01">Location Accessibility & Connectivity</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck02" name="store_options[]"
                                        value="Exterior & Storefront Appeal">
                                    <label for="CategoryCheck02">Exterior & Storefront Appeal</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck03" name="store_options[]"
                                        value="Interior Design & Layout">
                                    <label for="CategoryCheck03">Interior Design & Layout <b> (furniture design, store
                                            layout, info displays etc)</b></label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck04" name="store_options[]"
                                        value="Sensory & Environmental Comfort">
                                    <label for="CategoryCheck04">Sensory & Environmental Comfort <b> (Lighting,
                                            ventilation, temperature, sound etc)</b></label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck05" name="store_options[]"
                                        value="Overall Ambience & Experience">
                                    <label for="CategoryCheck05">Overall Ambience & Experience</label>
                                </div>
                            </li>
                            <li>
                                <div class="cstmCheckbox">
                                    <input type="checkbox" id="CategoryCheck06" class="othersCheckbox" name="store_options[]"
                                        data-target="othersInput3">
                                    <label for="CategoryCheck06">Others (Pls specify)</label>
                                </div>
                                <div id="othersInput3" class="mt-2" style="display: none;">
                                    <input type="text" class="form-control" name="store_options[]"
                                        placeholder="Please specify...">
                                </div>
                            </li>
                        </ul>
                        <div class="text-center mt-5">
                            <button type="button" class="btn btn-primary" onclick="saveStoreAccessOptions()"
                                data-bs-dismiss="modal">Save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        $(function(){
            // validation check
            $('.save_survey').click(function(e){
                e.preventDefault();
                let breakStop = false;
    
                if($('#categoryOneInput').val() == ""){
                    $('#categoryOne').modal('show');
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please choose the Category(L1).',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    breakStop = true;
                } else if($('#storeAccessInput').val() == ""){
                    $('#storeAccess').modal('show');
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please choose Store Environment & Accessibility',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    breakStop = true;
                } else if($('.location_accessibility').val() == ""){
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please enter Location Accessibility',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    $('.location_accessibility').focus();
                    breakStop = true;
                } else if($('.exterior_storefront').val() == ""){
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please enter Exterior Storefront',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    $('.exterior_storefront').focus();
                    breakStop = true;
                } else if($('#serviceCustomerInput').val() == ""){
                    $('#serviceCustomer').modal('show');
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please choose Customer Service & Consultation Quality',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    breakStop = true; 
                }  else if($('.consultation_quality').val() == ""){
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please enter Environment & Accessibility',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    $('.consultation_quality').focus();
                    breakStop = true;
                }  else if($('.session_experience').val() == ""){
                    $.toast({
                        heading: 'Validation Failed.',
                        text: 'Please enter some text for Session Experience & Engagement',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                    $('.session_experience').focus();
                    breakStop = true;
                }
                if(!breakStop){
                    $('.page_3_form').submit();
                }
            });
        });

        document.querySelectorAll('input[type="checkbox"][name^="service_options"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                let checked = document.querySelectorAll(
                    'input[type="checkbox"][name^="service_options"]:checked').length;
                if (checked > 2) {
                    this.checked = false;
                    $.toast({
                        heading: 'Warning.',
                        text: 'You can select maximum 2 options.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                }
            });
        });

        document.querySelectorAll('input[type="checkbox"][name^="category_options"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                let checked = document.querySelectorAll(
                    'input[type="checkbox"][name^="category_options"]:checked').length;
                if (checked > 2) {
                    this.checked = false;
                    $.toast({
                        heading: 'Warning.',
                        text: 'You can select maximum 2 options.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                }
            });
        });

        document.querySelectorAll('input[type="checkbox"][name^="store_options"]').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                let checked = document.querySelectorAll(
                    'input[type="checkbox"][name^="store_options"]:checked').length;
                if (checked > 2) {
                    this.checked = false;
                    $.toast({
                        heading: 'Warning.',
                        text: 'You can select maximum 2 options.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                }
            });
        });

        function saveServiceCustomerOptions() {
            let selectedOptions = [];
            const assetPath = "{{ asset('survey/images/cross-icon.svg') }}";

            document.querySelectorAll('input[type="checkbox"][name^="service_options"]:checked').forEach(checkbox => {
                selectedOptions.push(checkbox.value);
            });

            if (selectedOptions.length > 2) {
                $.toast({
                        heading: 'Warning.',
                        text: 'You can select maximum 2 options.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                return;
            }

            let selectedList = document.getElementById('selectedServiceCustomer');
            selectedList.innerHTML = '';

            if (selectedOptions.length === 0) {
                selectedList.innerHTML = '<li><b>Select Options</b></li>';
                document.getElementById('serviceCustomerInput').value = '';
            } else {
                selectedOptions.forEach(option => {
                    let li = document.createElement('li');
                    li.innerHTML =
                        `<span>${option} <button type="button" class="btnClose"><img src="${assetPath}" alt="" width="15"></button></span>`;
                    selectedList.appendChild(li);
                });
                document.getElementById('serviceCustomerInput').value = selectedOptions.join(', ');
            }

            // Close modal
            let modal = bootstrap.Modal.getInstance(document.getElementById('serviceCustomer'));
            modal.hide();
        }

        document.querySelectorAll('.othersCheckbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const targetId = this.getAttribute('data-target');
                const inputDiv = document.getElementById(targetId);
                if (this.checked) {
                    inputDiv.style.display = 'block';
                } else {
                    inputDiv.style.display = 'none';
                    inputDiv.querySelector('input').value = '';
                }
            });
        });

        function saveCategoryOneOptions() {
            let selectedOptions = [];
            const assetPath = "{{ asset('survey/images/cross-icon.svg') }}";
            document.querySelectorAll('input[type="checkbox"][name^="category_options"]:checked').forEach(checkbox => {
                selectedOptions.push(checkbox.value);
            });

            if (selectedOptions.length > 2) {
                $.toast({
                        heading: 'Warning.',
                        text: 'You can select maximum 2 options.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                return;
            }

            let selectedList = document.getElementById('selectedCategoryOne');
            selectedList.innerHTML = '';

            if (selectedOptions.length === 0) {
                selectedList.innerHTML = '<li><b>Select Options</b></li>';
                document.getElementById('categoryOneInput').value = '';
            } else {
                selectedOptions.forEach(option => {
                    let li = document.createElement('li');
                    li.innerHTML =
                        `<span>${option} <button type="button" class="btnClose"><img src="${assetPath}" alt="" width="15"></button></span>`;
                    selectedList.appendChild(li);
                });
                document.getElementById('categoryOneInput').value = selectedOptions.join(', ');
            }

            let modal = bootstrap.Modal.getInstance(document.getElementById('categoryOne'));
            modal.hide();
        }

        function saveStoreAccessOptions() {
            let selectedOptions = [];
            const assetPath = "{{ asset('survey/images/cross-icon.svg') }}";
            document.querySelectorAll('input[type="checkbox"][name^="store_options"]:checked').forEach(checkbox => {
                selectedOptions.push(checkbox.value);
            });

            if (selectedOptions.length > 2) {
                $.toast({
                        heading: 'Warning.',
                        text: 'You can select maximum 2 options.',
                        showHideTransition: 'fade',
                        position: 'top-right',
                        icon: 'warning'
                    });
                return;
            }

            let selectedList = document.getElementById('selectedStoreAccess');
            selectedList.innerHTML = '';

            if (selectedOptions.length === 0) {
                selectedList.innerHTML = '<li><b>Select Options</b></li>';
                document.getElementById('storeAccessInput').value = '';
            } else {
                selectedOptions.forEach(option => {
                    let li = document.createElement('li');
                    li.innerHTML =
                        `<span>${option} <button type="button" class="btnClose"><img src="${assetPath}" alt="" width="15"></button></span>`;
                    selectedList.appendChild(li);
                });
                document.getElementById('storeAccessInput').value = selectedOptions.join(', ');
            }

            let modal = bootstrap.Modal.getInstance(document.getElementById('storeAccess'));
            modal.hide();
        }

        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                let count = this.value.length;
                let counter = this.parentElement.querySelector('.charCount');
                if (counter) {
                    counter.textContent = count;
                }
            });
        });

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btnClose') || e.target.closest('.btnClose')) {
                let li = e.target.closest('li');
                if (li) {
                    li.remove();

                    // Update the hidden input value
                    let ul = li.closest('ul');
                    let inputId = '';
                    if (ul.id === 'selectedServiceCustomer') {
                        inputId = 'serviceCustomerInput';
                    } else if (ul.id === 'selectedCategoryOne') {
                        inputId = 'categoryOneInput';
                    } else if (ul.id === 'selectedStoreAccess') {
                        inputId = 'storeAccessInput';
                    }

                    if (inputId) {
                        let remainingOptions = [];
                        ul.querySelectorAll('li span').forEach(span => {
                            remainingOptions.push(span.textContent.trim().replace('×', '').trim());
                        });
                        document.getElementById(inputId).value = remainingOptions.join(', ');
                    }
                }
            }
        });
    </script>
@endsection
