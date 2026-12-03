<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessImportCrew extends Model
{
    protected $table = 'b0975_crew';

    protected $fillable = ['crew_name', 'role_title', 'station_name', 'skill_name', 'review_on', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}
