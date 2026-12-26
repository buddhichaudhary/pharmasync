<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Season extends Model
{
    protected $table = 'seasons';
    protected $primaryKey = 'season_id';
    public $timestamps = false;
    protected $fillable = ['name', 'start_month', 'end_month'];
}
