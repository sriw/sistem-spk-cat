<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
  $idUser   = $_POST['idUser'];
  $nmUser  	= ucwords($_POST['nmUser']);
  $alamat   = ucwords($_POST['alamat']);
  $noTelp	= $_POST['noTelp'];
  $password	= $_POST['password'];
  $bagian	= $_POST['bagian'];

  $update = mysql_query("UPDATE user SET nm_user='$nmUser', alamat='$alamat', no_telp='$noTelp', bagian='$bagian', password='$password' WHERE id_user='$idUser'");
  if ($update) {
    echo "<script>alert('Data BERHASIL di Update!');window.location='user.php';</script>";
  } else {
    echo "<script>alert('Data GAGAL di Update!');window.location='edit-user.php';</script>";
  }
}

?>

<div id="page-wrapper">
  <div class="col-lg-12">
  	<h3></h3>
  </div>

  <?php
  $id_user   = mysql_real_escape_string($_GET['id_user']);
  $det        = mysql_query("SELECT * FROM user WHERE id_user='$id_user'")or die(mysql_error());
  while($d=mysql_fetch_array($det)){
  ?>
  <div class="row">
    <div class="col-lg-12">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>Edit User</strong>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
  	          <form action="edit_user.php" method="POST">
  		          <table class="table">
            			<tr>
            				<th class="col-md-2">ID User</th>
            				<td><input type="text" class="form-control" name="idUser" value="<?php echo $d['id_user'] ?>" readonly></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Nama User</th>
            				<td><input type="text" class="form-control" name="nmUser" value="<?php echo $d['nm_user'] ?>" maxlength="50" required></td>
            			</tr>
            			<tr>
            				<th class="col-md-2">Alamat</th>
            				<td><textarea type="text" rows="3" class="form-control" name="alamat" maxlength="80" required><?php echo $d['alamat'] ?></textarea>
            			</tr>
                  <tr>
            				<th class="col-md-2">No. Telp</th>
            				<td><input type="text" class="form-control" name="noTelp" value="<?php echo $d['no_telp'] ?>" maxlength="13" required></td>
            			</tr>
                  <tr>
            				<th class="col-md-2">password</th>
            				<td><input type="text" class="form-control" name="password" value="<?php echo $d['password'] ?>" maxlength="30" required></td>
            			</tr>
                  <tr>
            				<th class="col-md-2">bagian</th>
            				<td><input type="text" class="form-control" name="bagian" value="<?php echo $d['bagian'] ?>" maxlength="15" required></td>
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
</script>
<!--End of Code JS Validation-->
