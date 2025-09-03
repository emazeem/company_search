<?php

namespace App\Models\SG;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $connection = 'sg';
    protected $table = 'reports';
}
