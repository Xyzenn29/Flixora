<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Film;
use App\Models\Showtime;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create Regular User for Testing
        User::create([
            'name' => 'John Doe',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Create Sample Films
        $films = [
            [
                'title' => 'Inception',
                'genre' => 'Sci-Fi, Thriller',
                'duration' => 148,
                'poster' => 'https://picsum.photos/400/600?random=1',
                'trailer_url' => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'synopsis' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'year' => 2010,
            ],
            [
                'title' => 'The Dark Knight',
                'genre' => 'Action, Crime, Drama',
                'duration' => 152,
                'poster' => 'https://picsum.photos/400/600?random=2',
                'trailer_url' => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'synopsis' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests.',
                'year' => 2008,
            ],
            [
                'title' => 'Interstellar',
                'genre' => 'Sci-Fi, Adventure',
                'duration' => 169,
                'poster' => 'https://picsum.photos/400/600?random=3',
                'trailer_url' => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'synopsis' => 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity\'s survival.',
                'year' => 2014,
            ],
            [
                'title' => 'The Matrix',
                'genre' => 'Sci-Fi, Action',
                'duration' => 136,
                'poster' => 'https://picsum.photos/400/600?random=4',
                'trailer_url' => 'https://www.youtube.com/watch?v=vKQi3bBA1y8',
                'synopsis' => 'A computer hacker learns from mysterious rebels about the true nature of his reality and his role in the war against its controllers.',
                'year' => 1999,
            ],
            [
                'title' => 'Oppenheimer',
                'genre' => 'Biography, Drama, History',
                'duration' => 180,
                'poster' => 'https://picsum.photos/400/600?random=5',
                'trailer_url' => 'https://www.youtube.com/watch?v=uYPbbksJxIg',
                'synopsis' => 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.',
                'year' => 2023,
            ],
            [
                'title' => 'Dune: Part Two',
                'genre' => 'Sci-Fi, Adventure',
                'duration' => 166,
                'poster' => 'https://picsum.photos/400/600?random=6',
                'trailer_url' => 'https://www.youtube.com/watch?v=Way9Dexny3w',
                'synopsis' => 'Paul Atreides unites with Chani and the Fremen while seeking revenge against the conspirators who destroyed his family.',
                'year' => 2024,
            ],
        ];

        foreach ($films as $filmData) {
            $film = Film::create($filmData);

            // Create showtimes for each film
            $dates = ['2025-10-17', '2025-10-18', '2025-10-19', '2025-10-20'];
            $times = ['10:00:00', '13:00:00', '16:00:00', '19:00:00', '21:00:00'];
            $studios = ['Studio 1', 'Studio 2', 'Studio 3'];

            for ($i = 0; $i < 3; $i++) {
                Showtime::create([
                    'film_id' => $film->id,
                    'date' => $dates[array_rand($dates)],
                    'time' => $times[array_rand($times)],
                    'studio' => $studios[array_rand($studios)],
                    'price' => rand(50000, 100000),
                ]);
            }
        }
    }
}
