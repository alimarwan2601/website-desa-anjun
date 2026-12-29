<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageProfile extends Model
{
    protected $fillable = ['village_name', 'district', 'regency', 'email', 'website', 'head_name', 'welcome_title', 'welcome_text', 'history', 'vision', 'mission', 'population_total', 'population_male', 'population_female', 'area_hectares', 'map_image', 'sotk_text'];
}
