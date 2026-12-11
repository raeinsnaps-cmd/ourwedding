<?php

namespace Database\Seeders;

use App\Models\MusicTrack;
use Illuminate\Database\Seeder;

class MusicTrackSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = [
            [
                'title' => 'Gamelan Asmaradana (Adat Jawa)',
                'artist' => 'Karawitan Keraton Ensemble',
                'culture_tag' => 'jawa',
                'file_path' => 'audio/gamelan-asmaradana.wav',
                'duration_seconds' => 11,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Saluang Dendang Kasih (Adat Minang)',
                'artist' => 'Ranah Minang Instrumental',
                'culture_tag' => 'minang',
                'file_path' => 'audio/saluang-minang.wav',
                'duration_seconds' => 10,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Gondang Mangaliat (Adat Batak / Nusantara)',
                'artist' => 'Toba Harmoni Nusantara',
                'culture_tag' => 'batak',
                'file_path' => 'audio/gondang-batak.wav',
                'duration_seconds' => 9,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Serenade Kasih Abadi (Romantis Akustik)',
                'artist' => 'OurWedding Orchestra',
                'culture_tag' => 'romantis',
                'file_path' => 'audio/romantis-nusantara.wav',
                'duration_seconds' => 10,
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($tracks as $track) {
            MusicTrack::updateOrCreate(
                ['file_path' => $track['file_path']],
                $track
            );
        }
    }
}
