<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Kemahasiswaan extends Model
{
    use HasUuids;
    protected $table = 'kemahasiswaan';
    protected $guarded = [];
}
