<?php

namespace App\Models;

use App\Support\Options;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['email', 'name', 'interest'];

    public function getInterestLabelAttribute(): string
    {
        return Options::label(Options::INTERESTS, $this->interest);
    }
}
