<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReadingPlanChapter extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    public function plan()
    {
        return $this->belongsTo(ReadingPlan::class, 'reading_plan_id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
