<?php

namespace App\Livewire\Auth;

use App\Models\RolePermission;
use App\Models\User;
use App\Models\UserPermission;
use App\Models\UserRole;
use Exception;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Validate;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;

class Users extends Component
{
    #[Validate('required', message: "Please Enter Name")]
    public $name;

    #[Validate('required|string|min:6', message: "Please Enter Passowrd")]
    public $password;

    #[Validate('required', message: "Please Choose Role")]
    public $role;

    public $id;

    public $roleMode;
    public $permissions;
    public $user;

    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->name = "";
        $this->password = "";
        $this->role = 1;
        $this->id = null;
        $this->roleMode = false;
        $this->permissions = [];
    }

    public function render()
    {
        $roles = UserRole::orderBy('role', 'asc')->pluck('role', 'id');
        $users = User::with(['role_name'])->orderBy('name', 'asc')->withTrashed()->paginate(10);
        return view('livewire.auth.users', compact(['roles', 'users']))->extends('layouts.new-app');
    }

    public function saveUpdateUser()
    {
        // $this->validate([
        //     'name' => 'required',
        //     'user_name' => 'required',
        //     'role' => 'required',
        //     'id' => 'required',
        // ]);
        try {
            $insert_array = ['role' => $this->role, 'name' => $this->name,];
            if ($this->id == null) {
                $insert_array['password'] = Hash::make($this->password);
            }
            $user = User::updateOrCreate(['id' => $this->id], $insert_array);
            if ($this->id == null) {
                $roles = RolePermission::where('role_id', $this->role)->pluck('permission', 'id');
                $dataArray = [];
                foreach ($roles as $key => $value) {
                    $dataArray[] = [
                        "user_id" => $user->id,
                        "permission" => $value
                    ];
                }
                UserPermission::insert($dataArray);
            }
            if ($this->password) {
                User::where('id', $user->id)->update(['password' => Hash::make($this->password)]);
            }

            $this->alert('success', 'Saved');
            $this->resetForm();
        } catch (Exception $e) {
            $this->alert('error', $e->getMessage());
        }
    }

    public function editUser($id)
    {
        if ($id) {
            try {
                $user = User::whereId($id)->with(['role_name'])->withTrashed()->firstOrFail();
                if (!$user->trashed()) {
                    $this->id = $id;
                    $this->name = $user->name;
                    // $this->password = $user->password;
                    $this->role = $user->role;
                }
            } catch (Exception $e) {
                $this->alert('error', $e->getMessage());
            }
        } else {
            $this->alert('error', 'Too few arguments or required data missing.');
        }
    }

    public function deleteUser($id)
    {
        if ($id) {
            try {
                $user = User::whereId($id)->withTrashed()->firstOrFail();
                $user->trashed() ? $user->restore() : $user->delete();
                $this->alert('success', 'User Toggled.');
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
        $user = User::whereId($id)->withTrashed()->firstOrFail();
        if (!$user->trashed()) {
            $this->user = $user;
            $this->id = $id;
            $this->roleMode = true;
            $this->permissions = array_values(UserPermission::where('user_id', $id)->pluck('permission', 'id')->toArray());
        }
    }

    public function resetForm()
    {
        $this->reset(['name', 'role', 'id', 'password']);
    }
}
