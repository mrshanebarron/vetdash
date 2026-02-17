<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Campaign;
use App\Models\Client;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Campaigns
        $campaigns = [
            ['name' => 'Spring Pet Wellness Check', 'platform' => 'meta', 'status' => 'active', 'budget' => 2500, 'spent' => 1847.30, 'impressions' => 48200, 'clicks' => 1205, 'conversions' => 67, 'ctr' => 2.50, 'cpc' => 1.53, 'cost_per_conversion' => 27.57, 'start_date' => now()->subDays(21)],
            ['name' => 'Emergency Vet Services', 'platform' => 'google', 'status' => 'active', 'budget' => 3000, 'spent' => 2156.80, 'impressions' => 31400, 'clicks' => 1884, 'conversions' => 94, 'ctr' => 6.00, 'cpc' => 1.14, 'cost_per_conversion' => 22.94, 'start_date' => now()->subDays(30)],
            ['name' => 'Puppy First Visit Special', 'platform' => 'meta', 'status' => 'active', 'budget' => 1500, 'spent' => 923.50, 'impressions' => 35600, 'clicks' => 890, 'conversions' => 41, 'ctr' => 2.50, 'cpc' => 1.04, 'cost_per_conversion' => 22.52, 'start_date' => now()->subDays(14)],
            ['name' => 'Dental Month Promotion', 'platform' => 'meta', 'status' => 'completed', 'budget' => 1800, 'spent' => 1800, 'impressions' => 52300, 'clicks' => 1307, 'conversions' => 78, 'ctr' => 2.50, 'cpc' => 1.38, 'cost_per_conversion' => 23.08, 'start_date' => now()->subDays(60), 'end_date' => now()->subDays(30)],
            ['name' => 'Google Local Services', 'platform' => 'google', 'status' => 'active', 'budget' => 2000, 'spent' => 1432.00, 'impressions' => 22800, 'clicks' => 1368, 'conversions' => 52, 'ctr' => 6.00, 'cpc' => 1.05, 'cost_per_conversion' => 27.54, 'start_date' => now()->subDays(45)],
            ['name' => 'Cat Owner Retargeting', 'platform' => 'meta', 'status' => 'paused', 'budget' => 800, 'spent' => 412.60, 'impressions' => 18700, 'clicks' => 374, 'conversions' => 15, 'ctr' => 2.00, 'cpc' => 1.10, 'cost_per_conversion' => 27.51, 'start_date' => now()->subDays(35)],
        ];

        foreach ($campaigns as $c) {
            Campaign::create($c);
        }

        // Clients with pets and source attribution
        $petNames = ['Max', 'Luna', 'Charlie', 'Bella', 'Buddy', 'Lucy', 'Cooper', 'Daisy', 'Rocky', 'Molly', 'Duke', 'Sadie', 'Bear', 'Maggie', 'Tucker', 'Chloe', 'Milo', 'Zoey', 'Oliver', 'Lily', 'Leo', 'Nala', 'Simba', 'Stella', 'Winston', 'Ruby', 'Finn', 'Rosie', 'Thor', 'Poppy'];
        $humanNames = ['Erik Lindström', 'Anna Svensson', 'Lars Johansson', 'Sofia Andersson', 'Magnus Karlsson', 'Elsa Nilsson', 'Oskar Ek', 'Freja Berg', 'Gustaf Lund', 'Ida Holm', 'Viktor Strand', 'Maja Nyberg', 'Nils Blom', 'Saga Dahl', 'Axel Nordin', 'Alma Sjöberg', 'Hugo Hedberg', 'Astrid Öberg', 'Felix Palm', 'Ebba Kraft', 'Emil Roos', 'Klara Viklund', 'Filip Gren', 'Wilma Åberg', 'Albin Falk', 'Tilda Lind', 'Theodor Hall', 'Elvira Nyman', 'Ludvig Moberg', 'Signe Wik'];
        $petTypes = ['dog', 'dog', 'dog', 'cat', 'cat', 'dog', 'dog', 'cat', 'dog', 'dog', 'dog', 'cat', 'dog', 'cat', 'dog', 'cat', 'cat', 'dog', 'cat', 'dog', 'cat', 'cat', 'dog', 'dog', 'dog', 'cat', 'dog', 'rabbit', 'dog', 'cat'];
        $sources = ['meta_ad', 'google_ad', 'meta_ad', 'referral', 'google_ad', 'walk_in', 'meta_ad', 'website', 'google_ad', 'meta_ad', 'referral', 'google_ad', 'meta_ad', 'walk_in', 'website', 'meta_ad', 'google_ad', 'referral', 'meta_ad', 'google_ad', 'walk_in', 'website', 'meta_ad', 'google_ad', 'referral', 'meta_ad', 'google_ad', 'website', 'meta_ad', 'referral'];
        $campaignNames = ['Spring Pet Wellness Check', 'Emergency Vet Services', 'Puppy First Visit Special', null, 'Google Local Services', null, 'Cat Owner Retargeting', null, 'Emergency Vet Services', 'Spring Pet Wellness Check', null, 'Google Local Services', 'Dental Month Promotion', null, null, 'Spring Pet Wellness Check', 'Emergency Vet Services', null, 'Puppy First Visit Special', 'Google Local Services', null, null, 'Dental Month Promotion', 'Emergency Vet Services', null, 'Cat Owner Retargeting', 'Google Local Services', null, 'Spring Pet Wellness Check', null];

        $services = ['checkup', 'vaccination', 'dental', 'surgery', 'grooming', 'emergency'];
        $revenues = ['checkup' => [85, 120], 'vaccination' => [65, 95], 'dental' => [250, 450], 'surgery' => [800, 2500], 'grooming' => [45, 85], 'emergency' => [200, 600]];

        for ($i = 0; $i < 30; $i++) {
            $firstVisit = now()->subDays(rand(5, 90));
            $visits = rand(1, 8);
            $ltv = rand(85, 600) * $visits / 2;

            $client = Client::create([
                'name' => $humanNames[$i],
                'email' => strtolower(str_replace(' ', '.', $humanNames[$i])) . '@email.se',
                'phone' => '+46 70 ' . rand(100, 999) . ' ' . rand(10, 99) . ' ' . rand(10, 99),
                'pet_name' => $petNames[$i],
                'pet_type' => $petTypes[$i],
                'source' => $sources[$i],
                'campaign_name' => $campaignNames[$i],
                'status' => $i < 25 ? 'active' : ($i < 28 ? 'new' : 'inactive'),
                'visits' => $visits,
                'lifetime_value' => $ltv,
                'first_visit' => $firstVisit,
                'last_visit' => $firstVisit->copy()->addDays(rand(0, 30)),
            ]);

            // Create appointments for each client
            for ($j = 0; $j < $visits; $j++) {
                $service = $services[array_rand($services)];
                $rev = rand($revenues[$service][0], $revenues[$service][1]);
                Appointment::create([
                    'client_id' => $client->id,
                    'service' => $service,
                    'revenue' => $rev,
                    'status' => $j < $visits - 1 ? 'completed' : (['completed', 'completed', 'completed', 'scheduled'])[rand(0, 3)],
                    'date' => $firstVisit->copy()->addDays($j * rand(7, 21)),
                ]);
            }
        }
    }
}
