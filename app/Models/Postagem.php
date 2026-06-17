<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Postagem extends Model
{
    use SoftDeletes;

    protected $table = 'postagens';
    protected $fillable = ['categoria_id', 'autor', 'titulo', 'texto'];

    public function categoria() {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
    public function comentarios() {
        return $this->hasMany(Comentario::class, 'postagem_id');
    }
}
