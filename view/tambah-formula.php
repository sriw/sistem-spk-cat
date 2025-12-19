<?php
// Turn off error reporting
error_reporting(0);
?>
<?php
include '../koneksi.php';
$tgl    = date('Y-m-d');

$kd_formula = $_GET['kd_formula'];
mysql_query("DELETE FROM temp_formula WHERE kd_formula='$kd_formula'");
if (isset($_POST['tambah'])) {
  $kdFormula  = $_POST['kdFormula'];
  $kdBahan   = $_POST['kdBahan'];
  $nmBahan	 = $_POST['nmBahan'];
  $jenis     = $_POST['jenis'];
  $unit      = $_POST['unit'];
  $jumlah    = $_POST['jumlah'];

  $tambah   = mysql_query("INSERT INTO temp_formula VALUES('$kdFormula', '$kdBahan', '$nmBahan', '$jenis','$unit','$jumlah')");
  
	/* $stok_lama = mysql_fetch_array(mysql_query("SELECT stok FROM bahan_baku"));
	$stok_update = $stok_lama - $stok;
	$hasil = mysql_query("UPDATE bahan_baku set stok='$stok_update' WHERE id_bahan_baku='$kdBahan' "); */
}

if (isset($_POST['submit'])) {
  $getsp     = mysql_fetch_array(mysql_query("SELECT kd_formula FROM temp_formula"));
  $geturpek     = mysql_fetch_array(mysql_query("SELECT id_bahan_baku FROM temp_formula"));
  $getjumlah   = mysql_fetch_array(mysql_query("SELECT jumlah FROM temp_formula"));
  $kdForm    = $_POST['kdForm'];
  $nmForm   = $_POST['nmForm'];
  $jumlah  = $_POST['jumlah'];
  

  if (empty($nmForm) || empty($jumlah)) {
    echo "<script>alert('Silahkan isi semua data!');window.location:'tambah-formula.php';</script>";
  } else {
    $simpan   = mysql_query("INSERT INTO formula_produk VALUES ('$kdForm', '$nmForm','$jumlah')");
  }

  if ($simpan) {
    $simdet  = mysql_query("SELECT * FROM temp_formula");
    while ($r=mysql_fetch_row($simdet)) {
      
      mysql_query("INSERT INTO detil_formula VALUES ('$r[1]','$r[0]','$r[5]')");
    }
    //
    //window.location='tambah-spsk.php';
    mysql_query("TRUNCATE TABLE temp_formula");
    //echo "<script>alert('Data SP Siap di Cetak!');window.location='sp.php';</script>";
	echo "<script>alert('Data Berhasil Disimpan!');window.location='formula.php';</script>";
  } else {
    echo "<script>alert('Data GAGAL Disimpan!');window.location='tambah-formula.php';</script>";
	mysql_query("TRUNCATE TABLE temp_formula");
  }
}

?>

<?php
    $query = mysql_query ("SELECT max(kd_formula) as maxNo FROM formula_produk");
		$hasil = mysql_fetch_array($query);
		//$maxid = 0;
		$maxid = $hasil['maxNo'];
		$noUrut = (int) substr($maxid, 1,7);
		$noUrut++;
		$char = "F";
		  $fix = $char.sprintf('%07s', $noUrut);
          ?>

