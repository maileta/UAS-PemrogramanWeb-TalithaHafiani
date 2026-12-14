<?php
require_once __DIR__ . '/TransaksiLaundry.php';

class Laundry
{
    private array $transaksi = [];

    // Property private menerapkan encapsulation.
    public function setTransaksi(array $data): void
    {
        $this->transaksi = $data;
    }

    public function getTransaksi(): array
    {
        return $this->transaksi;
    }

    // Method untuk menambah pesanan sekaligus menjalankan validasi.
    public function tambahTransaksi(array $data): array
    {
        $nama = trim($data['nama'] ?? '');
        $telepon = trim($data['telepon'] ?? '');
        $layanan = $data['layanan'] ?? '';
        $berat = (float)($data['berat'] ?? 0);

        // Logika/validasi 1: nama tidak boleh kosong.
        if ($nama === '') {
            return ['tipe' => 'danger', 'pesan' => 'Nama pelanggan wajib diisi.'];
        }

        // Logika/validasi 2: nomor HP harus berupa angka dan panjang wajar.
        if (!preg_match('/^[0-9]{10,15}$/', $telepon)) {
            return ['tipe' => 'danger', 'pesan' => 'Nomor HP harus berisi 10-15 digit angka.'];
        }

        // Logika/validasi 3: berat harus lebih dari 0 dan maksimal 100 kg.
        if ($berat <= 0 || $berat > 100) {
            return ['tipe' => 'danger', 'pesan' => 'Berat cucian harus lebih dari 0 dan maksimal 100 kg.'];
        }

        $harga = $this->tentukanHarga($layanan);
        if ($harga === 0) {
            return ['tipe' => 'danger', 'pesan' => 'Jenis layanan tidak valid.'];
        }

        $id = 1;
        foreach ($this->transaksi as $item) {
            if ($item['id'] >= $id) {
                $id = $item['id'] + 1;
            }
        }

        $pesanan = new TransaksiLaundry($id, $nama, $telepon, $layanan, $berat, $harga);
        $this->transaksi[] = $pesanan->keArray();

        return ['tipe' => 'success', 'pesan' => 'Pesanan berhasil ditambahkan. Total biaya: Rp ' . number_format($pesanan->getTotal(), 0, ',', '.')];
    }

    // switch-case digunakan untuk menentukan harga layanan per kilogram.
    private function tentukanHarga(string $layanan): int
    {
        switch ($layanan) {
            case 'Cuci Kering':
                return 5000;
            case 'Cuci Setrika':
                return 7000;
            case 'Setrika':
                return 4000;
            default:
                return 0;
        }
    }

    public function ubahStatus(int $id, string $status): array
    {
        // Validasi status dengan switch-case.
        switch ($status) {
            case 'Diproses':
            case 'Selesai':
            case 'Diambil':
                break;
            default:
                return ['tipe' => 'danger', 'pesan' => 'Status tidak dikenal.'];
        }

        foreach ($this->transaksi as $index => $item) {
            if ($item['id'] === $id) {
                $this->transaksi[$index]['status'] = $status;
                return ['tipe' => 'success', 'pesan' => 'Status pesanan berhasil diperbarui.'];
            }
        }

        return ['tipe' => 'danger', 'pesan' => 'Pesanan tidak ditemukan.'];
    }

    public function hapusTransaksi(int $id): array
    {
        foreach ($this->transaksi as $index => $item) {
            if ($item['id'] === $id) {
                unset($this->transaksi[$index]);
                $this->transaksi = array_values($this->transaksi);
                return ['tipe' => 'success', 'pesan' => 'Pesanan berhasil dihapus.'];
            }
        }
        return ['tipe' => 'danger', 'pesan' => 'Pesanan tidak ditemukan.'];
    }

    public function hitungPendapatanSelesai(): float
    {
        $total = 0;
        foreach ($this->transaksi as $item) {
            if ($item['status'] === 'Selesai' || $item['status'] === 'Diambil') {
                $total += $item['total'];
            }
        }
        return $total;
    }

    public function hitungBerdasarkanStatus(string $status): int
    {
        $jumlah = 0;
        foreach ($this->transaksi as $item) {
            if ($item['status'] === $status) {
                $jumlah++;
            }
        }
        return $jumlah;
    }
}
