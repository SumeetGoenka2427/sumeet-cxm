<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Roles</h3>
                    </div>
                    <div class="card-body">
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
                                        <td>{{ $v->role }}</td>
                                        <td>{{ $v->created_at }}</td>
                                        <td>{{ $v->updated_at }}</td>
                                        <td>{!! $v->trashed() ? "<i class='fas fa-minus-circle red'></i>" : "<i class='fas fa-check-circle green'></i>" !!}</td>
                                        <td>
                                            @do('ur_role_edit')
                                                <i class="bi bi-key pointer text-primary table-icons"
                                                    wire:click="showPermissions({{ $v->id }})"></i>
                                                <i class="bi bi-pencil-square {{ $v->trashed() ? 'disabled' : '' }} pointer table-icons"
                                                    wire:click="editRole({{ $v->id }})"></i>
                                            @enddo
                                            @do('ur_role_delete')
                                                <i class="bi {{ $v->trashed() ? 'bi-arrow-counterclockwise text-success' : 'bi-trash text-danger' }} pointer table-icons"
                                                    wire:click="deleteRole({{ $v->id }})"
                                                    wire:confirm="Do you really want to {{ $v->trashed() ? 'active' : 'de-active' }}?"></i>
                                            @enddo
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
                    <div class="card-footer clearfix">
                        {{ $roles->links() }}
                    </div>
                </div>
            </div>
            @do('ur_role_add')
                @if (!$roleMode)
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">{{ $id ? 'Edit' : 'Add' }} Roles</h3>
                            </div>
                            <form method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="role">Role Name</label>*
                                        <input type="text" wire:model.blur='role' class="form-control" id="role"
                                            placeholder="Enter Role Name">
                                        @error('role')
                                            <p class="alert alert-danger">{{ $message }} </p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button wire:click.prevent="resetForm" class="btn btn-danger">Cancel</button>
                                    <button type="submit" wire:click.prevent="saveUpdateRole"
                                        class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @elseif($roleMode)
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Add/Edit Role permission</h3>
                            </div>
                            <form method="post" action="{{ route('save.role.permissions') }}">
                                <input type="hidden" name="role_id" value="{{ $id }}" />
                                @csrf
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="role">Role</label>*
                                        <input type="text" class="form-control disabled" readonly id="role"
                                            value="{{ $role->role }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="name">Select minimum permission screen</label><br />
                                        <a class="btn btn-danger btn-sm clearPermissionForm">Clear</a>
                                    </div>
                                    <div class="form-group">
                                        <table class="table table-border">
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
                                            <tr class="section-head">
                                                <th><input type="checkbox" class="section-check" data-check="m_"></th>
                                                <th>Master</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td><input type="checkbox" data-check="m_" class="checkAll"></td>
                                                <td>Survey Dashboard</td>
                                                <td><input type="checkbox" data-check="m_" class="checkAll"
                                                        value="m_survey_dashboard"></td>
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
                                                <td><input type="checkbox" data-check="m_" class="checkAll"
                                                        value="m_benchmarking"></td>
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
                                                <td><input type="checkbox" data-check="m_" class="checkAll"
                                                        value="m_nps_search"></td>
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
                                                <td><input type="checkbox" data-check="m_" class="checkAll"
                                                        value="m_nps_glance"></td>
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
                                                <th><input type="checkbox" class="section-check" data-check="ur_"></th>
                                                <th>User Management</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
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
                                        </table>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button wire:click.prevent="resetForm" class="btn btn-danger">Cancel</button>
                                    <button type="submit" class="btn btn-success">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endif
            @enddo
        </div>
    </div>
</section>