<div id="page-wrapper">
  <div class='row'>
    <div class='col-lg-12'>
      <h3 class="page-header"><span class="glyphicon glyphicon-file"></span> Form Formula Produk</h3>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Tambah Formula Produk</strong>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
			  
             
			
              <form action="tambah-formula.php" method="POST" enctype="multipart/form-data" class="form-horizontal ">
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Kode Bahan Baku</label>
                  <div class="col-md-3">
                    <input type="text" id="kdBahan" name="kdBahan" class="form-control" placeholder="Kode Bahan Baku" readonly>
                    <input type="hidden" id="kdFormula" name="kdFormula" class="form-control" value="<?php echo $fix; ?>" readonly>
                  </div>
                  <button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal">CARI</button>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Nama Bahan Baku</label>
                  <div class="col-md-5">
                    <input type="text" id="nmBahan" name="nmBahan" class="form-control" placeholder="Nama Bahan Baku" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Jenis</label>
                  <div class="col-md-4">
                    <input type="text" id="jenis" name="jenis" class="form-control" placeholder="Jenis" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Unit</label>
                  <div class="col-md-4">
                    <input type="text" id="unit" name="unit" class="form-control" placeholder="Unit" readonly>
                  </div>
                </div>
				        <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Jumlah</label>
                  <div class="col-md-5">
                    <input type="text" id="jumlah" name="jumlah" class="form-control" placeholder="Jumlah">
                  </div>
				        <button name="tambah" type="submit" id="tambah" class="btn btn-default">TAMBAH</button>
                </div>

                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input"></label>
                <div class="col-md-10 table-responsive">
                  <table class="table">
                    <tr>
                      <th>No.</th>
                      <th>Kode Formula</th>
                      <th>Kode Bahan</th>
                      <th>Nama Bahan</th>
                      <th>Jenis</th>
                      <th>Unit</th>
                      <th>Jumlah</th>
                      <th>Opsi</th>
                    </tr>
                    <tr>
                      <?php
                      $query_jumlah = mysql_query("SELECT SUM(jumlah) FROM temp_formula");
                      $no = 1;
                      $get = mysql_query("SELECT * FROM temp_formula");
                      while ($tampil=mysql_fetch_array($get)) {
                      ?>
                      <td><?php echo $no++; ?></td>
                      <td><?php echo $tampil['kd_formula']; ?></td>
                      <td><?php echo $tampil['id_bahan_baku']; ?></td>
                      <td><?php echo $tampil['nama_bahan']; ?></td>
                      <td><?php echo $tampil['jenis']; ?></td>
                      <td><?php echo $tampil['unit']; ?></td>
                      <td><?php echo $tampil['jumlah']; ?></td>
                      <td><a onclick="{ location.href='tambah-formula.php?kd_formula=<?php echo $tampil['kd_formula']; ?>' }" class="btn btn-danger btn-xs">Hapus</a></td>
                    </tr>
                    <?php } ?>
                  </table>
                </div>
              </div>
              </form>
 
              <hr>
			  <form action="tambah-formula.php" method="POST" enctype="multipart/form-data" class="form-horizontal ">
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Kode Formula</label>
                  <div class="col-md-3">
                    <input type="text" id="kdForm" name="kdForm" class="form-control" placeholder="Kode Formula" value="<?php echo $fix ?>" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Nama Formula</label>
                  <div class="col-md-3">
                    <input type="text" id="nmForm" name="nmForm" class="form-control" placeholder="Nama Formula">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input">Jumlah</label>
                  <div class="col-md-5">
                    <?php
                        $qry_jumlah_a=mysql_query("SELECT SUM(jumlah) FROM temp_formula");
                        $data_a=mysql_fetch_array($qry_jumlah_a);
                        $jumlah_nilai_a=$data_a[0];
                    ?>
                    <input type="text" id="jumlah" name="jumlah" class="form-control" placeholder="Jumlah" value="<?php echo $jumlah_nilai_a ?>" readonly>
                  </div>
                </div>

                <hr>
                <div class="form-group row">
                  <label class="col-md-2 form-control-label" for="text-input"></label>
                  <div class="col-md-5">
                    <a href="formula.php" type="reset" class="btn btn-default">BATAL</a>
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


