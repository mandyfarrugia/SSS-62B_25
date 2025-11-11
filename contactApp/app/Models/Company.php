<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    //Enable Mass Assignment.
    protected $fillable = ['name', 'address', 'website', 'email'];

    //One-to-Many Relationship with Contacts - function can be named anything you like but best to stick to conventions.
    public function contacts() {
        return $this->hasMany(Contact::class); //This instance can have many contacts associated with it.
    }
}
