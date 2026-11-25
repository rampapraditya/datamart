<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Ppkp extends Model
{
    use HasUuids;
    protected $table = 'ppkp';
    protected $guarded = [];
}
