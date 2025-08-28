<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['name','status','image'];

    // Accessor para mostrar la imagen como data URI en las vistas
    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) return null;
        $base64 = base64_encode($this->image);
        return "data:image/png;base64,{$base64}";
    }
}
