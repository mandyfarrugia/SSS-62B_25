<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'phone', 'email', 'address'];

    //Many-to-One relationship with Company
    public function company() {
        return $this->belongsTo(Company::class); //This instance can only belong to one company.
    }
}
