<?php include '../koneksi.php'; 

if (isset($_POST['submit'])) {
  $kd_formula           = $_POST['kd_formula'];
  $nm_formula  	        = $_POST['nm_formula'];
  $jum		              = $_POST['jum'];

  $update = mysql_query("UPDATE formula_produk SET nm_formula='$nm_formula', jum='$jum' WHERE kd_formula='$kd_formula'");
  if ($update) {
    echo "<script>alert('Data BERHASIL di Update!');window.location='formula.php';</script>";
  } else {
    echo "<script>alert('Data GAGAL di Update!');window.location='edit-formula.php';</script>";
  }
}

?>
<div id="page-wrapper">
  <div class="col-lg-12">
  	<h3></h3>
  </div>

  <?php
  $kd_formula   = mysql_real_escape_string($_GET['kd_formula']);
  $det        = mysql_query("SELECT * FROM formula_produk WHERE kd_formula='$kd_formula'")or die(mysql_error());
  while($d=mysql_fetch_array($det)){
  ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Edit Formula</strong>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
  	          <form action="edit_formula.php" method="POST">
  		          <table class="table">
            			<tr>
            				<th class="col-md-2">Kode Formula</th>
            				<td><input type="text" class="form-control" name="kd_formula" value="<?php echo $d['kd_formula'] ?>" readonly></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Nama Formula</th>
            				<td><input type="text" class="form-control" name="nm_formula" value="<?php echo $d['nm_formula'] ?>" maxlength="50" required></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Jumlah</th>
            				<td><input type="text" class="form-control" name="jum" value="<?php echo $d['jum'] ?>" maxlength="50" required></td>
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

<!--Code JS Validation-->
<script language='javascript'>
function validAngka(a)
{
  if(!/^[0-9.]+$/.test(a.value))
  {
    a.value = a.value.substring(0,a.value.length-1000);
  }
}
</script>
<!--End of Code JS Validation-->
