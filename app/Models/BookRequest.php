<?php

namespace App\Models;


class BookRequest extends ApplicationModel
{
    protected $attributes = ['status' => 'pending'];

    protected $fillable = ['member_id', 'book_title', 'author', 'reason', 'status'];

    public function member() { return $this->belongsTo(LibraryMember::class, 'member_id'); }
}
