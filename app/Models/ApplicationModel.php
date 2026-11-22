<?php

namespace App\Models;

use App\Models\Concerns\HasRecordLifecycle;
use Illuminate\Database\Eloquent\Model;

abstract class ApplicationModel extends Model
{
    use HasRecordLifecycle;
}
