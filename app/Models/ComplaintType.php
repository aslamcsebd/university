<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class ComplaintType extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['name'];
}
