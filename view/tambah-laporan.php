<?php
include '../koneksi.php';

function autonumber($tabel, $kolom, $lebar=0, $awalan='')
{
    $query= mysql_query("SELECT id_laporan FROM laporan ORDER BY id_laporan DESC LIMIT 1");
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
  $idLaporan  = $_POST['idLaporan'];
  $tanggal    = $_POST['tanggal'];
  $keterangan = $_POST['keterangan'];
  $kdFormula  = $_POST['kdFormula'];

  $cekno = mysql_query("SELECT * FROM laporan WHERE id_spk = '$kdFormula'");
  if (mysql_num_rows($cekno) <> 0) {
    echo "<script>alert('SPK Sudah di Input!');window.location='tambah-laporan.php';</script>";
  } else {
    $simpan = mysql_query("INSERT INTO laporan VALUES ('$idLaporan', '$tanggal', '$keterangan', '$kdFormula')");
  }

  if ($simpan) {
    echo "<script>alert('Data BERHASIL di Simpan!');window.location='../laporan/lapsewa.php';</script>";
  } else {
    echo "<script>alert('Data GAGAL di Simpan!');window.location='tambah-laporan.php';</script>";
  }
}
?>

<div id="page-wrapper">
  <div class='row'>
    <div class='col-lg-12'>
      <h3 class="page-header"><span class="glyphicon glyphicon-file"></span> Form Laporan Produksi</h3>
    </div>
  </div>

      <div class="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading">
              <strong>Tambah Laporan Produksi</strong>
            </div>
            <div class="panel-body">
              <div class="row">
                <div class="col-lg-12">
              <form action="tambah-laporan.php" method="POST" enctype="multipart/form-data" class="form-horizontal ">
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Id Laporan</label>
                  <div class="col-md-3">
                    <input type="text" id="id_mobil" name="idLaporan" class="form-control" value="<?php echo autonumber("cat", "id_laporan", 4, "L") ?>" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Tanggal</label>
                  <div class="col-md-5">
                    <input type="date" id="merk" name="tanggal" class="form-control" required>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Keterangan</label>
                  <div class="col-md-6">
                    <textarea rows="3" type="text" name="keterangan" class="form-control" placeholder="Keterangan"></textarea>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Id SPK</label>
                  <div class="col-md-3">
                    <input type="text" id="kdFormula" name="kdFormula" class="form-control" placeholder="Kode Formula" readonly>
                  </div>
                  <button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal">CARI</button>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Nama SPK</label>
                  <div class="col-md-5">
                    <input type="text" id="nmFormula" name="nmFormula" class="form-control" placeholder="Nama Formula" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">No Batch</label>
                  <div class="col-md-5">
                    <input type="text" id="noBatch" name="noBatch" class="form-control" placeholder="No Batch" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Jumlah Produksi</label>
                  <div class="col-md-5">
                    <input type="text" id="jmlProduksi" name="jmlProduksi" class="form-control" placeholder="Jumlah Produksi" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Kode Formula</label>
                  <div class="col-md-5">
                    <input type="text" id="kd" name="kdFormulas" class="form-control" placeholder="Kode Formula" readonly>
                  </div>
                </div>

                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input"></label>
                  <div class="col-md-5">
                    <a href="../laporan/lapsewa.php" type="reset" class="btn btn-default">BATAL</a>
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
<!-- Modal Supir -->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title" id="myModalLabel">Pilih SPK</h4>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-lg-12">
              <div class="table-responsive">
              <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                <thead>
                  <tr>
                    <th>Id SPK</th>
                    <th>Nama SPK</th>
                    <th>No Batch</th>
                    <th>Jumlah Produksi</th>
                    <th>Kode Formula</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $get = mysql_query("SELECT * FROM spk");
                  while ($tampil=mysql_fetch_array($get)) {
                  ?>
                  <tr>
                    <td id='kdFormula_<?php echo $tampil['id_spk'];?>'><?php echo $tampil['id_spk']; ?></td>
                    <td id='nmFormula_<?php echo $tampil['id_spk'];?>'><?php echo $tampil['nm_spk']; ?></td>
                    <td id='noBatch_<?php echo $tampil['id_spk'];?>'><?php echo $tampil['no_batch']; ?></td>
                    <td id='jmlProduksi_<?php echo $tampil['id_spk'];?>'><?php echo $tampil['jml_produksi']; ?></td>
                    <td id='kd_<?php echo $tampil['id_spk'];?>'><?php echo $tampil['kd_formula']; ?></td>
                    <td align="center"><button onclick="pilihSUPIR('<?php echo $tampil['id_spk']; ?>')" class="btn btn-info btn-xs">Pilih</button></td>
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
<!-- End Of Modal -->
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

   function pilihSUPIR(id_spk){
    kdFormula = $('#kdFormula_'+id_spk).html();
    nmFormula = $('#nmFormula_'+id_spk).html();
    noBatch   = $('#noBatch_'+id_spk).html();
    jmlProduksi = $('#jmlProduksi_'+id_spk).html();
    kd = $('#kd_'+id_spk).html();
    $('#kdFormula').val(kdFormula);
    $('#nmFormula').val(nmFormula);
    $('#noBatch').val(noBatch);
    $('#jmlProduksi').val(jmlProduksi);
    $('#kd').val(kd);
    $('#myModal').modal('hide');
  }
</script>
<!--End of Code JS Validation-->
