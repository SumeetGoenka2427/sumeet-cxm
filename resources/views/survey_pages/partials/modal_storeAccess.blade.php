<div class="modal fade" id="storeAccess">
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
                        $storeOptions = [
                            'Location Accessibility & Connectivity',
                            'Exterior & Storefront Appeal',
                            'Interior Design & Layout (furniture design, store layout, info displays etc)',
                            'Sensory & Environmental Comfort (Lighting, ventilation, temperature, sound etc)',
                            'Overall Ambience & Experience',
                            'Others (Pls specify)'
                        ];
                    @endphp

                    @foreach ($storeOptions as $index => $option)
                        <li>
                            <div class="cstmCheckbox">
                                <input type="checkbox" id="CategoryCheck0{{ $index + 1 }}" name="category_l2[]" value="{{ $option }}">
                                <label for="CategoryCheck0{{ $index + 1 }}">{{ $option }}</label>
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
