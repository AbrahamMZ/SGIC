<?php

namespace App\Events;

use App\Models\Evaluation;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class StudentPerformanceAlert
{
    use Dispatchable, SerializesModels;

    public function __construct(public Evaluation $evaluation) {}
}
