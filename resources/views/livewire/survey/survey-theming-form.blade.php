 <div class="dashboardMain mainSection bg-light pb-4 ps-3">
     <div class="container">
         @if (session()->has('message'))
             <div class="alert alert-success">
                 {{ session('message') }}
             </div>
         @endif

         <form wire:submit.prevent="save" class="surveyForm">
             <div class="row px-md-1">
                 <div class="col-lg-7 col-md-7 col-12 px-md-2 order-1 order-lg-0">
                     <div class="row">
                         <div class="col-lg-6 mb-3 px-md-2">
                             <div class="cardBox h-100">
                                 <h5 class="fs-6 fw-semibold mb-3">Basic Theming</h5>
                                 <div class="mb-4">
                                     <label class="form-label">Theme Name</label>
                                     <select wire:model="theme_name" class="form-select">
                                         <option value="">Select Theme</option>
                                         <option value="Classic">Classic</option>
                                         <option value="Modern">Modern</option>
                                         <option value="Elegant">Elegant</option>
                                         <option value="Minimal">Minimal</option>
                                         <option value="Vibrant">Vibrant</option>
                                         <option value="Dark">Dark</option>
                                         <option value="Light">Light</option>
                                         <option value="Corporate">Corporate</option>
                                         <option value="Playful">Playful</option>
                                         <option value="Romantic">Romantic</option>
                                     </select>
                                 </div>

                                 <div class="d-flex align-items-center justify-content-between mb-3 ">
                                     <span class="fs-8 fw-medium">Show Next/Previous
                                         Buttons</span>
                                     <input type="checkbox" class="form-check-input d-none" wire:model="show_next_prev"
                                         id="showNextPrev">
                                     <label class="form-check-label toggleSwitch" for="showNextPrev"></label>
                                 </div>

                                 <div class="d-flex align-items-center justify-content-between">
                                     <span class="fs-8 fw-medium">Customize Thank You
                                         Screen</span>
                                     <input type="checkbox" class="form-check-input d-none"
                                         wire:model="show_thankyou_customization" id="customThankYou">
                                     <label class="form-check-label toggleSwitch" for="customThankYou"></label>
                                 </div>

                                 @if ($show_thankyou_customization)
                                     <div class="mt-3">
                                         <label class="form-label">Thank You Screen Message</label>
                                         <textarea wire:model="thankyou_screen_text" class="form-control" rows="2"
                                             placeholder="Enter your thank you message"></textarea>
                                     </div>
                                 @endif

                             </div>
                         </div>
                         <div class="col-lg-6 mb-3 px-md-2">
                             <div class="cardBox h-100">
                                 <div class="mb-2">
                                     <h5 class="fs-6 fw-semibold mb-3">Fonts</h5>
                                     <div class="row g-3">
                                         <div class="col-md-6">
                                             <label class="form-label">Font Family</label>
                                             <select wire:model="font_family" class="form-select">
                                                 <option value="">Select Font</option>
                                                 <option>Arial</option>
                                                 <option>Verdana</option>
                                                 <option>Times New Roman</option>
                                                 <option>Georgia</option>
                                                 <option>Courier New</option>
                                                 <option>Tahoma</option>
                                                 <option>Trebuchet MS</option>
                                                 <option>Comic Sans MS</option>
                                                 <option>Lucida Sans</option>
                                                 <option>Montserrat</option>
                                             </select>
                                         </div>

                                         <div class="col-md-6">
                                             <label class="form-label">Font Size</label>
                                             <select wire:model="font_size" class="form-select">
                                                 <option value="">Select Size</option>
                                                 @foreach ([12, 14, 16, 18, 20, 22, 24, 26, 28, 30] as $size)
                                                     <option value="{{ $size }}">{{ $size }}px</option>
                                                 @endforeach
                                             </select>
                                         </div>
                                     </div>
                                 </div>
                                 <h5 class="fs-6 fw-semibold mb-1">Colors</h5>
                                 <div class="row g-3">
                                     <div class="col-md-6 d-flex align-items-center justify-content-between">
                                         <label class="form-label">Header Color</label>
                                         <div class="colorWrapper">
                                             <span style="background: #000"></span>
                                             <input type="text" wire:model="header_color"
                                                 class="form-control form-control-color">
                                         </div>
                                     </div>
                                     <div class="col-md-6 d-flex align-items-center justify-content-between">
                                         <label class="form-label">Footer Color</label>
                                         <div class="colorWrapper">
                                             <span style="background: #000"></span>
                                             <input type="text" wire:model="footer_color"
                                                 class="form-control form-control-color">
                                         </div>
                                     </div>
                                 </div>
                             </div>
                         </div>
                         <div class="col-lg-6 mb-3 px-md-2">
                             <div class="cardBox h-100">
                                 <h5 class="fs-6 fw-semibold mb-3">Header & Footer</h5>
                                 <div class="mb-3">
                                     <label class="form-label">Header Content</label>
                                     <textarea wire:model="header_text" class="form-control" rows="2"></textarea>
                                 </div>
                                 <div class="">
                                     <label class="form-label">Footer Content</label>
                                     <textarea wire:model="footer_text" class="form-control" rows="2"></textarea>
                                 </div>
                             </div>
                         </div>
                         <div class="col-lg-6 mb-3 px-md-2">
                             <div class="cardBox h-100">
                                 <h5 class="fs-6 fw-semibold mb-3">Custom Screens</h5>

                                 <div class="mb-3">
                                     <label class="form-label">Already Attempted Screen</label>
                                     <textarea wire:model="already_attempted_screen" class="form-control" rows="2"></textarea>
                                 </div>
                                 <div class="">
                                     <label class="form-label">Expired Screen</label>
                                     <textarea wire:model="expired_screen" class="form-control" rows="2"></textarea>
                                 </div>
                             </div>
                         </div>
                         <div class="col-lg-6 mb-3 px-md-2">
                             <div class="cardBox h-100">
                                 <h5 class="fs-6 fw-semibold mb-3">Logo</h5>
                                 <div class="">
                                     <input type="file" wire:model="logo" class="form-control mb-3">
                                     @if ($existing_logo)
                                         <div>Current Logo:</div>
                                         <img src="{{ Storage::url($existing_logo) }}" width="100"
                                             class="img-thumbnail mt-2" alt="Logo">
                                     @endif
                                 </div>
                             </div>

                         </div>
                         <div class="col-lg-6 mb-3 px-md-2">
                             <div class="cardBox h-100">
                                 <h5 class="fs-6 fw-semibold mb-3">Branding</h5>
                                 <div class="">
                                     <label class="form-label">Branding Text</label>
                                     <input type="text" wire:model="branding_text" class="form-control"
                                         placeholder="e.g., Powered by QD">
                                 </div>
                             </div>
                         </div>
                         <div class="col-md-12 pt-2">
                             <div class="text-center">
                                 <button type="submit" class="btn orangeBtn px-4">Save Settings</button>
                             </div>
                         </div>
                     </div>
                 </div>
                 <div class="col-lg-5 col-md-5 col-12 px-md-2 order-0 order-lg-1 mb-3 mb-lg-0">
                     <div class="surveyPreview sticky-top" style="top: 20px;">
                         <livewire:survey.survey-preview :surveyId="$surveyId" :onlyMobile="true" />
                     </div>
                 </div>
             </div>
         </form>
     </div>
 </div>
