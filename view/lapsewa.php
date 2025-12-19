<?php
include '../koneksi.php';
error_reporting(0);
$id_laporan = $_GET['id_laporan'];
mysql_query("DELETE FROM laporan WHERE id_laporan='$id_laporan'");
?>

<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-6">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data Laporan Produksi</h3>
      <a href="../master/tambah-laporan.php" style="margin-bottom:20px" class="btn btn-info col-md-0"><span class="glyphicon glyphicon-plus"></span> Tambah Laporan</a>
    </div>
    <div class="col-lg-6">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data Laporan Produksi</h3>
      <form action="../laporan/laporan-detil.php" method="POST" enctype="multipart/form-data" class="form-horizontal">
        <div class="form-group row">
          <table border="0">
              <tr>
                <td>Tanggal Awal</td>
                <td>Tanggal Akhir</td>
              </tr>
              <tr>
                <td><input type="date" id="tgl_awal" name="tgl_awal" required></td>
                <td><input type="date" id="tgl_akhir" name="tgl_akhir" required></td>
              </tr>
              <tr>
                <td height="10px"></td>
                <td height="10px"></td>
              </tr>
              <tr>
                <td><button class="btn btn-info col-md-0" name="pilih">Pilih Laporan</button></td>
              </tr>
          </table>
      </form>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <div class="col-lg-12">
      <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
          <tr>
            <th>Id Laporan</th>
            <th>Tanggal</th>
            <th>Id SPK</th>
			      <th>Nama SPK</th>
            <th>No Batch</th>
            <th>Jumlah Produksi</th>
            <th>Keterangan</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $get = mysql_query("SELECT
						  `cat`.`spk`.`nm_spk` AS `nm_spka`,
              `cat`.`spk`.`no_batch` AS `no_batch`,
              `cat`.`spk`.`jml_produksi` AS `jml_produksi`,
						  `cat`.`laporan`.`id_laporan`,
						  `cat`.`laporan`.`tgl`,
						  `cat`.`laporan`.`keterangan`,
						  `cat`.`laporan`.`id_spk`
						FROM
						  `cat`.`spk`
						  INNER JOIN `cat`.`laporan` ON `cat`.`spk`.`id_spk` =
						`cat`.`laporan`.`id_spk`");
          while ($tampil=mysql_fetch_array($get)) {
          ?>
          <tr>
            <td><?php echo $tampil['id_laporan']; ?></td>
            <td><?php echo $tampil['tgl']; ?></td>
            <td align="center"><?php echo $tampil['id_spk']; ?></td>
            <td align="center"><?php echo $tampil['nm_spka']; ?></td>
            <td align="center"><?php echo $tampil['no_batch']; ?></td>
            <td align="center"><?php echo $tampil['jml_produksi']; ?></td>
            <td align="center"><?php echo $tampil['keterangan']; ?></td>
            <td align="center">
              <a href="det-laporan.php?id_laporan=<?php echo $tampil['id_laporan'] ?>" class="btn btn-info btn-sm">Detail</a>
              <!-- <a href="edit-laporan.php?id_laporan=<?php echo $tampil['id_laporan'] ?>" class="btn btn-warning btn-sm">Edit</a> -->
              <a onclick="if(confirm('Apakah anda yakin ingin menghapus data ini?')){ location.href='lapsewa.php?id_laporan=<?php echo $tampil['id_laporan']; ?>' }" class="btn btn-danger btn-sm">Hapus</a>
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
