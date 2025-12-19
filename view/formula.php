<?php
include '../koneksi.php';
$kd_formula = isset($_GET['kd_formula']) ? $_GET['kd_formula'] : '';
mysql_query("DELETE FROM formula_produk WHERE kd_formula='$kd_formula'");
?>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h3 class="page-header"><span class="glyphicon glyphicon-briefcase"></span> Data Formula</h3>
      <a href="tambah-formula.php" style="margin-bottom:20px" class="btn btn-info col-md-0"><span class="glyphicon glyphicon-plus"></span> Tambah Formula</a>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <div class="row">
    <div class="col-lg-12">
      <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
        <thead>
          <tr>
            <th>Kode Formula</th>
            <th>Nama Formula</th>
            <th>Jumlah</th>
            <th>Opsi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $get = mysql_query("SELECT * FROM formula_produk ");
          while ($tampil=mysql_fetch_array($get)) {
          ?>
          <tr>
            <td><?php echo $tampil['kd_formula']; ?></td>
            <td><?php echo $tampil['nm_formula']; ?></td>
            <td align="center"><?php echo $tampil['jum']; ?></td>
            <td align="center">
              <a href="det-formula.php?kd_formula=<?php echo $tampil['kd_formula'] ?>" class="btn btn-info btn-sm">Detail</a>
			        <a href="cetak-fomula.php?kd_formula=<?php echo $tampil['kd_formula'] ?>" class="btn btn-info btn-sm">Cetak</a>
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
