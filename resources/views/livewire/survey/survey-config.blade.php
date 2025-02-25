<div class="p-4 bg-gray-100 rounded-lg shadow-md w-64">
    <h5 class="dashboard-heading text-lg font-semibold mb-4">Survey Configuration</h5>

    <!-- Font Selection -->
    <div class="mb-3">
        <label class="block font-medium">Font Selection:</label>
        <select wire:model.live="font" class="w-full p-2 border rounded">
            @foreach ($fontOptions as $option)
                <option value="{{ $option }}">{{ $option }}</option>
            @endforeach
        </select>
    </div>

    <!-- Font Color Selection -->
    <div class="mb-3">
        <label class="block font-medium">Font Color:</label>
        <select wire:model.live="fontColor" class="w-full p-2 border rounded">
            @foreach ($colorOptions as $color)
                <option value="{{ $color }}" style="color: {{ $color }}">{{ $color }}</option>
            @endforeach
        </select>
    </div>

    <!-- Button Color Selection -->
    <div class="mb-3">
        <label class="block font-medium">Button Color:</label>
        <select wire:model.live="buttonColor" class="w-full p-2 border rounded">
            @foreach ($colorOptions as $color)
                <option value="{{ $color }}" style="color: {{ $color }}">{{ $color }}</option>
            @endforeach
        </select>
    </div>

    <button class="p-2 rounded text-white" style="background-color: {{ $buttonColor }}">
        Preview Button
    </button>
</div>
