<?php
include '../koneksi.php';

$tgl    = date('Y-m-d');
function autonumber($tabel, $kolom, $lebar=0, $awalan='')
{
    $query= mysql_query("SELECT id_spk FROM spk ORDER BY id_spk DESC LIMIT 1");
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
  $noSPK   = $_POST['noSPK'];
  $nmSPK  = $_POST['nmSPK'];
  $noBatch = $_POST['noBatch'];
  $jmlProd  = $_POST['jmlProd'];
  $kdFormula = $_POST['kdFormula'];

  if (empty($noSPK) || empty($kdFormula)) {
    echo "<script>alert('Silahkan isi semua data!');window.location='tambah-spk.php';</script>";
  } else {
    $simpan = mysql_query("INSERT INTO spk VALUES('$noSPK', '$nmSPK', '$noBatch', '$jmlProd', '$kdFormula')");
  }

  if ($simpan) {
    echo ";<script>alert('Data SPK Berhasil di Simpan!');window.location='spk.php';</script>";
	//echo "<script>alert('Data SPK Siap di Cetak!');window.location='cetakspk.php?no_spk=$no_spk';</script>";
  } else {
    echo ";<script>alert('Data SPK Gagal di Simpan!');window.location='tambah-spk.php';</script>";
  }
}

?>
<div id="page-wrapper">
  <div class='row'>
    <div class='col-lg-12'>
      <h3 class="page-header"><span class="glyphicon glyphicon-file"></span> Form Surat Perintah Kerja</h3>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Tambah SPK</strong>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
              <form action="tambah-spk.php" method="POST" enctype="multipart/form-data" class="form-horizontal ">
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">No. SPK</label>
                  <div class="col-md-3">
                    <input type="text" name="noSPK" class="form-control" placeholder="Nomor SPK" value="<?php echo autonumber("cat", "id_spk", 5, "SPK") ?>" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Nama SPK</label>
                  <div class="col-md-5">
                    <input type="text" name="nmSPK" class="form-control" placeholder="Nama SPK">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">No Batch</label>
                  <div class="col-md-6">
                    <textarea rows="3" type="text" name="noBatch" class="form-control" placeholder="No Batch"></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Jumlah Produksi</label>
                  <div class="col-md-3">
                    <input type="text" id="text-input" name="jmlProd" class="form-control" placeholder="Jumlah Produksi" maxlength="5" onkeyup="validAngka(this)" required>
                  </div>
                </div>
             <!--<div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Tanggal</label>
                  <div class="col-md-4">
                    <input type="date" name="tgl" class="form-control" value="<?php echo $tgl; ?>" readonly>
                  </div>
                </div> -->

                <hr>

                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Kode Formula</label>
                  <div class="col-md-3">
                    <input type="text" id="kdFormula" name="kdFormula" class="form-control" placeholder="Kode Formula" readonly>
                  </div>
                  <button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal">CARI</button>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Nama Formula</label>
                  <div class="col-md-5">
                    <input type="text" id="nmFormula" name="nmFormula" class="form-control" placeholder="Nama Formula" readonly>
                  </div>
                </div>
                <hr>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input"></label>
                  <div class="col-md-5">
                    <a href="spk.php" type="reset" class="btn btn-default">BATAL</a>
                    <button type="submit" name="submit" class="btn btn-primary">SIMPAN</button>
                  </div>
                </div>
              </form>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Supir -->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Pilih Formula</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-12">
              <div class="table-responsive">
              <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                  <tr>
                    <th>Kode Formula</th>
                    <th>Nama Formula</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $get = mysql_query("SELECT * FROM formula_produk");
                  while ($tampil=mysql_fetch_array($get)) {
                  ?>
                  <tr>
                    <td id='kdFormula_<?php echo $tampil['kd_formula'];?>'><?php echo $tampil['kd_formula']; ?></td>
                    <td id='nmFormula_<?php echo $tampil['kd_formula'];?>'><?php echo $tampil['nm_formula']; ?></td>
                    <td align="center"><button onclick="pilihSUPIR('<?php echo $tampil['kd_formula']; ?>')" class="btn btn-info btn-xs">Pilih</button></td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
  <!-- /#page-wrapper -->

  <!--Code JS Validation-->
  <script language='javascript'>
  function validAngka(a)
  {
    if(!/^[0-9.]+$/.test(a.value))
    {
      a.value = a.value.substring(0,a.value.length-1000);
    }
  }

  //ambil data dari modal supir
  function pilihSUPIR(kd_formula){
    kdFormula = $('#kdFormula_'+kd_formula).html();
    nmFormula = $('#nmFormula_'+kd_formula).html();
    komposisi = $('#komposisi_'+kd_formula).html();
    $('#kdFormula').val(kdFormula);
    $('#nmFormula').val(nmFormula);
    $('#komposisi').val(komposisi);
    $('#myModal').modal('hide');
  }
  
  </script>
  <!--End of Code JS Validation-->
