<?php
class Mahasiswa
{
    private $nim, $matkul;
    public $nama;

    public function setData($nim, $nama, $mataKuliah)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->mataKuliah = $mataKuliah;
    }

    public function getData()
    {
        return [
            "nim" => $this->nim,
            "nama" => $this->nama,
            "mataKuliah" => $this->mataKuliah
        ];
    }
}
?>