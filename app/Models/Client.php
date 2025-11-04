<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Support\Str;


class Client extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';
    

protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = (string) Str::uuid();
            }
        });
    }
    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'user_id',
        
    ];

    /**
     * Relation inverse vers User.
     */
    public function user()
    {

        return $this->belongsTo(User::class);
    }
    public function comptes(){
        return $this->hasMany(Compte::class);
    }
}