<?php
class TransaksiLaundry
{
    private int $id;
    private string $nama;
    private string $telepon;
    private string $layanan;
    private float $berat;
    private int $hargaPerKg;
    private string $status;

    public function __construct(int $id, string $nama, string $telepon, string $layanan, float $berat, int $hargaPerKg)
    {
        $this->id = $id;
        $this->nama = $nama;
        $this->telepon = $telepon;
        $this->layanan = $layanan;
        $this->berat = $berat;
        $this->hargaPerKg = $hargaPerKg;
        $this->status = 'Diproses';
    }

    // Method menghitung total harga.
    public function getTotal(): float
    {
        return $this->berat * $this->hargaPerKg;
    }

    // Method mengubah object menjadi array agar mudah disimpan di session.
    public function keArray(): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'telepon' => $this->telepon,
            'layanan' => $this->layanan,
            'berat' => $this->berat,
            'harga_per_kg' => $this->hargaPerKg,
            'total' => $this->getTotal(),
            'status' => $this->status
        ];
    }
}
