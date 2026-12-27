<?php

namespace Database\Seeders;

use App\Enums\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/** Fictional demo data. The accounts share a public password, so this must never run in production. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new RuntimeException('Demo accounts have a public password: do not seed production.');
        }
        [$admin, $lina, $omar, $guest] = collect([
            ['Admin Démo', 'admin@evenxt.test', 'admin'],
            ['Lina Bennis', 'organisatrice@evenxt.test', 'organizer'],
            ['Omar Saidi', 'organisateur@evenxt.test', 'organizer'],
            ['Sara Démo', 'client@evenxt.test', 'attendee'],
        ])->map(function (array $u) {
            $user = User::factory()->create(['name' => $u[0], 'email' => $u[1], 'password' => 'password']);
            $user->assignRole($u[2]);

            return $user;
        })->all();
        $crowd = User::factory(12)->create()->each->assignRole('attendee');

        $rows = [
            [$lina, 'Nuit du jazz au bord de l’eau', Category::Concert, 5, '20:30', 3, 'Marina, Tanger', 150, 220, 'Trois groupes se relaient face à la mer. Places assises, restauration sur place.'],
            [$omar, 'Premiers pas en JavaScript', Category::Workshop, 9, '10:00', 3, 'Médiathèque, Rabat', 0, 24, 'Un atelier pour débuter, sans prérequis. Apportez votre ordinateur, on s’occupe du reste.'],
            [$lina, 'Le Bourgeois gentilhomme', Category::Show, 12, '19:00', 2, 'Théâtre municipal, Fès', 120, 300, 'La comédie de Molière dans une mise en scène courte et vive.'],
            [$omar, 'Concevoir des sites accessibles', Category::Conference, 16, '14:00', 3, 'Espace Atlas, Casablanca', 80, 140, 'Contrastes, clavier, lecteurs d’écran : ce qu’il faut vérifier avant de mettre en ligne.'],
            [$lina, '10 km de la corniche', Category::Sport, 21, '08:00', 3, 'Corniche, Al Hoceïma', 60, 500, 'Parcours plat le long de la mer. Dossard à retirer dès 7 h.'],
            [$lina, 'Oud et percussions', Category::Concert, 26, '21:00', 2, 'Palais des arts, Marrakech', 180, 160, 'Un duo acoustique autour du répertoire andalou.'],
            [$omar, 'Photographier avec son téléphone', Category::Workshop, 31, '15:00', 2, 'Jardin d’essais, Rabat', 40, 16, 'Lumière, cadrage et retouche simple, en extérieur.'],
            [$lina, 'Soirée courts métrages', Category::Show, 37, '20:00', 2, 'Salle du port, Tanger', 30, 90, 'Huit films de jeunes réalisateurs, suivis d’un échange avec la salle.'],
            [$omar, 'Matériaux et construction durable', Category::Conference, 44, '09:30', 7, 'École d’ingénieurs, Meknès', 0, 200, 'Une journée de présentations sur les structures légères et le bois.'],
        ];
        foreach ($rows as $i => [$owner, $title, $category, $days, $time, $hours, $location, $price, $capacity, $text]) {
            $start = now()->addDays($days)->setTimeFromTimeString($time);
            $event = $owner->events()->create([
                'title' => $title, 'description' => $text, 'category' => $category, 'date_start' => $start, 'date_end' => $start->copy()->addHours($hours),
                'location' => $location, 'price' => $price, 'capacity' => $capacity,
            ]);
            foreach ($crowd->take(4 + ($i * 5) % 9) as $n => $user) {
                Ticket::factory()->create(['user_id' => $user->id, 'event_id' => $event->id, 'price' => $price, 'quantity' => 1 + ($n + $i) % 3, 'paid_at' => now()->subHours($n + 1), 'created_at' => now()->subHours($n + 1)]);
            }
            if ($i < 2) {
                Ticket::factory()->create(['user_id' => $guest->id, 'event_id' => $event->id, 'price' => $price, 'quantity' => 2]);
            }
        }
    }
}
