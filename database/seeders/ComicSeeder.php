<?php

namespace Database\Seeders;

use App\Models\Comic;
use App\Models\Genre;
use Illuminate\Database\Seeder;

class ComicSeeder extends Seeder
{
   public function run(): void
{
    // 1. Lookup rows FIRST, each held in a variable
    $a = Genre::create(['name' => 'Action']);
    $b = Genre::create(['name' => 'Adventure']);
    $c = Genre::create(['name' => 'Thriller']);
    $d = Genre::create(['name' => 'Horror']);

    // ==========================================
    // 1. 5 ACTION COMICS ($a)
    // ==========================================
    Comic::create([
        'title'        => 'Attack on Titan',
        'author'       => 'Hajime Isayama',
        'year'         => 2009,
        'price'        => 14.99,
        'genre_id'     => $a->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Demon Slayer: Kimetsu no Yaiba',
        'author'       => 'Koyoharu Gotouge',
        'year'         => 2016,
        'price'        => 10.99,
        'genre_id'     => $a->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Jujutsu Kaisen',
        'author'       => 'Gege Akutami',
        'year'         => 2018,
        'price'        => 11.50,
        'genre_id'     => $a->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'My Hero Academia',
        'author'       => 'Kohei Horikoshi',
        'year'         => 2014,
        'price'        => 9.99,
        'genre_id'     => $a->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Bleach',
        'author'       => 'Tite Kubo',
        'year'         => 2001,
        'price'        => 10.00,
        'genre_id'     => $a->id,
        'is_completed' => true,
    ]);

    // ==========================================
    // 2. 5 ADVENTURE COMICS ($b)
    // ==========================================
    Comic::create([
        'title'        => 'One Piece Rising Sun',
        'author'       => 'Eiichiro Oda',
        'year'         => 1997,
        'price'        => 9.99,
        'genre_id'     => $b->id,
        'is_completed' => false,
    ]);

    Comic::create([
        'title'        => 'Naruto',
        'author'       => 'Masashi Kishimoto',
        'year'         => 1999,
        'price'        => 11.99,
        'genre_id'     => $b->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Hunter x Hunter',
        'author'       => 'Yoshihiro Togashi',
        'year'         => 1998,
        'price'        => 12.00,
        'genre_id'     => $b->id,
        'is_completed' => false,
    ]);

    Comic::create([
        'title'        => 'Fullmetal Alchemist',
        'author'       => 'Hiromu Arakawa',
        'year'         => 2001,
        'price'        => 13.50,
        'genre_id'     => $b->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Fairy Tail',
        'author'       => 'Hiro Mashima',
        'year'         => 2006,
        'price'        => 9.50,
        'genre_id'     => $b->id,
        'is_completed' => true,
    ]);

    // ==========================================
    // 3. 5 THRILLER COMICS ($c)
    // ==========================================
    Comic::create([
        'title'        => 'Death Note',
        'author'       => 'Tsugumi Ohba',
        'year'         => 2003,
        'price'        => 12.50,
        'genre_id'     => $c->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Monster',
        'author'       => 'Naoki Urasawa',
        'year'         => 1994,
        'price'        => 15.00,
        'genre_id'     => $c->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'The Promised Neverland',
        'author'       => 'Kaiu Shirai',
        'year'         => 2016,
        'price'        => 10.50,
        'genre_id'     => $c->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Erased',
        'author'       => 'Kei Sanbe',
        'year'         => 2012,
        'price'        => 12.99,
        'genre_id'     => $c->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Tomodachi Game',
        'author'       => 'Mikoto Yamaguchi',
        'year'         => 2013,
        'price'        => 11.00,
        'genre_id'     => $c->id,
        'is_completed' => false,
    ]);

    // ==========================================
    // 4. 5 HORROR COMICS ($d)
    // ==========================================
    Comic::create([
        'title'        => 'Chainsaw Man',
        'author'       => 'Tatsuki Fujimoto',
        'year'         => 2018,
        'price'        => 13.99,
        'genre_id'     => $d->id,
        'is_completed' => false,
    ]);

    Comic::create([
        'title'        => 'Uzumaki',
        'author'       => 'Junji Ito',
        'year'         => 1998,
        'price'        => 16.50,
        'genre_id'     => $d->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Tomie',
        'author'       => 'Junji Ito',
        'year'         => 1987,
        'price'        => 15.99,
        'genre_id'     => $d->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Tokyo Ghoul',
        'author'       => 'Sui Ishida',
        'year'         => 2011,
        'price'        => 12.00,
        'genre_id'     => $d->id,
        'is_completed' => true,
    ]);

    Comic::create([
        'title'        => 'Mieruko-chan',
        'author'       => 'Tomoki Izumi',
        'year'         => 2018,
        'price'        => 11.00,
        'genre_id'     => $d->id,
        'is_completed' => false,
    ]);
}
}