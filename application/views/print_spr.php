<?php foreach ($sprh as $row_sprh); ?>
<style type="text/css">
  hr {
    border: none;
    height: 1px;
    /* Set the hr color */
    color: #333;
    /* old IE */
    background-color: #333;
    /* Modern Browsers */
  }

  body,
  td,
  th {
    font-size: 12px;
  }
</style>
<table width="100%" border="0">
  <tr>
    <td width="20%"><img src="<?php echo 'data:image/png;base64,' . base64_encode(file_get_contents(FCPATH . 'assets/img/bhagya-print.png')); ?>" alt="Bhagya Group" style="width: 90px; height: 77.4px; position: relative; top: -5px;" /></td>
    <td align="center" width="40%">
      <h2 style="margin-bottom: 0px;">SURAT PEMESANAN RUMAH</h2>
      <?php if ($row_sprh->jenis !== "Subsidi") : ?>
          <strong><?php echo $row_sprh->jenis; ?></strong>
      <?php endif; ?>
    </td>
    <td width="20%"><strong>No SPR &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: </strong><?php echo $this->lib->no_spr($row_sprh->sprno); ?><br />
      <strong>Tgl Transaksi :</strong> <?php echo $this->lib->disp_date($row_sprh->crdat); ?></td>
  </tr>
</table>
<h4> Konsumen</h4>
<hr />
<table width="100%" border="0" cellpadding="2" cellspacing="2" style='border-collapse: collapse;'>
  <tr>
    <td width="8%"><strong>Nama </strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="29%"><?php echo $row_sprh->nama; ?></td>
    <td width="13%"><strong>Alamat</strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="46%"><?php echo $row_sprh->alm; ?></td>
  </tr>
  <tr>
    <td><strong>No. KTP</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $row_sprh->ktp; ?></td>
    <td><strong>No. Telp / Telp2</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $row_sprh->telp; ?> / <?php echo $row_sprh->telp2; ?></td>
  </tr>
  <tr>
    <td><strong>NPWP</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $row_sprh->npwp; ?></td>
    <td><strong>Email</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $row_sprh->email; ?></td>
  </tr>
</table>
<h4>Kavling Dipesan</h4>
<hr />
<table width="100%" border="0" cellpadding="2" cellspacing="2">
  <tr>
    <td width="10%"><strong>Project</strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="28%"><?php echo $row_sprh->namproj; ?></td>
    <td width="6%"><strong>Lot</strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="6%"><?php echo $row_sprh->lot; ?></td>
    <td width="12%"><strong>Luas Tanah</strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="35%"><?php echo number_format($row_sprh->ltstd); ?> M<sup>2</sup></td>
  </tr>
  <tr>
    <td><strong>Blok / No </strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $row_sprh->blok; ?> / <?php echo $row_sprh->no; ?></td>
    <td><strong>Tipe</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $row_sprh->tipe; ?></td>
    <td>&nbsp;</td>
    <td align="center">&nbsp;</td>
    <td>&nbsp;</td>
  </tr>
</table>
<h4>Harga & Rencana Pembayaran</h4>
<hr />
<table width="100%" border="0" cellpadding="2" cellspacing="2">
  <tr>
    <td width="15%"><strong>Harga Unit</strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="23%"><?php echo $this->lib->format_idr($row_sprh->hrgstd); ?></td>
    <td width="25%"><strong>Uang Muka</strong></td>
    <td width="1%" align="center"><strong>:</strong></td>
    <td width="35%"><?php
                    if ($row_sprh->umbyr == 'C') {
                      $bayar = '(Cicilan ' . $row_sprh->umccl . 'X)';
                    } else {
                      $bayar = '(Tunai)';
                    }
                    echo $this->lib->format_idr($row_sprh->umk) . '&nbsp;' . $bayar; ?></td>
  </tr>
  <tr>
    <td><strong>Diskon</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php
        if ($row_sprh->distp == 'V') {
          echo $this->lib->format_idr($row_sprh->dis);
        } elseif ($row_sprh->distp == 'P') {
          $dis_val = ($row_sprh->dis / 100) * $row_sprh->hrgstd;
          echo  $this->lib->format_idr($dis_val);
          echo '&nbsp;(' . $row_sprh->dis . '%)';
        } else {
          echo $row_sprh->dis;
        } ?></td>
    <td><strong>Disc UM </strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php
        if ($row_sprh->umdistp == 'V') {
          echo $this->lib->format_idr($row_sprh->umdis);
        } elseif ($row_sprh->umdistp == 'P') {
          $umdis_val = ($row_sprh->umdis / 100) * $row_sprh->umk;
          echo  $this->lib->format_idr($umdis_val);
          echo '&nbsp;(' . $row_sprh->umdis . '%)';
        } else {
          echo $row_sprh->umdis;
        } ?></td>
  </tr>
  <tr>
    <td><strong>Harga stlh diskon</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php
        if (isset($dis_val)) {
          $diskon = $row_sprh->hrgstd - (($dis_val) > 0 ? $dis_val : $row_sprh->dis);
        } else {
          $diskon = $row_sprh->hrgstd - $row_sprh->dis;
        }
        echo $this->lib->format_idr($diskon); ?></td>
    <td><strong>Total Uang Muka</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $this->lib->format_idr($row_sprh->umtot); ?></td>
  </tr>


  <tr>
    <td><strong>PPN</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php
        echo $this->lib->format_idr($row_sprh->ppn); ?></td>
    <td>&nbsp;</td>
    <td align="center">&nbsp;</td>
    <td><?php //echo $this->lib->format_idr($row_sprh->byttp); ?></td>
  </tr>

  <tr>
    <td><strong>Harga Total + PPN<?php /* if ($row_sprh->ppn > 0) {
                              echo ' + PPN';
                            }  */ ?></strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $this->lib->format_idr($row_sprh->hrgtot); ?></td>
    <td><strong>KPR</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $this->lib->format_idr($row_sprh->kpr); ?> (<?php echo $row_sprh->kpr_ccl; ?> Tahun)</td>
  </tr>
  <tr>
    <td><strong>Uang Tanda Jadi</strong></td>
    <td align="center"><strong>:</strong></td>
    <td><?php echo $this->lib->format_idr($row_sprh->utj); ?></td>
    <td></td>
    <td align="center"><strong></strong></td>
    <td></td>
  </tr>
