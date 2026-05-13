<?php
$id = $_GET['id'] ?? null;
$obj = new Member();
$row = $id ? $obj->getMember($id) : null;
?>

<div class="container-fluid" style="max-width: 900px;">

  <div class="bg-white border rounded-3 p-4">

    <h5 class="text-center mb-4">Detail Member</h5>

    <?php if ($row) { ?>

      <div class="text-center mb-3">
        <?php if (!empty($row['foto'])) { ?>
          <img src="images/<?= $row['foto'] ?>" width="500">
        <?php } else { ?>
          <img src="images/nophoto.png" width="500>
        <?php } ?>
      </div>

      <div class="mb-2">
        <span class="text-muted small">Nama</span><br>
        <strong><?= $row['fullname'] ?></strong>
      </div>

      <div class="mb-2">
        <span class="text-muted small">Username</span><br>
        <strong><?= $row['username'] ?></strong>
      </div>

      <div class="mb-3">
        <span class="text-muted small">Role</span><br>
        <strong><?= $row['role'] ?></strong>
      </div>

    <?php } else { ?>
      <div class="text-muted text-center">Data tidak ditemukan</div>
    <?php } ?>

    <div class="mt-4">
      <a href="index.php?hal=member_list" class="btn btn-light">
        Kembali
      </a>
    </div>

  </div>

</div>