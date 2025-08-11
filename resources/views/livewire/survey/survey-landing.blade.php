<div>
    <h2 class="text-2xl font-bold mb-4">Survey List</h2>
    <div class="dashboardMain" style="padding-top:76px">
        <div class="container-fluid">

            <div class="mb-4">
                <h2 class="text-2xl font-bold mb-4">Survey Configuration</h2>

                <h3 class="text-lg font-semibold mb-2">Info Fields</h3>

                @foreach ($fields as $index => $field)
                    <div class="border p-3 rounded mb-3">
                        <input type="text" class="form-control mb-2" placeholder="Field Label"
                            wire:model="fields.{{ $index }}.label">

                        <select class="form-control mb-2" wire:model="fields.{{ $index }}.type">
                            <option value="text">Text Input</option>
                            <option value="date">Date</option>
                            <option value="select">Select (Dropdown)</option>
                            <option value="radio">Radio</option>
                        </select>

                        @if (in_array($field['type'], ['select', 'radio']))
                            <div class="mb-2">
                                <label class="form-label">Options:</label>

                                @if (empty($field['options']))
                                    <p class="text-muted">No options yet. Click "Add Option".</p>
                                @endif

                                @foreach ($field['options'] as $optIndex => $option)
                                    <div class="d-flex mb-1">
                                        <input type="text" class="form-control me-2"
                                            wire:model="fields.{{ $index }}.options.{{ $optIndex }}"
                                            placeholder="Option {{ $optIndex + 1 }}">
                                        <button class="btn btn-sm btn-danger"
                                            wire:click.prevent="removeOption({{ $index }}, {{ $optIndex }})">×</button>
                                    </div>
                                @endforeach

                                <button class="btn btn-sm btn-secondary"
                                    wire:click.prevent="addOption({{ $index }})">+ Add Option</button>
                            </div>
                        @endif

                        <button class="btn btn-sm btn-danger" wire:click="removeField({{ $index }})">Remove
                            Field</button>
                    </div>
                @endforeach

                <button class="btn btn-primary mb-4" wire:click="addField">+ Add Field</button>

                <br>
                <button class="btn btn-success" wire:click="saveConfig">Save Survey Configuration</button>

                @if (session()->has('message'))
                    <div class="alert alert-success mt-3">
                        {{ session('message') }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
