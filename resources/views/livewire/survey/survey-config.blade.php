<div class="surveyConfig mb-4">
    
    <div class="d-flex align-items-end gap-3">
        <h5 class="dashboard-heading fs-6 fw-semibold my-auto">Survey Configuration</h5>
        <!-- Font Selection -->
        <div class="mb-3 mb-md-0">
            <label class="d-block font-medium">Font Selection:</label>
            <select wire:model.live="font" class="form-select">
                @foreach ($fontOptions as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </select>
        </div>

        <!-- Font Color Selection -->
        <div class="mb-3 mb-md-0">
            <label class="d-block font-medium">Font Color:</label>
            <select wire:model.live="fontColor" class="form-select">
                @foreach ($colorOptions as $color)
                    <option value="{{ $color }}" style="color: {{ $color }}">{{ $color }}</option>
                @endforeach
            </select>
        </div>

        <!-- Button Color Selection -->
        <div class="mb-3 mb-md-0">
            <label class="d-block font-medium">Button Color:</label>
            <select wire:model.live="buttonColor" class="form-select">
                @foreach ($colorOptions as $color)
                    <option value="{{ $color }}" style="color: {{ $color }}">{{ $color }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 mb-md-0">
            <button class="btn orangeBtn" type="button" style="background-color: {{ $buttonColor }}">
                Preview Button
            </button>
        </div>
    </div>
</div>
