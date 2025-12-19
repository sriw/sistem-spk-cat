<?php
include '../koneksi.php';
?>
<?php
	$id_spk = $_GET['id_spk'];
	$query = mysql_query("SELECT
  `cat`.`bahan_baku`.`unit`,
  `cat`.`bahan_baku`.`nm_bahan_baku`,
  `cat`.`detil_formula`.`jumlah`,
  `cat`.`formula_produk`.`nm_formula`,
  `cat`.`spk`.`id_spk`,
  `cat`.`spk`.`nm_spk`,
  `cat`.`spk`.`no_batch`,
  `cat`.`spk`.`jml_produksi`
FROM
  `cat`.`bahan_baku`
  INNER JOIN `cat`.`detil_formula` ON `cat`.`bahan_baku`.`id_bahan_baku` =
`cat`.`detil_formula`.`id_bahan_baku`
  INNER JOIN `cat`.`formula_produk` ON `cat`.`formula_produk`.`kd_formula` =
`cat`.`detil_formula`.`kd_formula`
  INNER JOIN `cat`.`spk` ON `cat`.`formula_produk`.`kd_formula` =
`cat`.`spk`.`kd_formula` WHERE id_spk='$id_spk'");
	$detail = mysql_fetch_array($query);
?>

<div id="page-wrapper">
  <div class='row'>
    <div class='col-lg-12'>
      <h3 class="page-header">
        <a class="btn btn-defaul" href="spk.php">Kembali</a>
        <a class="btn btn-default no-print" href="javascript:printDiv('area-1');">Print</a>
      </h3>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div id="area-1">
        <div>
			<div align="center">
				<img src="../logoPT.png" width="125px" alt="Logo Artha Laras"/><br>
				<b><u>PT. DAYA KEMINDO PERKASA</u></b>
				<hr>
				</br>
            <!-- Jl. Dr. Ciptomangunkusumo, No. 11, Ciledug - Tangerang 15153,<br>
            Telp: 021-7319980 / 0812-1341-1361 <br><br> -->
			</div>
			<div align="center">
				<h3><u>DATA SPK</u></h3><br>
				<?php echo $detail['nm_spk']; ?><br><br>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">No. SPK</label>
				<div class="col-md-3">
					<input type="text" class="form-control" placeholder="No. SPK" value="<?php echo $detail['id_spk'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Nama SPK</label>
				<div class="col-md-4">
					<input type='text'class="form-control" placeholder="Nama SPK" value="<?php echo $detail['nm_spk'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">No. Batch</label>
				<div class="col-md-5">
					<input type='text'class="form-control" placeholder="No. Batch" value="<?php echo $detail['no_batch'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Jumlah Produksi</label>
				<div class="col-md-5">
					<input type='text'class="form-control" placeholder="Jumlah Produksi" value="<?php echo $detail['jml_produksi'] ?>" readonly>
				</div>
			</div>
			<table width="100%" class="table table">
			<tr align="center">
				<td align="center"><b>ID Bahan Baku</b></td>
				<td align="center"><b>Nama Bahan Baku</b></td>
				<td align="center"><b>Jenis</b></td>
				<td align="center"><b>Unit</b></td>
				<td align="center"><b>Jumlah</b></td>
			</tr>
			<?php
			$id_spk		= mysql_real_escape_string($_GET['id_spk']);
			$det				= mysql_query("SELECT
			  `bahan_baku`.`id_bahan_baku`,
			  `bahan_baku`.`nm_bahan_baku`,
			  `bahan_baku`.`jenis`,
			  `bahan_baku`.`unit`,
			  `detil_formula`.`jumlah`
			FROM
			  `bahan_baku`
			  INNER JOIN `detil_formula` ON `bahan_baku`.`id_bahan_baku` =
			`detil_formula`.`id_bahan_baku`
			  INNER JOIN `formula_produk` ON `formula_produk`.`kd_formula` =
			`detil_formula`.`kd_formula`
			  INNER JOIN `spk` ON `formula_produk`.`kd_formula` = `spk`.`kd_formula` WHERE id_spk='$id_spk'")or die(mysql_error());
			while($d=mysql_fetch_array($det)){
			?>
			<tr>
				<td align="center"><?php echo $d['id_bahan_baku'] ?></td>
				<td align="center"><?php echo $d['nm_bahan_baku'] ?></td>
				<td align="center"><?php echo $d['jenis'] ?></td>
				<td align="center"><?php echo $d['unit'] ?></td>
				<td align="center"><?php echo $d['jumlah'] ?></td>
			</tr>
			<?php	} ?>
		</table>
        </div>
		<hr>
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
