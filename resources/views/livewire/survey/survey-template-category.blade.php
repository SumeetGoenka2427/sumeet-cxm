<div class="dashboardMain mainSection bg-light pb-4 ps-0">
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-3 fw-semibold">{{ $isEdit ? 'Edit Category' : 'Add New Category' }}</h5>

                <form wire:submit.prevent="save" class="row g-3">
                    <div class="col-md-5">
                        <select wire:model="parent_id" class="form-select">
                            <option value="">-- No Parent (Main Category) --</option>
                            @foreach ($categories->where('parent_id', null) as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <input type="text" wire:model="name" class="form-control" placeholder="Enter category name">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-success w-50">
                            {{ $isEdit ? 'Update' : 'Add' }}
                        </button>
                        @if ($isEdit)
                            <button type="button" wire:click="resetInput"
                                class="btn btn-secondary w-50">Cancel</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-body">
                <h5 class="mb-3 fw-semibold">Category List</h5>

                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="8%">#</th>
                            <th>Category Name</th>
                            <th>Parent Category</th>
                            <th width="25%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $category->name }}</td>
                                <td>{{ $category->parent ? $category->parent->name : '-' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button wire:click="edit({{ $category->id }})"
                                            class="btn btn-sm btn-warning">Edit</button>
                                        <button wire:click="delete({{ $category->id }})"
                                            class="btn btn-sm btn-danger">Delete</button>
                                        <a href="" wire:click="delete({{ $category->id }})"
                                            class="btn btn-sm btn-info">Templates</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No categories found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
