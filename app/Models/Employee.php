<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Employee extends Model
{
   protected $fillable = ['nama', 'umur', 'alamat', 'nomor_telpon'];
   public $timestamps = false;
}
