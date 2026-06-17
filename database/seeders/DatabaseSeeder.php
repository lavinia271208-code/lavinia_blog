<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Postagem;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $c1 = Categoria::create(['nome' => 'Web Design']);
        $c2 = Categoria::create(['nome' => 'Tutorials']);
        $c3 = Categoria::create(['nome' => 'CSS']);

        Postagem::create([
            'categoria_id' => $c1->id,
            'autor' => 'anônimo',
            'titulo' => 'Welcome to Blog Post!',
            'texto' => 'Science is an enterprise that should be cherished as an activity of the free human mind...'
        ]);

        Postagem::create([
            'categoria_id' => $c3->id,
            'autor' => 'Roger',
            'titulo' => 'Post 2',
            'texto' => 'Science is an enterprise that should be cherished as an activity...'
        ]);
        Postagem::factory()->count(5)->hasComentarios(2)->create();
    }
}
