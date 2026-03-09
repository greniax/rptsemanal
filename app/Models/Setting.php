<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'app_name',
        'primary_color',
        'secondary_color',
        'success_color',
        'warning_color',
        'danger_color',
        'info_color',
        'font_family',
        'logo_path',
    ];
}
