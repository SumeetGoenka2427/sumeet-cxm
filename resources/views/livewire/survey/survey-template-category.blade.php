<div class="dashboardMain mainSection bg-light pb-4 ps-0">
    <div class="container">
        <div class="cardBox">
            <div class="card-body">
                <h5 class="fs-6 fw-semibold mb-3">{{ $isEdit ? 'Edit Category' : 'Add New Category' }}</h5>

                <form wire:submit.prevent="save" class="row g-3 surveyForm">
                    <div class="col-md-5">
                        <select wire:model="parent_id" class="form-select  mb-0">
                            <option value="">-- No Parent (Main Category) --</option>
                            @foreach ($categories->where('parent_id', null) as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <input type="text" wire:model="name" class="form-control mb-0" wire:key="{{ $name }}"
                            placeholder="Enter category name">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-2 d-flex gap-2 align-items-center">
                        <button type="submit" class="btn btn-success btn-sm py-2 px-3">
                            {{ $isEdit ? 'Update' : 'Add' }}
                        </button>
                        @if ($isEdit)
                            <button type="button" wire:click="resetInput"
                                class="btn btn-secondary btn-sm py-2 px-3">Cancel</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="cardBox mt-4">
            <div class="card-body">
                <h5 class="fs-6 fw-semibold mb-3">Category List</h5>

                <div>
                    <table class="table align-middle tableDivBox mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="8%">#</th>
                                <th>Category Name</th>
                                <th>Subcategories</th>
                                <th width="25%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories->whereNull('parent_id') as $index => $category)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($category->children->count() > 0)
                                            <button class="btn btn-sm btn-link p-0 me-2"
                                                wire:click="toggleSubcategories({{ $category->id }})">
                                                <i
                                                    class="fa-solid {{ in_array($category->id, $expandedCategories) ? 'fa-chevron-down' : 'fa-chevron-right' }}"></i>
                                            </button>
                                        @endif
                                        {{ $category->name }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $category->children->count() }}</span>
                                    </td>
                                    <td>
                                        <div class="dropdown actionDropdown">
                                            <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                                <i class="fa-solid fa-ellipsis"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="javascript:void(0);"
                                                        wire:click="edit({{ $category->id }})">Edit</a></li>
                                                <li><a href="javascript:void(0);"
                                                        wire:click="delete({{ $category->id }})">Delete</a></li>
                                                <li>
                                                    <a
                                                        href="{{ route('survey.add.templates', ['category_id' => base64_encode($category->id)]) }}">
                                                        Templates
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>

                                {{-- Subcategories --}}
                                @if (in_array($category->id, $expandedCategories))
                                    @foreach ($category->children as $sub)
                                        <tr class="table-light">
                                            <td></td>
                                            <td class="ps-5">
                                                <i class="fa-solid fa-level-up-alt fa-rotate-90 me-2 text-muted"></i>
                                                {{ $sub->name }}
                                            </td>
                                            <td>-</td>
                                            <td>
                                                <div class="dropdown actionDropdown">
                                                    <button class="dropdownToggleBtn" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa-solid fa-ellipsis"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a href="javascript:void(0);"
                                                                wire:click="edit({{ $sub->id }})">Edit</a></li>
                                                        <li><a href="javascript:void(0);"
                                                                wire:click="delete({{ $sub->id }})">Delete</a>
                                                        </li>
                                                        <li>
                                                            <a
                                                                href="{{ route('survey.add.templates', ['category_id' => base64_encode($sub->id)]) }}">
                                                                Templates
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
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
</div>
