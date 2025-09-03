<?php

namespace App\Models\MX;


use Illuminate\Database\Eloquent\Model;
use App\Models\MX\State;

class Company extends Model
{
    protected $connection = 'mx';
    protected $table = 'companies';

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function reports()
    {
        return $this->belongsToMany(
            Report::class,
            'report_state',
            'state_id',
            'report_id',
            'state_id',
            'id'
        )->withPivot('amount');
    }
}
