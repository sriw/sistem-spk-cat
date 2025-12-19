<?php include '../koneksi.php'; ?>

<div id="page-wrapper">
<div class="row">
	<div class="col-lg-12">
		<h3><span class="glyphicon glyphicon-list-alt"></span>  Detail Formula</h3>
		<a class="btn pull-right" href="formula.php"><span class="glyphicon glyphicon-arrow-left"></span>  Kembali</a></br>

		<?php
		$kd_formula		= mysql_real_escape_string($_GET['kd_formula']);
		$detail			= mysql_fetch_array(mysql_query("SELECT
  `formula_produk`.`nm_formula`,
  `detil_formula`.`kd_formula`,
  `detil_formula`.`id_bahan_baku`,
  `detil_formula`.`jumlah`,
  `bahan_baku`.`nm_bahan_baku`,
  `bahan_baku`.`jenis`,
  `bahan_baku`.`unit`,
  `formula_produk`.`jum`
FROM
  `detil_formula`
  INNER JOIN `bahan_baku` ON `bahan_baku`.`id_bahan_baku` =
`detil_formula`.`id_bahan_baku`
  INNER JOIN `formula_produk` ON `formula_produk`.`kd_formula` =
`detil_formula`.`kd_formula` WHERE detil_formula.kd_formula='$kd_formula'"));
		?>

			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Kode Formula</label>
				<div class="col-md-3">
					<input type="text" id="no_spsk" name="no_spsk" class="form-control" placeholder="Kode Formula" value="<?php echo $detail['kd_formula'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Nama Formula</label>
				<div class="col-md-4">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Nama Formula" value="<?php echo $detail['nm_formula'] ?>" readonly>
				</div>
			</div>
			<div class="form-group row">
				<label class="col-md-2 form-control-label" for="text-input">Jumlah</label>
				<div class="col-md-5">
					<input type='text' id="no_spsk" name="no_spsk" class="form-control" placeholder="Jumlah" value="<?php echo $detail['jum'] ?>" readonly>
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
			$kd_formula		= mysql_real_escape_string($_GET['kd_formula']);
			$det				= mysql_query("SELECT
  `formula_produk`.`nm_formula`,
  `detil_formula`.`kd_formula`,
  `detil_formula`.`id_bahan_baku`,
  `detil_formula`.`jumlah`,
  `bahan_baku`.`nm_bahan_baku`,
  `bahan_baku`.`jenis`,
  `bahan_baku`.`unit`,
  `formula_produk`.`jum`
FROM
  `detil_formula`
  INNER JOIN `bahan_baku` ON `bahan_baku`.`id_bahan_baku` =
`detil_formula`.`id_bahan_baku`
  INNER JOIN `formula_produk` ON `formula_produk`.`kd_formula` =
`detil_formula`.`kd_formula` WHERE detil_formula.kd_formula='$kd_formula'")or die(mysql_error());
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

		<a href="edit_formula.php?kd_formula=<?php echo $detail['kd_formula'] ?>" style="margin-bottom:20px" class="btn btn-info col-md-0"><span class="glyphicon glyphicon-edit"></span> Edit Formula</a>
		<a onclick="if(confirm('Apakah anda yakin ingin menghapus data ini?')){ location.href='formula.php?kd_formula=<?php echo $detail['kd_formula']; ?>' }" style="margin-bottom:20px" class="btn btn-danger btn-sm"><span class="glyphicon glyphicon-remove-sign"></span> Hapus Formula</a>
	</div>
</div>
