<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fs-6 mb-0">Categories List</h5>
                <button type="button" class="btn orangeBtn" wire:click="resetForm" data-bs-toggle="modal"
                    data-bs-target="#addCategoryModal">Add New</button>
            </div>
            <div class="table-responsive">
                <table class="table tableDivBox">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th> Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-black">{{ $category->name }}</td>
                                <td> <span
                                        class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </span> </td>
                                <td>
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="javascript:void(0)"
                                                    wire:click="openSubCategoryModal({{ $category->id }})"
                                                    class="dropdown-item">
                                                    Sub-Category
                                                </a>
                                            </li>
                                            <li>
                                                <button type="button" class="dropdown-item"
                                                    wire:click="editCategory({{ $category->id }})">
                                                    Edit
                                                </button>
                                            </li>

                                            <li>
                                                <button type="button" class="dropdown-item"
                                                    wire:click="toggleStatus({{ $category->id }})">
                                                    {{ $category->is_active ? 'Mark Inactive' : 'Mark Active' }}
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No teams found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">

            </div>
        </div>
    </div>

    <!-- Add Category Modal -->
    <div wire:ignore.self class="modal fade" id="addCategoryModal" tabindex="-1"
        aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form wire:submit.prevent="saveCategory">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addCategoryModalLabel"> {{ $modal_title }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name</label>
                            <input type="text" class="form-control" wire:model.defer="category_name"
                                placeholder="Enter category name">
                            @error('category_name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" wire:model="is_active">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Close
                        </button>
                        <button type="submit" class="btn orangeBtn"> Save Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal fade" id="subCategoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Add Sub Category :{{ $categoryNameModel }}</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    @if ($categoryId)
                        <livewire:sub-category :categoryId="$categoryId" :key="$categoryId" />
                    @endif

                </div>

            </div>
        </div>
    </div>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('close-modal', () => {
                let modalEl = document.getElementById('addCategoryModal');
                let modal = bootstrap.Modal.getInstance(modalEl);
                modal.hide();
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';
            });
            Livewire.on('open-modal', () => {
                let modal = new bootstrap.Modal(
                    document.getElementById('addCategoryModal')
                );
                modal.show();
            });

        });
        window.addEventListener('open-sub-category-modal', () => {

            $('#subCategoryModal').modal('show');

        });
    </script>
</div>
