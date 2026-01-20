<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavModel extends Model
{
    protected $table = 'navbar_settings_table';
    protected $fillable = ['site_name', 'logo_path'];
}
