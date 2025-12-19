<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
  $idBahan = $_POST['idBahan'];
  $nmBahan = ucwords($_POST['nmBahan']);
  $jenis   = ucwords($_POST['jenis']);
  $unit    = $_POST['unit'];

  $update = mysql_query("UPDATE bahan_baku SET nm_bahan_baku='$nmBahan', jenis='$jenis', unit='$unit' WHERE id_bahan_baku='$idBahan'");
  if ($update) {
    echo "<script>alert('Data BERHASIL di Update!');window.location='bahan-baku.php';</script>";
  } else {
    echo "<script>alert('Data GAGAL di Update!');window.location='bahan-baku.php';</script>";
  }
}

?>

<div id="page-wrapper">
  <div class="col-lg-12">
  	<h3></h3>
  </div>

  <?php
  $id_bahan_baku   = mysql_real_escape_string($_GET['id_bahan_baku']);
  $det        = mysql_query("SELECT * FROM bahan_baku WHERE id_bahan_baku='$id_bahan_baku'")or die(mysql_error());
  while($d=mysql_fetch_array($det)){
  ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Edit Bahan Baku</strong>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
  	          <form action="edit-bahan-baku.php" method="POST">
  		          <table class="table">
            			<tr>
            				<th class="col-md-2">ID Bahan Baku</th>
            				<td><input type="text" class="form-control" name="idBahan" value="<?php echo $d['id_bahan_baku'] ?>" readonly></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Nama Bahan Baku</th>
            				<td><input type="text" class="form-control" name="nmBahan" value="<?php echo $d['nm_bahan_baku'] ?>" maxlength="50" onkeyup="validHuruf(this)" required></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Jenis</th>
            				<td><textarea type="text" rows="3" class="form-control" name="jenis" maxlength="80" required><?php echo $d['jenis'] ?></textarea>
            			</tr>
                  <tr>
            				<th class="col-md-2">Unit</th>
            				<td>
							<select name="unit" class="form-control" required>
							    <option value="">-Pilih-</option>
								<option value="Kg">Kg</option>
								<option value="Ltr">Ltr</option>
							</select>
            			</tr>
            			<tr>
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

<!--Code JS Validation-->
<script language='javascript'>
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
