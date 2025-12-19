<?php

class Database
{
  // Properties
  var $host = 'localhost';
  var $user = 'root';
  var $pass = '';
  var $db   = 'cat';
  var $koneksi; // Deklarasi property koneksi

  function __construct()
  {
    // Koneksi ke database
    $this->koneksi = mysqli_connect($this->host, $this->user, $this->pass, $this->db);

    // Cek koneksi
    if (!$this->koneksi) {
      die("Koneksi database gagal: " . mysqli_connect_error());
    }

    // Set charset (opsional tapi disarankan)
    mysqli_set_charset($this->koneksi, "utf8");

    echo "Koneksi database berhasil!"; // Hapus ini di production
  }
}

// Buat instance database - HANYA di file yang memanggil, bukan di dalam class
// $evoting = new Database();