<?php include '../koneksi.php';

$id_user = $_GET['id_user'];
mysql_query("DELETE FROM user WHERE id_user='$id_user'");
?>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data User</h3>
      <a href="tambah-user.php" style="margin-bottom:20px" class="btn btn-info col-md-0"><span class="glyphicon glyphicon-plus"></span> Tambah User</a>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <div class="col-lg-12">
      <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
          <tr>
            <th>ID User</th>
            <th>Nama User</th>
            <th>Alamat</th>
            <th>No. Telp</th>
			<th>Bagian</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $get = mysql_query("SELECT * FROM user");
          while ($tampil=mysql_fetch_array($get)) {
          ?>
          <tr>
            <td><?php echo $tampil['id_user']; ?></td>
            <td><?php echo $tampil['nm_user']; ?></td>
            <td><?php echo $tampil['alamat']; ?></td>
            <td><?php echo $tampil['no_telp']; ?></td>
            <td><?php echo $tampil['bagian']; ?></td>
            <td align="center">
              <a href="edit_user.php?id_user=<?php echo $tampil['id_user']; ?>" class="btn btn-warning btn-sm">Edit</a>
              <a onclick="if(confirm('Apakah anda yakin ingin menghapus data ini?')){ location.href='user.php?id_user=<?php echo $tampil['id_user']; ?>' }" class="btn btn-danger btn-sm">Hapus</a>
            </td>
          </tr>
          <?php } ?>

        </tbody>
      </table>
      <!-- /.table-responsive -->
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
</div>
<!-- /#page-wrapper -->
