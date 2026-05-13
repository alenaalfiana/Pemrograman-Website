<?php
require_once 'models/Member.php';

$obj = new Member();
$rs = $obj->index();
?>

<div class="container-fluid" style="max-width: 1000px;">

    <div class="bg-white border rounded-3 p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Data Member</h5>
            <a href="index.php?hal=member_form" class="btn btn-secondary btn-sm px-3">
                Tambah
            </a>
        </div>

        <table class="table mb-0">
            <thead>
                <tr class="text-muted small">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="15%">Foto</th>
                    <th width="20%">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($rs && $rs->rowCount() > 0) {
                    $no = 1;
                    foreach ($rs as $row) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['fullname']) ?></td>
                            <td><?= $row['username'] ?></td>
                            <td><?= $row['role'] ?></td>

              <td>
                <?php if (!empty($row['foto'])) { ?>
                  <img src="images/<?= $row['foto'] ?>" width="60">
                <?php } else { ?>
                  <img src="images/nophoto.png" width="60">
                <?php } ?>
              </td>

                            <td>

                                <a href="index.php?hal=member_detail&id=<?= $row['id'] ?>"
                                    class="btn btn-light btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="index.php?hal=member_form&id=<?= $row['id'] ?>"
                                    class="btn btn-light btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST" action="controller/memberController.php"
                                    style="display:inline;">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="proses" value="hapus"
                                        class="btn btn-light btn-sm"
                                        onclick="return confirm('Yakin hapus?')">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>

                            </td>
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