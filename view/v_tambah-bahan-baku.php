<?php
include '../koneksi.php';

function autonumber($tabel, $kolom, $lebar=0, $awalan='')
{
    $query= mysql_query("SELECT id_bahan_baku FROM bahan_baku ORDER BY id_bahan_baku DESC LIMIT 1");
    $jumlahrecord = mysql_num_rows($query);
    if($jumlahrecord == 0)
        $nomor=1;
    else
    {
        $row=mysql_fetch_array($query);
        $nomor=intval(substr($row[0],strlen($awalan)))+1;
    }
    if($lebar>0)
        $angka = $awalan.str_pad($nomor,$lebar,"0",STR_PAD_LEFT);
    else
        $angka = $awalan.$nomor;

    return $angka;
}

if (isset($_POST['submit'])) {
  $idBahan = $_POST['idBahan'];
  $nmBahan = ucwords($_POST['nmBahan']);
  $jenis   = ucwords($_POST['jenis']);
  $unit    = $_POST['unit'];
  
    $simpan = mysql_query("INSERT INTO bahan_baku VALUES ('$idBahan', '$nmBahan', '$jenis', '$unit', 'U0000002')");

  if ($simpan) {
    echo "<script>alert('Data BERHASIL di Simpan!');window.location='bahan-baku.php';</script>";
  } else {
    echo "<script>alert('Data BERHASIL di Simpan!');window.location='tambah-bahan-baku.php';</script>";
  }
}
?>
<div id="page-wrapper">
  <div class='row'>
    <div class='col-lg-12'>
      <h3 class="page-header"><span class="glyphicon glyphicon-file"></span> Form Bahan Baku</h3>
    </div>
  </div>

      <div class="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading">
              <strong>Tambah Bahan Baku</strong>
            </div>
            <div class="panel-body">
              <div class="row">
                <div class="col-lg-12">
              <form action="tambah-bahan-baku.php" method="post" enctype="multipart/form-data" class="form-horizontal ">
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">ID Bahan Baku</label>
                  <div class="col-md-3">
                    <input type="text" name="idBahan" class="form-control" value="<?php echo autonumber("cat", "id_bahan_baku", 6, "BB") ?>" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Nama Bahan Baku</label>
                  <div class="col-md-5">
                    <input type="text" name="nmBahan" class="form-control" placeholder="Nama Bahan Baku" maxlength="50" required>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Jenis</label>
                  <div class="col-md-5">
                    <input type="text" name="jenis" class="form-control" placeholder="Jenis" maxlength="50" required>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Unit</label>
                  <div class="col-md-5">
				  <select name="unit" class="form-control" required>
				  <option value="">-Pilih-</option>
					<option value="Kg">Kg</option>
					<option value="Ltr">Ltr</option>
				  </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input"></label>
                  <div class="col-md-5">
                    <a href="bahan-baku.php" type="reset" class="btn btn-default">BATAL</a>
                    <button name="submit" type="submit" class="btn btn-primary">SIMPAN</button>
                  </div>
                </div>
              </form>
            </div>

            </div>
          </div>
        </div>
      </div>
</div>
<!-- /#page-wrapper -->

<!--Code JS Validation-->
<script language='javascript'>
  //validasi angka
  function validAngka(a)
  {
    if(!/^[0-9.]+$/.test(a.value))
    {
      a.value = a.value.substring(0,a.value.length-1000);
    }
  }

  //validasi huruf
  function validHuruf(a)
  {
    if(!/^[a-zA-Z]+$/.test(a.value))
    {
      a.value = a.value.substring(0,a.value.length-1000);
    }
  }
</script>
<!--End of Code JS Validation-->
