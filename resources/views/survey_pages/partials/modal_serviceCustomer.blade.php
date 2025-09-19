<div class="modal fade" id="serviceCustomer">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h1 class="modal-title fs-6">Select Profile
                    <span class="d-block">(You may select the Maximum 2 options as per your experience)</span>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <ul class="checkUl">
                    @php
                        $serviceOptions = [
                            'Consultation Quality & Expertise',
                            'Session Experience & Engagement',
                            'Responsiveness & Timeliness',
                            'Staff Presentation & Behaviour',
                            'Customer Welcome & Hospitality',
                            'Others (Pls specify)',
                        ];
                    @endphp

                    @foreach ($serviceOptions as $index => $option)
                        <li>
                            <div class="cstmCheckbox">
                                <input type="checkbox" id="termCheck{{ $index + 1 }}" name="category_l2[]"
                                    value="{{ $option }}">
                                <label for="termCheck{{ $index + 1 }}">{{ $option }}</label>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="text-center mt-5">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Save</button>
                </div>
            </div>
        </div>
    </div>
</div>
