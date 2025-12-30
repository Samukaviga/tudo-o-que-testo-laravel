<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    /** @use HasFactory<\Database\Factories\ProductFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $fillable = ['title', 'owner_id', 'code', 'released'];

    protected $casts = [
        'code' => 'hashed'
    ];


    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    protected function title(): Attribute
    {
        return new Attribute(get: fn($value) => ucfirst($value));
    }

    //SCOPE
    public function scopeReleased(Builder $builder)
    {
        $builder->where('released', '=', true);
    }
}
