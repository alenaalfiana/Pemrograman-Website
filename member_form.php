<?php
$id = $_GET['id'] ?? null;
$obj = new Member();

$row = $id ? $obj->getMember($id) : [];

function val($r, $k)
{
    return $r[$k] ?? '';
}
?>

<div class="container-fluid" style="max-width: 1000px;">

    <div class="bg-white border rounded-3 p-4">

        <h5 class="text-center mb-4">Form Member</h5>

        <form method="POST" action="controller/memberController.php" enctype="multipart/form-data">

            <div class="mb-3">
                <label class="form-label small text-muted">Nama</label>
                <input type="text" name="fullname" class="form-control"
                    value="<?= val($row, 'fullname') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label small text-muted">Username</label>
                <input type="text" name="username" class="form-control"
                    value="<?= val($row, 'username') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label small text-muted">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="<?= $id ? 'Kosongkan jika tidak diubah' : '' ?>">
            </div>

            <div class="mb-3">
                <label class="form-label small text-muted">Role</label>
                <select name="role" class="form-control" required>
                    <?php
                    $roles = ['admin', 'manager', 'staff'];
                    foreach ($roles as $r) {
                        $sel = val($row, 'role') == $r ? 'selected' : '';
                        echo "<option value='$r' $sel>$r</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label small text-muted">Foto</label>
                <input type="file" name="foto" class="form-control">
            </div>

            <?php if (!empty($row['foto'])) { ?>
                <img src="images/<?= $row['foto'] ?>" width="70" class="mb-2">
            <?php } ?>

            <?php if ($id) { ?>
    <input type="hidden" name="idx" value="<?= $id ?>">
<?php } ?>
            <div class="d-flex justify-content-between">

                <a href="index.php?hal=member_list" class="btn btn-light">
                    Kembali
                </a>

                <?php if (!$id) { ?>
                    <button class="btn btn-secondary" name="proses" value="simpan">
                        Simpan
                    </button>
                <?php } else { ?>
                    <button class="btn btn-dark" name="proses" value="ubah">
                        Update
                    </button>
                <?php } ?>

            </div>

        </form>

    </div>

</div>