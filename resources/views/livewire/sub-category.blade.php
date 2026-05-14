<div class="container-fluid px-2 py-2">

    <div class="mb-4">

        <div class="row align-items-end g-2">

            <div class="col-md-4">

                <label class="form-label fw-semibold">
                    Sub Category
                </label>

                <input type="text" class="form-control @error('sub_category_name') is-invalid @enderror"
                    wire:model.defer="sub_category_name" placeholder="Enter Sub Category">

                @error('sub_category_name')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="col-md-6">

                <label class="form-label fw-semibold">
                    Keywords
                </label>

                <input type="text" class="form-control @error('keywords') is-invalid @enderror"
                    wire:model.defer="keywords" placeholder="payment, refund, support">

                @error('keywords')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="col-md-2">

                <button type="button" wire:click="saveCategory" class="btn orangeBtn w-100">

                    {{ $edit_id ? 'Update' : 'Save' }}

                </button>

            </div>

        </div>

    </div>

    <div class="table-responsive">

        <table class="table tableDivBox align-middle">

            <thead>

                <tr>

                    <th width="70">
                        ID
                    </th>

                    <th>
                        Sub Category
                    </th>

                    <th>
                        Keywords
                    </th>

                    <th width="120">
                        Status
                    </th>

                    <th width="90">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse ($subCategoryData as $category)

                    <tr class="{{ $edit_id == $category->id ? 'table-active' : '' }}">

                        <td>
                            {{ $loop->iteration }}
                        </td>

                        <td>

                            <div class="text-black">

                                {{ $category->name }}

                            </div>

                        </td>

                        <td>

                            @if ($category->keywords)
                                <div class="d-flex flex-wrap gap-1">

                                    @foreach (explode(',', $category->keywords) as $keyword)
                                        <span class="badge bg-light text-dark border">

                                            {{ trim($keyword) }}

                                        </span>
                                    @endforeach

                                </div>
                            @else
                                <span class="text-muted">
                                    --
                                </span>
                            @endif

                        </td>

                        <td>

                            <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">

                                {{ $category->is_active ? 'Active' : 'Inactive' }}

                            </span>

                        </td>

                        <td>

                            <div class="dropdown actionDropdown">

                                <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">

                                    <i class="fa-solid fa-ellipsis"></i>

                                </button>

                                <ul class="dropdown-menu">

                                    <li>

                                        <button type="button" class="dropdown-item"
                                            wire:click="editCategory({{ $category->id }})">

                                            <i class="fa-solid fa-pen me-2"></i>

                                            Edit

                                        </button>

                                    </li>

                                    <li>

                                        <button type="button" class="dropdown-item"
                                            wire:click="toggleStatus({{ $category->id }})">

                                            <i class="fa-solid fa-toggle-on me-2"></i>

                                            {{ $category->is_active ? 'Mark Inactive' : 'Mark Active' }}

                                        </button>

                                    </li>

                                </ul>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5" class="text-center py-4">

                            <div class="text-muted">

                                No sub categories found

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
