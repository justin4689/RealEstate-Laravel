<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    //
      protected $fillable = ['property_id', 'name', 'size'];

    public function property()
    {
        return $this->belongsTo('App\Property');
    }
}
