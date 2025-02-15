<?php

namespace App\Livewire\Auth;

use App\Models\RolePermission;
use App\Models\UserRole;
use Exception;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;

class Roles extends Component
{

    #[Validate('required', message: "Please Enter Role Name")]
    public $role;

    public $roleMode;
    public $permissions;
    public $id;

    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->role = "";
        $this->id = 0;
        $this->roleMode = false;
        $this->permissions = [];
    }

    public function render()
    {
        $roles = UserRole::orderBy('role', 'asc')->withTrashed()->paginate(10);
        return view('livewire.auth.roles', compact(['roles']))->extends('layouts.new-app');
    }

    public function saveUpdateRole()
    {
        $this->validate();
        try {
            UserRole::updateOrCreate(['id' => $this->id], ['role' => $this->role]);
            $this->alert('success', 'Saved');
            $this->resetForm();
        } catch (Exception $e) {
            $this->alert('error', $e->getMessage());
        }
    }

    public function editRole($id)
    {
        if ($id) {
            try {
                $role = UserRole::whereId($id)->withTrashed()->firstOrFail();
                if (!$role->trashed()) {
                    $this->id = $id;
                    $this->role = $role->role;
                }
            } catch (Exception $e) {
                $this->alert('error', $e->getMessage());
            }
        } else {
            $this->alert('error', 'Too few arguments or required data missing.');
        }
    }

    public function deleteRole($id)
    {
        if ($id) {
            try {
                $role = UserRole::whereId($id)->withTrashed()->firstOrFail();
                $role->trashed() ? $role->restore() : $role->delete();
                $this->alert('success', 'Role Toggled.');
            } catch (Exception $e) {
                $this->alert('error', $e->getMessage());
            }
            $this->resetForm();
        } else {
            $this->alert('error', 'Too few arguments or required data missing.');
        }
    }

    public function showPermissions($id)
    {
        $role = UserRole::whereId($id)->withTrashed()->firstOrFail();
        if(!$role->trashed()){
            $this->role = $role;
            $this->id = $id;
            $this->roleMode = true;
            $this->permissions = array_values(RolePermission::where('role_id', $id)->pluck('permission', 'id')->toArray());
        }
    }

    public function resetForm()
    {
        $this->reset(['role', 'id']);
    }
}
