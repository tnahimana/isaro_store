<?php

namespace App\Models;

use App\Models\Admin\Admin;
use App\Models\Doctor\Doctor;
use App\Models\Manager\Manager;
use App\Models\Employee\Employee;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'role_id',
         'admin_id',
         'manager_id',
         'employee_id',
         'doctor_id',
         'session_id',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function manager(){
        return $this->belongsTo(Manager::class);
    }
    public function admin(){
        return $this->belongsTo(Admin::class);
    }
    public function employee(){
        return $this->belongsTo(Employee::class);
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
