<section class="content">
    <div class="cardBox mb-3">
        <h5 class="fs-6 mb-3 fw-semibold text-capitalize">Roles</h5>
        <div class="table-responsive tableDiv">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role</th>
                        <th>Created on</th>
                        <th>Updated on</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $k => $v)
                        <tr wire:key={{ $k }}>
                            <td>{{ $k + 1 }}.</td>
                            <td class="text-black">{{ $v->role }}</td>
                            <td>{{ $v->created_at }}</td>
                            <td>{{ $v->updated_at }}</td>
                            <td>{!! $v->trashed() ? "<i class='fas fa-minus-circle red'></i>" : "<i class='fas fa-check-circle green'></i>" !!}</td>
                            <td>

                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        @do('ur_role_edit')
                                            <li><button type="button" class=""
                                                    wire:click="showPermissions({{ $v->id }})">
                                                    {{-- <i class="bi bi-key pointer text-primary table-icons"></i> Show --}}
                                                    Permission
                                                </button></li>


                                            <li><button type="button"
                                                    class=""wire:click="editRole({{ $v->id }})">
                                                    {{-- <i
                                                        class="bi bi-pencil-square {{ $v->trashed() ? 'disabled' : '' }} pointer table-icons"></i> --}}
                                                    Edit Role
                                                </button></li>
                                        @enddo


                                        @do('ur_role_delete')
                                            <li><button type="button" class=""
                                                    wire:click="deleteRole({{ $v->id }})"
                                                    wire:confirm="Do you really want to {{ $v->trashed() ? 'active' : 'de-active' }}?">
                                                    {{-- <i
                                                        class="bi {{ $v->trashed() ? 'bi-arrow-counterclockwise text-success' : 'bi-trash text-danger' }} pointer table-icons"></i> --}}
                                                    Delete Role
                                                </button></li>
                                        @enddo

                                    </ul>
                                </div>


                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex align-items-center gap-2 mt-3">
            {{ $roles->links() }}
        </div>
    </div>
    @do('ur_role_add')
        @if (!$roleMode)
            <div class="cardBox mb-3">
                <div class="card-header">
                    <h3 class="fs-6 mb-3 fw-semibold text-capitalize">{{ $id ? 'Edit' : 'Add' }} Roles</h3>
                </div>
                <form method="post" class="surveyForm">
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label" for="role">Role Name</label>*
                            <input type="text" wire:model.blur='role' class="form-control" id="role"
                                placeholder="Enter Role Name">
                            @error('role')
                                <p class="alert alert-danger">{{ $message }} </p>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button wire:click.prevent="resetForm" class="btn btn-secondary">Cancel</button>
                        <button type="submit" wire:click.prevent="saveUpdateRole" class="orangeBtn">Save</button>
                    </div>
                </form>
            </div>
        @elseif($roleMode)
            <div class="cardBox mb-3">
                <div class="card-header">
                    <h3 class="fs-6 mb-3 fw-semibold text-capitalize">Add/Edit Role permission</h3>
                </div>
                <form method="post" class="" action="{{ route('save.role.permissions') }}">
                    <input type="hidden" name="role_id" value="{{ $id }}" />
                    @csrf
                    <div class="surveyForm mb-3">
                        <div class="form-group">
                            <label class="form-label" for="role">Role</label>*
                            <input type="text" class="form-control disabled" readonly id="role"
                                value="{{ $role->role }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="name">Select minimum permission screen</label><br />
                            <a class="btn btn-danger btn-sm clearPermissionForm">Clear</a>
                        </div>
                    </div>
                    <div class="table-responsive tableDiv2">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" class="globalCheck fs-8"></th>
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
                                            value="m_customer_verbatim"></td>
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
                                            value="ur_user_add"></td>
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
                                            value="ur_role_add"></td>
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
                        <button type="submit" class=" orangeBtn">Save</button>
                    </div>
                </form>
            </div>
        @endif
    @enddo
</section>
