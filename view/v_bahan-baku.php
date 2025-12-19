<?php include '../koneksi.php';

$id_bahan_baku = $_GET['id_bahan_baku'];
mysql_query("DELETE FROM bahan_baku WHERE id_bahan_baku='$id_bahan_baku'");
?>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data Bahan Baku</h3>
      <a href="tambah-bahan-baku.php" style="margin-bottom:20px" class="btn btn-info col-md-0"><span class="glyphicon glyphicon-plus"></span> Tambah Bahan Baku</a>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <div class="col-lg-12">
      <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
          <tr>
            <th>ID Bahan Baku</th>
            <th>Nama Bahan Baku</th>
            <th>Jenis</th>
			<th>Unit</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $get = mysql_query("SELECT * FROM bahan_baku");
          while ($tampil=mysql_fetch_array($get)) {
          ?>
          <tr>
            <td><?php echo $tampil['id_bahan_baku']; ?></td>
            <td><?php echo $tampil['nm_bahan_baku']; ?></td>
            <td><?php echo $tampil['jenis']; ?></td>
            <td><?php echo $tampil['unit']; ?></td>
            <td align="center">
              <a href="edit-bahan-baku.php?id_bahan_baku=<?php echo $tampil['id_bahan_baku']; ?>" class="btn btn-warning btn-sm">Edit</a>
              <a onclick="if(confirm('Apakah anda yakin ingin menghapus data ini?')){ location.href='bahan-baku.php?id_bahan_baku=<?php echo $tampil['id_bahan_baku']; ?>' }" class="btn btn-danger btn-sm">Hapus</a>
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
