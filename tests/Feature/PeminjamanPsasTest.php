<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PeminjamanPsasTest extends TestCase
{
    use DatabaseTransactions;

    public function test_psas_minimum_data_database_objects_and_petugas_laporan(): void
    {
        $this->assertGreaterThanOrEqual(5, Kategori::count());
        $this->assertGreaterThanOrEqual(25, Alat::count());
        $this->assertGreaterThanOrEqual(10, User::count());
        $this->assertGreaterThanOrEqual(20, Peminjaman::count());

        $denda = DB::selectOne("SELECT fn_hitung_denda('2026-11-01'::date, '2026-11-06'::date) AS denda");
        $this->assertSame(4000, (int) $denda->denda);

        $petugas = User::where('role', 'petugas')->firstOrFail();
        $this->actingAs($petugas)
            ->get(route('petugas.laporan.index'))
            ->assertStatus(200)
            ->assertSee('Alat Paling Banyak Menimbulkan Denda')
            ->assertSee('Utilization Rate Tiap Alat (30 Hari)');
    }
}
