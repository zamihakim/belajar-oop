<?php
class MahasiswaTransfer extends Mahasiswa
{
    private $daftar_nilai, $ipk = 0, $ttl_sks = 0, $ttl_bobot = 0;
    private $bobot = ['A' => 4, 'B' => 3, 'C' => 2];

    public function __construct($daftar_nilai)
    {
        $this->daftar_nilai = $daftar_nilai;
        $this->getIPK(); // Hitung IPK saat objek dibuat
        $this->status = 'Tidak Aktif'; // Mengubah status yang diwarisi dari parent
    }

    public function getIPK()
    {
        if (!empty($this->daftar_nilai)) {
            foreach ($this->daftar_nilai as $data) {
                $this->ttl_sks += $data['sks'];
                $this->ttl_bobot += $data['sks'] * $this->bobot[$data['nilai']];
            }
            $this->ipk = $this->ttl_bobot / $this->ttl_sks;
        }
        return $this->ipk;
    }

    public function getData()
    {
        // Menggabungkan data dasar dari parent dengan data IPK dari child
        return array_merge(parent::getData(), [
            "daftar_nilai" => $this->daftar_nilai,
            "ipk" => $this->ipk,
        ]);
    }
}