<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Media;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'teman@fliplay.test'],
            ['name' => 'Teman FlipPlay', 'password' => 'password']
        );

        $mediaItems = [
            ['title' => 'Frieren: Beyond Journey’s End', 'description' => 'Petualangan penyihir elf yang merenungkan arti waktu, persahabatan, dan kenangan.', 'year' => 2023, 'genre' => 'Fantasy', 'episodes' => 28],
            ['title' => 'Demon Slayer', 'description' => 'Tanjiro berjuang menyelamatkan keluarganya dan melindungi manusia dari iblis.', 'year' => 2019, 'genre' => 'Action', 'episodes' => 26],
            ['title' => 'Violet Evergarden', 'description' => 'Seorang mantan prajurit belajar memahami perasaan melalui surat-surat yang ia tulis.', 'year' => 2018, 'genre' => 'Drama', 'episodes' => 13],
            ['title' => 'Haikyu!!', 'description' => 'Tim voli SMA Karasuno mengejar mimpi untuk kembali ke panggung nasional.', 'year' => 2014, 'genre' => 'Sports', 'episodes' => 25],
        ];

        foreach ($mediaItems as $attributes) {
            $media = Media::query()->updateOrCreate(
                ['title' => $attributes['title']],
                $attributes
            );
            $user->media()->syncWithoutDetaching([$media->id]);
        }
    }
}
