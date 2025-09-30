<div class="p-6 bg-white rounded-lg shadow-md">
    <div class="dashboardMain" style="padding-top:120px">
        <div class="container-fluid">
            <div class="p-4 border rounded shadow-sm mb-4 bg-light">
                <h2 class="text-2xl font-bold mb-4">Other Configurations</h2>
                <hr class="form-divider">

                <form wire:submit.prevent="save">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Name <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter Company Name"
                                wire:model.lazy="companyName">
                            @error('companyName')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Number <span
                                    class="text-danger">*</span></label>
                            <input type="number" class="form-control" placeholder="Enter Contact Number"
                                wire:model.lazy="contactNumber">
                            @error('contactNumber')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Email <span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control" placeholder="Enter Company Email"
                                wire:model.lazy="companyEmail">
                            @error('companyEmail')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Company Logo</label>
                            <input type="file" class="form-control" wire:model="companyLogo">

                            @if ($companyLogo)
                                <div class="mt-2">
                                    <img src="{{ $companyLogo->temporaryUrl() }}" alt="Logo Preview"
                                        style="height:60px;">
                                </div>
                            @elseif(!empty($savedData['logo']))
                                <div class="mt-2">
                                    <img src="{{ Storage::url($savedData['logo']) }}" alt="Saved Logo"
                                        style="height:60px;">
                                </div>
                            @endif

                            @error('companyLogo')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">LinkedIn </label>
                            <input type="text" class="form-control" placeholder="Enter LinkedIn URL"
                                wire:model.lazy="linkedin">
                            @error('linkedin')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Facebook </label>
                            <input type="text" class="form-control" placeholder="Enter Facebook URL"
                                wire:model.lazy="facebook">
                            @error('facebook')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">X (Twitter) </label>
                            <input type="text" class="form-control" placeholder="Enter X/Twitter URL"
                                wire:model.lazy="x">
                            @error('x')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Instagram </label>
                            <input type="text" class="form-control" placeholder="Enter Instagram URL"
                                wire:model.lazy="instagram">
                            @error('instagram')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Survey Type</label>
                            <select class="form-control" wire:model.lazy="survey_type">
                                <option value="excel">Excel Based</option>
                                <option value="qr">QR Based</option>
                            </select>
                            @error('survey_type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Header Background Color</label>
                            <div class="d-flex align-items-center">
                                <input type="color" class="form-control form-control-color me-2"
                                    wire:model="header_bg_color">
                                <span>{{ $header_bg_color }}</span>
                            </div>
                            @error('header_bg_color')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Header Border Color</label>
                            <div class="d-flex align-items-center">
                                <input type="color" class="form-control form-control-color me-2"
                                    wire:model.live="header_border_color">
                                <span>{{ $header_border_color }}</span>

                            </div>
                            @error('header_border_color')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Footer Background Color</label>
                            <div class="d-flex align-items-center">
                                <input type="color" class="form-control form-control-color me-2"
                                wire:model.live="footer_color">
                                <span>{{ $footer_color }}</span>
                            </div>
                            @error('footer_color')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Other Details</label>
                            <textarea class="form-control" rows="3" placeholder="Enter any additional information"
                                wire:model.lazy="otherDetails"></textarea>
                            @error('otherDetails')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-12 text-end mt-3">
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <script>
        window.addEventListener('resetSaved', () => {
            setTimeout(() => {
                document.querySelector('.text-success')?.classList.add('d-none');
            }, 2000);
        });
    </script>

</div>
