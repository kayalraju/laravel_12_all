<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deperment extends Model
{
    protected $fillable = ['name'];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
