<?php
require_once 'models/Studies.php';

$obj = new Studies();
$rs = $obj->index();
?>

<div class="container-fluid" style="max-width: 1000px;">

  <div class="bg-white border rounded-3 p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="mb-0">Data Pendidikan</h5>

      <?php if (isset($_SESSION['MEMBER'])) { ?>
        <a href="index.php?hal=studies_form"
           class="btn btn-secondary btn-sm px-3">
          Tambah
        </a>
      <?php } ?>
    </div>

    <table class="table mb-0">
      <thead>
        <tr class="text-muted small">
          <th width="5%">No</th>
          <th>Nama Sekolah</th>
          <th>Level</th>
          <th>Tahun</th>
          <th width="15%">Foto</th>
          <?php if (isset($_SESSION['MEMBER'])) { ?>
            <th width="20%">Aksi</th>
          <?php } ?>
        </tr>
      </thead>

      <tbody>
        <?php if ($rs && $rs->rowCount() > 0) {
          $no = 1;
          foreach ($rs as $row) { ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['level_nama']) ?></td>
              <td><?= $row['tahun_lulus'] ?></td>

              <td>
                <?php if (!empty($row['foto_sekolah'])) { ?>
                  <img src="images/<?= $row['foto_sekolah'] ?>" width="60">
                <?php } else { ?>
                  <img src="images/nophoto.png" width="60">
                <?php } ?>
              </td>

              <?php if (isset($_SESSION['MEMBER'])) { ?>
              <td>

                <a href="index.php?hal=studies_detail&id=<?= $row['id'] ?>"
                   class="btn btn-light btn-sm">
                  <i class="bi bi-eye"></i>
                </a>

                <a href="index.php?hal=studies_form&id=<?= $row['id'] ?>"
                   class="btn btn-light btn-sm">
                  <i class="bi bi-pencil"></i>
                </a>

                <form method="POST" action="controller/studiesController.php"
                      style="display:inline;">
                  <input type="hidden" name="id" value="<?= $row['id'] ?>">
                  <button type="submit" name="proses" value="hapus"
                          class="btn btn-light btn-sm"
                          onclick="return confirm('Yakin hapus?')">
                    <i class="bi bi-trash text-danger"></i>
                  </button>
                </form>

              </td>
              <?php } ?>

            </tr>
        <?php }
        } else { ?>
          <tr>
            <td colspan="6" class="text-center text-muted py-3">
              Data belum tersedia
            </td>
          </tr>
        <?php } ?>
      </tbody>

    </table>

  </div>

</div>