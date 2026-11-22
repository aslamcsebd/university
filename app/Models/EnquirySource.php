<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class EnquirySource extends ApplicationModel {
    use HasUuids;
    protected $fillable = ['name'];
}
