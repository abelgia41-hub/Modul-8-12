<?php
class akunBank
{
    protected $accountNumber;
    protected $jmlUang;
    protected $nama;

    public function __construct($nomorAkun, $nominal)
    {
        $this->accountNumber = $nomorAkun;
        $this->jmlUang = $nominal;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function tambahUang($nominal)
    {
        $this->jmlUang += $nominal;
    }

    public function kurangiUang($nominal)
    {
        if ($this->jmlUang >= $nominal) {
            $this->jmlUang -= $nominal;
        } else {
            echo "Maaf, saldo tidak mencukupi!<br>";
        }
    }

    public function getJmlUang()
    {
        return $this->jmlUang;
    }

    public function hitungPajak()
    {
        return $this->jmlUang * 0.11;
    }
}