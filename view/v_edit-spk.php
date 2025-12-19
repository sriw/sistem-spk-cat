<?php include '../koneksi.php'; 

if (isset($_POST['submit'])) {
  $id_spk   = $_POST['id_spk'];
  $nm_spk  	= $_POST['nm_spk'];
  $no_batch   = $_POST['no_batch'];
  $jml_produksi		= $_POST['jml_produksi'];
  $kd_formula		= $_POST['kd_formula'];

  $update = mysql_query("UPDATE spk SET nm_spk='$nm_spk', no_batch='$no_batch', jml_produksi='$jml_produksi', kd_formula='$kd_formula' WHERE id_spk='$id_spk'");
  if ($update) {
    echo "<script>alert('Data BERHASIL di Update!');window.location='spk.php';</script>";
  } else {
    echo "<script>alert('Data GAGAL di Update!');window.location='edit-spk.php';</script>";
  }
}

?>
<div id="page-wrapper">
  <div class="col-lg-12">
  	<h3></h3>
  </div>

  <?php
  $id_spk   = mysql_real_escape_string($_GET['id_spk']);
  $det        = mysql_query("SELECT * FROM spk WHERE id_spk='$id_spk'")or die(mysql_error());
  while($d=mysql_fetch_array($det)){
  ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Edit SPK</strong>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
  	          <form action="edit-spk.php" method="POST">
  		          <table class="table">
            			<tr>
            				<th class="col-md-2">ID SPK</th>
            				<td><input type="text" class="form-control" name="id_spk" value="<?php echo $d['id_spk'] ?>" readonly></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Nama SPK</th>
            				<td><input type="text" class="form-control" name="nm_spk" value="<?php echo $d['nm_spk'] ?>" maxlength="50" required></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">No Batch</th>
            				<td><input type="text" class="form-control" name="no_batch" value="<?php echo $d['no_batch'] ?>" maxlength="50" required></td>
            			</tr>
                  <tr>
            				<th class="col-md-2">Jumlah Produksi</th>
            				<td><input type="text" class="form-control" name="jml_produksi" value="<?php echo $d['jml_produksi'] ?>" maxlength="13" onkeyup="validAngka(this)" required></td>
            			</tr>
                  <tr>
            				<th class="col-md-2">Kode Formula</th>
            				<td><input type="text" class="form-control" id="kd_formula" name="kd_formula" value="<?php echo $d['kd_formula'] ?>" maxlength="13" onkeyup="validAngka(this)" required readonly></td>
                    <td><button type="button" class="btn btn-default" data-toggle="modal" data-target="#myModal">CARI</button></td>
            			</tr>
            				<td></td>
            				<td>
                      <button type="submit" name="submit" class="btn btn-primary">SIMPAN</button>
                    </td>
            			</tr>
            		</table>
            	</form>
            	<?php } ?>
            </div>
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
                <tbody id="show_data">
                  <?php
                  $get = mysql_query("SELECT * FROM formula_produk");
                  while ($tampil=mysql_fetch_array($get)) {
                  ?>
                  <tr>
                    <td id='kd_formula<?php echo $tampil['kd_formula'];?>'><?php echo $tampil['kd_formula']; ?></td>
                    <td id='nm_formula<?php echo $tampil['kd_formula'];?>'><?php echo $tampil['nm_formula']; ?></td>
                    <td align="center"><button class="btn btn-info btn-xs item-edit" onclick="pilih('<?php echo $tampil['kd_formula']; ?>')" data-kdformula="<?php echo $tampil['kd_formula'];?>">Pilih</button></td>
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

<!--Code JS Validation-->
<script language='javascript'>
function validAngka(a)
{
  if(!/^[0-9.]+$/.test(a.value))
  {
    a.value = a.value.substring(0,a.value.length-1000);
  }
}

//ambil data dari modal supir - Javascript native
function pilih(kd_formula){
    var varKdFormula = kd_formula;
    
    $('#kd_formula').val(varKdFormula);
    $('#myModal').modal('hide');
  }

</script>

<!--End of Code JS Validation-->
