<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeekCash extends Model
{
    protected $table = 'week_cashes';

    protected $fillable = ['week_of', 'expect_in', 'expect_out', 'actual_note'];

    protected $casts = ['week_of' => 'date', 'expect_in' => 'decimal:2', 'expect_out' => 'decimal:2'];
}
