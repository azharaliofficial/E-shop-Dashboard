<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class Register extends Authenticatable
{
    //
    use Notifiable;
    protected $table = 'users_registers';
    protected $fillable = [ 
        'fullname',
        'username',
        'email',
        'identity',
        'password',
        'role'
    ];
    protected $hidden = [
        'password', '_token',
    ];
   
}
