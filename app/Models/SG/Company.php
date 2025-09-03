<?php

namespace App\Models\SG;

use Illuminate\Database\Eloquent\Model;

use App\Models\SG\Report;

class Company extends Model
{
    //
    protected $connection = 'sg';
    protected $table = 'companies';

    public function reports()
    {
        return $this->hasMany(Report::class, 'id', 'id')->orWhereRaw('1 = 1');
    }
}
