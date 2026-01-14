<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Parket;
use App\Models\Zaliha;
use App\Models\Porudzbina;
use App\Models\Evidencija;
use App\Models\Azuriranje;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'ime_prezime' => 'Administator Korisnik',
            'broj_telefona' => '0612345670',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        
        User::factory()->create([
            'name' => 'kupac',
            'email' => 'kupac@example.com',
            'ime_prezime' => 'Jovan Jovanovic',
            'broj_telefona' => '0612345671',
            'role' => 'kupac',
            'password' => bcrypt('password'),
        ]);

       
        User::factory()->create([
            'name' => 'vozac',
            'email' => 'vozac@example.com',
            'ime_prezime' => 'Misa Misic',
            'broj_telefona' => '0612345672',
            'role' => 'vozac',
            'password' => bcrypt('password'),
        ]);

        
        User::factory()->create([
            'name' => 'magacioner',
            'email' => 'magacioner@example.com',
            'ime_prezime' => 'Dragan Dragovic',
            'broj_telefona' => '0612345673',
            'role' => 'magacioner',
            'password' => bcrypt('password'),
        ]);

        // Kreiraj parkete
        $parkets = Parket::factory()->count(10)->create();

        // Kreiraj zalihe za svaki parket
        foreach ($parkets as $parket) {
            Zaliha::factory()->create([
                'parket_id' => $parket->id,
            ]);
        }

        // Kreiraj porudzbine sa postojecim korisnicima
        $kupac = User::where('role', 'kupac')->first();
        $vozac = User::where('role', 'vozac')->first();
        $zalihas = Zaliha::all();

        foreach ($zalihas->take(5) as $zaliha) {
            Porudzbina::create([
                'zaliha_id' => $zaliha->id,
                'kupac_id' => $kupac->id,
                'vozac_id' => $vozac->id,
                'status' => fake()->randomElement(["kreirana","u_transportu","isporucena","neuspesna"]),
                'adresa_isporuke' => fake()->address(),
                'porucena_kolicina' => fake()->randomFloat(2, 1, 100),
            ]);
        }

        // Kreiraj evidencije sa magacionerom
        $magacioner = User::where('role', 'magacioner')->first();
        foreach ($zalihas->take(5) as $zaliha) {
            Evidencija::create([
                'radnik_id' => $magacioner->id,
                'zaliha_id' => $zaliha->id,
                'vreme_azuriranja' => now(),
            ]);
        }

        // Kreiraj azuriranja sa postojecim vlasnikom
        foreach ($parkets->take(5) as $parket) {
            Azuriranje::create([
                'parket_id' => $parket->id,
                'vlasnik_id' => User::where('role', 'admin')->first()->id,
                'polje' => fake()->word(),
                'stara_vrednost' => fake()->word(),
                'nova_vrednost' => fake()->word(),
                'vreme_azuriranja' => now(),
            ]);
        }
    }
}