</table>
<h4>Jadwal Pembayaran</h4>
<hr />
<table width="100%" border="1" cellpadding="0" cellspacing="0" class="table table-striped table-bordered">
  <tr>
    <td colspan="3" align="center"><strong>Tabel Pembayaran Uang Tanda Jadi & Uang Muka</strong></td>
  </tr>
  <tr>
    <td width="21%" align="center"><strong>Untuk Pembayaran</strong></td>
    <td width="37%" align="center"><strong>Jumlah</strong></td>
    <td width="42%" align="center"><strong>Jatuh Tempo</strong></td>
  </tr>
  <?php
  foreach ($sprp_t as $row_sprp_t) {
  ?>
    <tr>
      <td align="center"><?php
                          if ($row_sprp_t->tipe == 'UMK') {
                            echo 'Uang Muka';
                          } elseif ($row_sprp_t->tipe == 'UTJ') {
                            echo 'Uang Tanda Jadi';
                          }
                          ?></td>
      <td align="center"><?php echo $this->lib->format_idr($row_sprp_t->total); ?></td>
      <td align="center"><?php echo $this->lib->disp_date($row_sprp_t->jtmp); ?></td>
    </tr>
  <?php
  }
  ?>
</table>
<?php
if ($row_sprh->umccl > 0) {
  $tot_cicil = 0;
?>
  <br />
  <table width="100%" border="1" cellpadding="0" cellspacing="0" class="table table-striped table-bordered">
    <tr>
      <td colspan="3" align="center"><strong>Tabel Pembayaran Cicilan Uang Muka</strong></td>
    </tr>
    <tr>
      <td width="9%" align="center"><strong>Cicilan Ke</strong></td>
      <td width="49%" align="center"><strong>Jumlah</strong></td>
      <td width="42%" align="center"><strong>Jatuh Tempo</strong></td>
    </tr>
    <?php
    foreach ($sprp as $row_sprp) {
      $tot_cicil = $tot_cicil + $row_sprp->total;
    ?>
      <tr>
        <td align="center"><?php echo $row_sprp->ang; ?></td>
        <td align="center"><?php echo $this->lib->format_idr($row_sprp->total); ?></td>
        <td align="center"><?php echo $this->lib->disp_date($row_sprp->jtmp); ?></td>
      </tr>
    <?php
    }
    ?>
    <tr>
      <td align="center"><strong>Total</strong></td>
      <td align="center"><strong><?php echo $this->lib->format_idr($tot_cicil); ?></strong></td>
      <td></td>
    </tr>
  </table>
<?php
}
?>
<table width="100%" height="174" border="0">
  <tr>
    <td colspan="2">Demikian surat pesanan dan konfirmasi pembelian rumah ini dibuat. Dan seluruh isi ketentuan yang ada di surat ini (2 halaman) telah disetujui oleh saya selaku pemesan untuk dapat dipergunakan sebagaimana mestinya.
      <?php if ($row_sprh->tahun != '0000') {
        echo '<br><i>Bangunan dibangun pada tahun ' . $row_sprh->tahun.'</i>';
      }
      ?>
    </td>
  </tr>
  <tr>
    <td width="60%" valign="middle">
      <table width="84%" height="86" border="1" align="left" cellpadding="0" cellspacing="0">
        <tr>
          <th height="18" align="center">Marketing</th>
          <th align="center">Keuangan</th>
          <th align="center">Pimpinan</th>
        </tr>
        <tr>
          <td height="40"></td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
      </table>
    </td>
    <td width="40%" align="center">
      <p>Pemesan<br />
        <br />
        <br />
      </p>
      <p><em>Materai 6000</em><br />
        <br />
        <br />
        <br />
        ( <?php echo $row_sprh->nama; ?> )</p>
    </td>
  </tr>
</table>