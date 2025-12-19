<?php include '../koneksi.php'; ?>

<div id="page-wrapper">
<div class="row">
	<div class="col-lg-12">
		<h3><span class="glyphicon glyphicon-list-alt"></span>  Detail Laporan</h3>
		<a class="btn pull-right" href="lapsewa.php"><span class="glyphicon glyphicon-arrow-left"></span>  Kembali</a></br>

		<?php
		$id_laporan = mysql_real_escape_string($_GET['id_laporan']);
		$detail	 = mysql_fetch_array(mysql_query("SELECT
  `laporan`.`id_laporan`,
  `laporan`.`tgl`,
  `laporan`.`id_spk`,
  `spk`.`nm_spk`,
  `spk`.`kd_formula`,
  `formula_produk`.`nm_formula`,
  `bahan_baku`.`id_bahan_baku`,
  `bahan_baku`.`nm_bahan_baku`,
  `bahan_baku`.`jenis`,
  `detil_formula`.`jumlah`,
  `bahan_baku`.`unit`
FROM
  `laporan`
  INNER JOIN `spk` ON `spk`.`id_spk` = `laporan`.`id_spk`
  INNER JOIN `formula_produk` ON `formula_produk`.`kd_formula` =
`spk`.`kd_formula`
  INNER JOIN `detil_formula` ON `formula_produk`.`kd_formula` =
`detil_formula`.`kd_formula`
  INNER JOIN `bahan_baku` ON `bahan_baku`.`id_bahan_baku` =
`detil_formula`.`id_bahan_baku` WHERE id_laporan='$id_laporan' "))or die(mysql_error());
		?>

			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Id Laporan</label>
				<div class="col-md-3">
					<input type="text" id="no_spsk" name="no_sp" class="form-control" placeholder="No. SP" value="<?php echo $id_laporan; ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Tanggal</label>
				<div class="col-md-4">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Tanggal SP" value="<?php echo $detail['tgl'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Id SPK</label>
				<div class="col-md-5">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Nama Penyewa" value="<?php echo $detail['id_spk'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Nama SPK</label>
				<div class="col-md-2">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Lama Sewa" value="<?php echo $detail['nm_spk'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Kode Formula</label>
				<div class="col-md-3">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Jam Keluar" value="<?php echo $detail['kd_formula'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Nama Formula</label>
				<div class="col-md-3">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Jam Keluar" value="<?php echo $detail['nm_formula'] ?>" readonly>
				</div>
			</div>

		<table width="100%" class="table table">
			<tr align="center">
				<td align="center"><b>No.</b></td>
				<td align="center"><b>ID Bahan Baku</b></td>
				<td align="center"><b>Nama Bahan Baku</b></td>
				<td align="center"><b>Jenis</b></td>
				<td align="center"><b>Jumlah</b></td>
				<td align="center"><b>Unit</b></td>
			</tr>
			<?php
			$no = 1;
			$id_laporan = $_GET['id_laporan'];
			$get     = mysql_query("SELECT
  `laporan`.`id_laporan`,
  `laporan`.`tgl`,
  `laporan`.`id_spk`,
  `spk`.`nm_spk`,
  `spk`.`kd_formula`,
  `formula_produk`.`nm_formula`,
  `bahan_baku`.`id_bahan_baku`,
  `bahan_baku`.`nm_bahan_baku`,
  `bahan_baku`.`jenis`,
  `detil_formula`.`jumlah`,
  `bahan_baku`.`unit`
FROM
  `laporan`
  INNER JOIN `spk` ON `spk`.`id_spk` = `laporan`.`id_spk`
  INNER JOIN `formula_produk` ON `formula_produk`.`kd_formula` =
`spk`.`kd_formula`
  INNER JOIN `detil_formula` ON `formula_produk`.`kd_formula` =
`detil_formula`.`kd_formula`
  INNER JOIN `bahan_baku` ON `bahan_baku`.`id_bahan_baku` =
`detil_formula`.`id_bahan_baku` WHERE id_laporan='$id_laporan' ");
			while ($d=mysql_fetch_array($get)) {
			?>
			<tr>
				<td align="center"><?php echo $no++; ?></td>
				<td align="center"><?php echo $d['id_bahan_baku']; ?></td>
				<td align="center"><?php echo $d['nm_bahan_baku']; ?></td>
				<td align="center"><?php echo $d['jenis']; ?></td>
				<td align="center"><?php echo $d['jumlah']; ?></td>
				<td align="center"><?php echo $d['unit']; ?></td>
			</tr>
			<?php	} ?>
		</table>
	</div>
</div>
