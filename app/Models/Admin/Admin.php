<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admins';

    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'email',
        'username',
        'document_type',
        'document_number',
        'DOB',
        'phone_number',
        'role_id',
        'password',
    ];
    public function user(){
        return $this->hasMany(User::class);
    }
}
