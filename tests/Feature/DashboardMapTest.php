<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DashboardMapTest extends TestCase
{
    public function test_dashboard_displays_the_leaflet_map_and_unique_room_photos(): void
    {
        Schema::create('kamars', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor_kamar');
            $table->string('lantai');
            $table->unsignedInteger('harga_bulanan');
            $table->string('status');
            $table->text('catatan')->nullable();
        });

        foreach (range(1, 6) as $number) {
            DB::table('kamars')->insert([
                'nomor_kamar' => 'A-10'.$number,
                'lantai' => 'Lantai 1',
                'harga_bulanan' => 1000000,
                'status' => 'tersedia',
            ]);
        }

        $response = $this->actingAs(new User(['name' => 'Tester']))->get(route('dashboard'));

        $response
            ->assertOk()
            ->assertSee('Lokasi kost')
            ->assertSee('4G7H+W6G, Padasuka, Kec. Cimahi Tengah, Kota Cimahi, Jawa Barat 40531')
            ->assertSee('id="kost-map"', false)
            ->assertSee('leaflet@1.9.4/dist/leaflet.js')
            ->assertSee('setView([-6.8850625, 107.528078125], 17)', false);

        preg_match_all('/<img src="([^"]+)"/', (string) $response->getContent(), $photoMatches);

        $this->assertSame(6, count(array_unique($photoMatches[1])));
    }
}
