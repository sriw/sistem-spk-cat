<?php 
include '../koneksi.php';
$id_spk = isset($_GET['id_spk']) ? $_GET['id_spk'] : '';
mysql_query("DELETE FROM spk WHERE id_spk='$id_spk'");
?>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data Surat Perintah Kerja (SPK)</h3>
      <a href="tambah-spk.php" style="margin-bottom:20px" class="btn btn-info col-md-0"><span class="glyphicon glyphicon-plus"></span> Tambah SPK</a>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <div class="col-lg-12">
      <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
          <tr>
            <th>No. SPK</th>
            <th>Nama SPK</th>
            <th>No. Batch</th>
            <th>Jumlah Produksi</th>
			      <th>Kode Formula</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $get = mysql_query("SELECT
						  `cat`.`formula_produk`.`kd_formula` AS `kd_formulal`,
						  `cat`.`spk`.`id_spk`,
						  `cat`.`spk`.`nm_spk`,
						  `cat`.`spk`.`no_batch`,
						  `cat`.`spk`.`jml_produksi`
						FROM
						  `cat`.`formula_produk`
						  INNER JOIN `cat`.`spk` ON `cat`.`formula_produk`.`kd_formula` =
						`cat`.`spk`.`kd_formula`");
          while ($tampil=mysql_fetch_array($get)) {
          ?>
          <tr>
            <td><?php echo $tampil['id_spk']; ?></td>
            <td><?php echo $tampil['nm_spk']; ?></td>
            <td><?php echo $tampil['no_batch']; ?></td>
            <td><?php echo $tampil['jml_produksi']; ?></td>
            <td><?php echo $tampil['kd_formulal']; ?></td>
            <td align="center">
              <a href="det-spk.php?id_spk=<?php echo $tampil['id_spk'] ?>" class="btn btn-info btn-sm">Detail</a>
			        <a href="cetak-spk.php?id_spk=<?php echo $tampil['id_spk'] ?>" class="btn btn-info btn-sm">Cetak</a>
            </td>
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
