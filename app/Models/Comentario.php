<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comentario extends Model
{
    use SoftDeletes;

    protected $table = 'comentarios';
    protected $fillable = ['postagem_id', 'autor', 'texto'];

    public function postagem() {
        return $this->belongsTo(Postagem::class, 'postagem_id');
    }
}
