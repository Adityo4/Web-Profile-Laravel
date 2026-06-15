<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Testimonial extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['partner_name', 'role', 'rating', 'content', 'is_visible'];
}
