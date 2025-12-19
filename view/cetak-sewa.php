<?php
include '../koneksi.php';

?>
<div id="page-wrapper">
  <div class='row'>
    <div class='col-lg-12'>
      <h3 class="page-header">
        <a class="btn btn-defaul" href="lapsewa.php">Kembali</a>
        <a class="btn btn-default no-print" href="javascript:printDiv('area-1');">Print</a>
      </h3>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div id="area-1">
        <div>
          <div align="center">
            <img src="../img/cop.jpg" width="400px" alt="Logo Artha Laras"/><br>
            <!-- Jl. Dr. Ciptomangunkusumo, No. 11, Ciledug - Tangerang 15153,<br>
            Telp: 021-7319980 / 0812-1341-1361 <br><br> -->
          </div>
          <hr>
          <div align="center">
            <b><u>LAPORAN PRODUKSI</u></b>
          </div>
        </div>

<div>
  <?php
  $tgl_awal = Date_create($_GET['tgl_awal']);
  $tgl_akhir= Date_create($_GET['tgl_akhir']);
  $tawal    = Date_format($tgl_awal, "d-m-Y");
  $takhir   = Date_format($tgl_akhir, "d-m-Y");
  $date1    = Date_format($tgl_awal, "Y-m-d");
  $date2    = Date_format($tgl_akhir, "Y-m-d");
  ?>
  <br>
    <b>Periode :</b> <?php echo $tawal; ?> <b>S.D.</b> <?php echo $takhir; ?>
  <br>

<table width="100%" border="1" cellspacing="0">
  <tr>
    <td align="center"><b>ID Laporan</b></td>
    <td align="center"><b>ID SPK</b></td>
    <td align="center"><b>Tanggal</b></td>
    <td align="center"><b>Nama SPK</b></td>
    <td align="center"><b>No Batch</b></td>
    <td align="center"><b>Jumlah Produksi</b></td>
    <td align="center"><b>Keterangan</b></td>

  </tr>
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
						`cat`.`laporan`.`id_spk`
						WHERE `laporan`.`tgl` BETWEEN '$date1' AND '$date2'");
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
            
          </tr>
          <?php } ?>
  </tbody>
</table>

<div align="right">
  <table width="150px" border="0" height="150px">
    <tr>
      <td align="center"><b>Staff Admin</b></td>
    </tr>
    <tr>
      <td align="center">( <?php echo $_SESSION['login_user']; ?> )</td>
    </tr>
  </table>
</div>
  </div>
    </div>
  </div>
</div>
</div>
  <!-- /#page-wrapper -->



<textarea id="printing-css" style="display:none;">.no-print{display:none}</textarea>
<iframe id="printing-frame" name="print_frame" src="about:blank" style="display:none;"></iframe>
<script type="text/javascript">
//<![CDATA[
function printDiv(elementId) {
    var a = document.getElementById('printing-css').value;
    var b = document.getElementById(elementId).innerHTML;
    window.frames["print_frame"].document.title = document.title;
    window.frames["print_frame"].document.body.innerHTML = '<style>' + a + '</style>' + b;
    window.frames["print_frame"].window.focus();
    window.frames["print_frame"].window.print();
}
//]]>
</script>
