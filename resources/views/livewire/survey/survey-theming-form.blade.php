 <div class="dashboardMain mainSection">
     <div class="container-fluid">
         @if (session()->has('message'))
             <div class="alert alert-success">
                 {{ session('message') }}
             </div>
         @endif

         <form wire:submit.prevent="save" class="mb-5">
             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Basic Theming</h5>
                 </div>
                 <div class="card-body row g-3">
                     <div class="col-md-6">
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

                     <div class="col-md-3 d-flex align-items-center">
                         <div class="form-check">
                             <input type="checkbox" class="form-check-input" wire:model="show_next_prev"
                                 id="showNextPrev">
                             <label class="form-check-label" for="showNextPrev">Show Next/Previous Buttons</label>
                         </div>
                     </div>

                     <div class="col-md-3 d-flex align-items-center">
                         <div class="form-check">
                             <input type="checkbox" class="form-check-input" wire:model="show_thankyou_customization"
                                 id="customThankYou">
                             <label class="form-check-label" for="customThankYou">Customize Thank You Screen</label>
                         </div>
                     </div>

                     @if ($show_thankyou_customization)
                         <div class="col-12 mt-3">
                             <label class="form-label">Thank You Screen Message</label>
                             <textarea wire:model="thankyou_screen_text" class="form-control" rows="2"
                                 placeholder="Enter your thank you message"></textarea>
                         </div>
                     @endif

                 </div>
             </div>

             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Fonts</h5>
                 </div>
                 <div class="card-body row g-3">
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

             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Colors</h5>
                 </div>
                 <div class="card-body row g-3">
                     <div class="col-md-6">
                         <label class="form-label">Header Color</label>
                         <input type="color" wire:model="header_color" class="form-control form-control-color">
                     </div>
                     <div class="col-md-6">
                         <label class="form-label">Footer Color</label>
                         <input type="color" wire:model="footer_color" class="form-control form-control-color">
                     </div>
                 </div>
             </div>

             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Header & Footer</h5>
                 </div>
                 <div class="card-body row g-3">
                     <div class="col-md-6">
                         <label class="form-label">Header Text</label>
                         <textarea wire:model="header_text" class="form-control" rows="2"></textarea>
                     </div>
                     <div class="col-md-6">
                         <label class="form-label">Footer Text</label>
                         <textarea wire:model="footer_text" class="form-control" rows="2"></textarea>
                     </div>
                 </div>
             </div>

             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Logo</h5>
                 </div>
                 <div class="card-body">
                     <input type="file" wire:model="logo" class="form-control mb-3">
                     @if ($existing_logo)
                         <div>Current Logo:</div>
                         <img src="{{ Storage::url($existing_logo) }}" width="100" class="img-thumbnail mt-2"
                             alt="Logo">
                     @endif
                 </div>
             </div>

             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Branding</h5>
                 </div>
                 <div class="card-body">
                     <label class="form-label">Branding Text</label>
                     <input type="text" wire:model="branding_text" class="form-control"
                         placeholder="e.g., Powered by QD">
                 </div>
             </div>

             <div class="card mb-4">
                 <div class="card-header bg-light">
                     <h5 class="mb-0">Custom Screens</h5>
                 </div>
                 <div class="card-body row g-3">
                     <div class="col-md-6">
                         <label class="form-label">Already Attempted Screen</label>
                         <textarea wire:model="already_attempted_screen" class="form-control" rows="2"></textarea>
                     </div>
                     <div class="col-md-6">
                         <label class="form-label">Expired Screen</label>
                         <textarea wire:model="expired_screen" class="form-control" rows="2"></textarea>
                     </div>
                 </div>
             </div>

             <div class="text-end">
                 <button type="submit" class="btn btn-primary px-4">Save Settings</button>
             </div>
         </form>
     </div>
 </div>
