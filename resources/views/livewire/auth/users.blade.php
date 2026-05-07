<section class="content">
    <div class="cardBox mb-3">
        <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Users</h5>
        <div class="table-responsive tableDiv">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $k => $v)
                        <tr wire:key={{ $k }}>
                            <td>{{ $k + 1 }}.</td>
                            <td class="text-black">{{ $v->name }}</td>
                            <td>{{ $v->user_name }}</td>
                            <td>{{ $v->role_name?->role }}</td>
                            <td>{!! $v->trashed() ? "<i class='fas fa-minus-circle red'></i>" : "<i class='fas fa-check-circle green'></i>" !!}</td>
                            <td>
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><button type="button" class=""
                                                wire:click="showPermissions({{ $v->id }})">
                                                {{-- <i class="bi bi-key pointer text-primary table-icons"></i> --}}
                                                Show Permission
                                            </button></li>

                                        <li><button type="button"
                                                class=""wire:click="editUser({{ $v->id }})">
                                                {{-- <i
                                                    class="bi bi-pencil-square {{ $v->trashed() ? 'disabled' : '' }} pointer table-icons"></i> --}}
                                                Edit User
                                            </button></li>
                                        <li><button type="button"
                                                class=""wire:click="deleteUser({{ $v->id }})"
                                                wire:confirm="Do you really want to {{ $v->trashed() ? 'active' : 'de-active' }}?">
                                                {{-- <i
                                                    class="bi {{ $v->trashed() ? 'bi-arrow-counterclockwise text-success' : 'bi-trash text-danger' }} pointer table-icons"></i> --}}
                                                Delete User
                                            </button></li>
                                    </ul>
                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex align-items-center gap-2 mt-3">
            {{ $users->links() }}
        </div>
    </div>
    @do('ur_user_add')
        @if (!$roleMode)
            <div class="cardBox mb-3">
                <h3 class="fs-6 mb-3 fw-semibold text-capitalize">{{ $id ? 'Edit' : 'Add' }} User</h3>
                <form method="post" class="surveyForm">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="name">Name</label>*
                                <input type="text" wire:model.blur='name' class="form-control" id="name"
                                    placeholder="Enter Name">
                                @error('name')
                                    <p class="alert alert-danger">{{ $message }} </p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="password">Password</label>*
                                <input type="password" wire:model.blur='password' class="form-control" id="password"
                                    placeholder="Enter Password (Type for change password)">
                                @error('password')
                                    <p class="alert alert-danger">{{ $message }} </p>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label" for="role">Role</label>*
                                <select wire:model.blur='role' class="form-select" id="role"
                                    placeholder="Please choose role">
                                    <option selected disabled>Please choose a role</option>
                                    @foreach ($roles as $id => $role)
                                        <option value="{{ $id }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    @error('role')
                        <p class="alert alert-danger">{{ $message }} </p>
                    @enderror
                    <div class="d-flex align-items-center gap-2 mt-3 justify-content-center">
                        <button wire:click.prevent="resetForm" class="btn btn-secondary">Cancel</button>
                        <button type="submit" wire:click.prevent="saveUpdateUser" class="orangeBtn">Save</button>
                    </div>
                </form>
            </div>
        @elseif($roleMode)
            <div class="cardBox mb-3">
                <h3 class="fs-6 mb-3 fw-semibold text-capitalize">Add/Edit user permission</h3>
                <form method="post" action="{{ route('save.user.permissions') }}">
                    <input type="hidden" name="user_id" value="{{ $id }}" />
                    @csrf
                    <div class="form-group mb-3">
                        <label for="name">Select minimum permission screen</label><br />
                        <a class="btn btn-danger btn-sm clearPermissionForm">Clear</a>
                    </div>
                    <div class="table-responsive tableDiv2">
                        <table class="table ">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="globalCheck"></th>
                                    <th>Main Menu</th>
                                    <th>Menu</th>
                                    <th>All</th>
                                    <th>Add</th>
                                    <th>Edit</th>
                                    <th>View</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="section-head">
                                    <td><input type="checkbox" class="section-check" data-check="m_"></td>
                                    <td>Master</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll"></td>
                                    <td>Survey Dashboard</td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll" value="m_survey_dashboard">
                                    </td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_survey_dashboard_add', $permissions) ? 'checked' : '' }}
                                            value="m_survey_dashboard_add"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_survey_dashboard_edit', $permissions) ? 'checked' : '' }}
                                            value="m_survey_dashboard_edit"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_survey_dashboard_view', $permissions) ? 'checked' : '' }}
                                            value="m_survey_dashboard_view"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_survey_dashboard_delete', $permissions) ? 'checked' : '' }}
                                            value="m_survey_dashboard_delete"></td>
                                </tr>

                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll"></td>
                                    <td>Benchmarking</td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll" value="m_benchmarking">
                                    </td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_benchmarking_add', $permissions) ? 'checked' : '' }}
                                            value="m_benchmarking_add"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_benchmarking_edit', $permissions) ? 'checked' : '' }}
                                            value="m_benchmarking_edit"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_benchmarking_view', $permissions) ? 'checked' : '' }}
                                            value="m_benchmarking_view"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_benchmarking_delete', $permissions) ? 'checked' : '' }}
                                            value="m_benchmarking_delete"></td>
                                </tr>

                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll"></td>
                                    <td>NPS Search</td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll" value="m_nps_search">
                                    </td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_search_add', $permissions) ? 'checked' : '' }}
                                            value="m_nps_search_add"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_search_edit', $permissions) ? 'checked' : '' }}
                                            value="m_nps_search_edit"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_search_view', $permissions) ? 'checked' : '' }}
                                            value="m_nps_search_view"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_search_delete', $permissions) ? 'checked' : '' }}
                                            value="m_nps_search_delete"></td>
                                </tr>

                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll"></td>
                                    <td>Customer Verbatim</td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll"
                                            value="m_customer_verbatim">
                                    </td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_customer_verbatim_add', $permissions) ? 'checked' : '' }}
                                            value="m_customer_verbatim_add"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_customer_verbatim_edit', $permissions) ? 'checked' : '' }}
                                            value="m_customer_verbatim_edit"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_customer_verbatim_view', $permissions) ? 'checked' : '' }}
                                            value="m_customer_verbatim_view"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_customer_verbatim_delete', $permissions) ? 'checked' : '' }}
                                            value="m_customer_verbatim_delete"></td>
                                </tr>

                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll"></td>
                                    <td>NPS At One Glance</td>
                                    <td><input type="checkbox" data-check="m_" class="checkAll" value="m_nps_glance">
                                    </td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_glance_add', $permissions) ? 'checked' : '' }}
                                            value="m_nps_glance_add"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_glance_edit', $permissions) ? 'checked' : '' }}
                                            value="m_nps_glance_edit"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_glance_view', $permissions) ? 'checked' : '' }}
                                            value="m_nps_glance_view"></td>
                                    <td><input type="checkbox" data-check="m_" name="permission[]"
                                            {{ in_array('m_nps_glance_delete', $permissions) ? 'checked' : '' }}
                                            value="m_nps_glance_delete"></td>
                                </tr>

                                <tr class="section-head">
                                    <td><input type="checkbox" class="section-check" data-check="ur_"></td>
                                    <td>User Management</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="ur_" class="checkAll"></td>
                                    <td>Manage User</td>
                                    <td><input type="checkbox" data-check="ur_" class="checkAll"></td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_user_add', $permissions) ? 'checked' : '' }}
                                            value="ur_user_add">
                                    </td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_user_edit', $permissions) ? 'checked' : '' }}
                                            value="ur_user_edit"></td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_user_view', $permissions) ? 'checked' : '' }}
                                            value="ur_user_view"></td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_user_delete', $permissions) ? 'checked' : '' }}
                                            value="ur_user_delete"></td>
                                </tr>
                                <tr>
                                    <td></td>
                                    <td><input type="checkbox" data-check="ur_" class="checkAll"></td>
                                    <td>Manage Role</td>
                                    <td><input type="checkbox" data-check="ur_" class="checkAll"></td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_role_add', $permissions) ? 'checked' : '' }}
                                            value="ur_role_add">
                                    </td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_role_edit', $permissions) ? 'checked' : '' }}
                                            value="ur_role_edit"></td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_role_view', $permissions) ? 'checked' : '' }}
                                            value="ur_role_view"></td>
                                    <td><input type="checkbox" data-check="ur_" name="permission[]"
                                            {{ in_array('ur_role_delete', $permissions) ? 'checked' : '' }}
                                            value="ur_role_delete"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex align-items-center gap-2 mt-3">
                        <button wire:click.prevent="resetForm" class="btn btn-secondary">Cancel</button>
                        <button type="submit" class="orangeBtn">Save</button>
                    </div>
                </form>
            </div>
        @endif
    @enddo
</section>
