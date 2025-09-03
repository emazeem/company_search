<?php

namespace App\Models\MX;

use Illuminate\Database\Eloquent\Model;
use App\Models\MX\Report;

class State extends Model
{
    //
    protected $connection = 'mx';
    protected $table = 'states';

    public function reports()
    {
        return $this->belongsToMany(Report::class, 'report_state')
            ->withPivot('amount');
    }
}