<!-- Modal -->
              <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Pilih Bahan Baku</h4>
                    </div>
                    <div class="modal-body">
                      <div class="row">
                        <div class="col-lg-12">
                          <div class="table-responsive">
                          <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                              <tr>
                                <th>Kode Bahan</th>
                                <th>Nama Bahan</th>
                                <th>Jenis</th>
                                <th>Unit</th>
                                <th>Opsi</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php
                              $get = mysql_query("SELECT * FROM bahan_baku WHERE id_bahan_baku NOT IN (SELECT id_bahan_baku FROM temp_formula)");
                              while ($tampil=mysql_fetch_array($get)) {
                              ?>
                              <tr>
                                <td id='kdBahan_<?php echo $tampil['id_bahan_baku'];?>'><?php echo $tampil['id_bahan_baku']; ?></td>
                                <td id='nmBahan_<?php echo $tampil['id_bahan_baku'];?>'><?php echo $tampil['nm_bahan_baku']; ?></td>
                                <td id='jenis_<?php echo $tampil['id_bahan_baku'];?>'><?php echo $tampil['jenis']; ?></td>
                                <td id='unit_<?php echo $tampil['id_bahan_baku'];?>'><?php echo $tampil['unit']; ?></td>
                                <td><button onclick="pilihMobil('<?php echo $tampil['id_bahan_baku']; ?>')" class="btn btn-info btn-xs">Pilih</button></td>
                              </tr>
                              <?php } ?>

                            </tbody>
                          </table>
                        </div>
                          <!-- /.table-responsive -->
                        </div>
                        <!-- /.col-lg-12 -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>

  <!-- Modal Penyewa -->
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

  //hitung untuk jenis bayar
  /*function bayar(){
      jns_bayar = $('#jns_bayar').val();
      jml_bayar = $('#jml_bayar').html();
      total_harga = $('#subtotal').val();
      total_bayar = 0;
      if(jns_bayar == 1){
        total_bayar = total_harga * 0.5;
      }else if(jns_bayar == 2){
        total_bayar = total_harga;
      }
      $('#jml_bayar').val(total_bayar);
  }*/
  
  function totalharga1(){
      /*jumlah = $("#jumlah").val();
      harga = $("#harga").val();
      total = $("#total").val();
	    total = 0;
      total = jumlah * harga;
	  
      $('#total').val(total);*/
  }

  function tharga(){
      var jumlah      = parseInt($("#jumlah").val());
      var harga = parseInt($("#harga").val());
      var total      = (jumlah*harga);
      $("#total").val(total);
  }

  //hitung harga sewa, supir, dan lama sewa
  /*function tharga(){
      var harga  = parseInt($("#harga").val());
      var jumlah = parseInt($("#jumlah").val());
      var total      = (harga*jumlah);
      $("#total").val(total);
  }*/

  //fungsi lama sewa dari tanggal
  /*function total_hari(){
	    date_1 = $('#tgl_mulai').val();
	    date_2 = $('#tgl_selesai').val();
			var date1 = new Date(date_1);
			var date2 = new Date(date_2);
			var timeDiff = Math.abs(date2.getTime() - date1.getTime());
			var diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24));
      // if(diffDays == 0){
      //   diffDays = 1;
      // }
			var x = diffDays * parseInt('<?php echo $subtotal['jml']; ?>');
      $('#lama_sewa').val(diffDays);
	    $('#subtotal').val(x);
	}*/

  //ambil data dari modal mobil
  function pilihMobil(id_bahan_baku){
  	kdBahan = $('#kdBahan_'+id_bahan_baku).html();
  	nmBahan     = $('#nmBahan_'+id_bahan_baku).html();
  	jenis   = $('#jenis_'+id_bahan_baku).html();
    stok    = $('#stok_'+id_bahan_baku).html();
    unit    = $('#unit_'+id_bahan_baku).html();
  	$('#kdBahan').val(id_bahan_baku);
  	$('#nmBahan').val(nmBahan);
  	$('#jenis').val(jenis);
    $('#stok').val(stok);
    $('#unit').val(unit);
    $('#myModal').modal('hide');
  }

  //ambil data dari modal penyewa
  function pilihPenyewa(id_penyewa){
    id_penyewa    = $('#id_penyewa_'+id_penyewa).html();
    nama_penyewa  = $('#nama_penyewa_'+id_penyewa).html();
    no_ktpsim     = $('#no_ktpsim_'+id_penyewa).html();
    alamat_penyewa= $('#alamat_penyewa_'+id_penyewa).html();
    telp_penyewa  = $('#telp_penyewa_'+id_penyewa).html();
    $('#id_penyewa').val(id_penyewa);
    $('#nama_penyewa').val(nama_penyewa);
    $('#no_ktpsim').val(no_ktpsim);
    $('#myModal2').modal('hide');
  }
  </script>
  <!--End of Code JS Validation-->
