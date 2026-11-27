<?php

namespace Tests\Feature;

use Tests\TestCase;

class KpopStoreTest extends TestCase
{
  
    public function test_halaman_katalog_berhasil_diakses()
    {
        $response = $this->get('/kpop-store');

        $response->assertStatus(200);
        $response->assertSee('K-Pop Store');
        $response->assertSee('BTS - Album');
    }

   
    public function test_transaksi_produk_berhasil_dihitung()
    {
        $response = $this->get(
            '/kpop-store/transaksi/PRD-001?jumlah=1'
        );

        $response->assertStatus(200);
        $response->assertSee('225.000');
        $response->assertSee('Transaksi berhasil dihitung!');
    }

    
    public function test_transaksi_produk_stok_habis()
    {
        $response = $this->get(
            '/kpop-store/transaksi/PRD-003?jumlah=1'
        );

        $response->assertStatus(200);
        $response->assertSee('Stok produk sedang habis.');
    }

    
    public function test_produk_tidak_ditemukan_menampilkan_error_404()
    {
        $response = $this->get(
            '/kpop-store/uji-error-404/PRD-999'
        );

        $response->assertStatus(404);
    }

    
    public function test_jumlah_pembelian_nol_ditolak()
    {
        $response = $this->get(
            '/kpop-store/transaksi/PRD-001?jumlah=0'
        );

        $response->assertStatus(200);
        $response->assertSee(
            'Jumlah pembelian harus lebih dari 0.'
        );
    }

    
    public function test_jumlah_pembelian_melebihi_stok_ditolak()
    {
        $response = $this->get(
            '/kpop-store/transaksi/PRD-001?jumlah=11'
        );

        $response->assertStatus(200);
        $response->assertSee(
            'Jumlah pembelian melebihi stok tersedia.'
        );
    }

}
