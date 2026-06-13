<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workplace extends Model
{
    protected $fillable = ['name', 'order'];

    protected static function booted(): void
    {
        static::creating(function ($wp) {
            if (is_null($wp->order)) {
                $wp->order = 0;
            }
        });
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
