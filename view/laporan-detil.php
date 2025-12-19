<?php
include '../koneksi.php';
error_reporting(0);
$id_laporan = $_GET['id_laporan'];
mysql_query("DELETE FROM laporan WHERE id_laporan='$id_laporan'");
?>
<?php
if (isset($_POST['pilih'])){
	$tgl_awal = $_POST['tgl_awal'];
	$tgl_akhir = $_POST['tgl_akhir'];
}
?>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-6">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data Laporan Produksi Tanggal</h3>
	  <a href="cetak-sewa.php?id_laporan=<?php echo $tampil['id_laporan'] ."&tgl_awal=" . $tgl_awal . "&tgl_akhir=" . $tgl_akhir;?>"style="margin-bottom:20px" class="btn btn-info col-md-0"><span class ="glyphicon glyphicon-list-alt"></span> Cetak</a>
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
            <th>Keterangan</th>
            <th>Id SPK</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php
          $get = mysql_query("SELECT * FROM laporan WHERE tgl BETWEEN '$tgl_awal' AND '$tgl_akhir'");
          while ($tampil=mysql_fetch_array($get)) {
          ?>
          <tr>
            <td><?php echo $tampil['id_laporan']; ?></td>
            <td><?php echo $tampil['tgl']; ?></td>
            <td align="center"><?php echo $tampil['keterangan']; ?></td>
            <td align="center"><?php echo $tampil['id_spk']; ?></td>
            <td align="center">
              
              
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
