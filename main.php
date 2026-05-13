      <div class="col-9">
          <!-- Konten Utama -->
          <?php
            // tangkap request halaman
            $hal = $_REQUEST['hal'];
            if (!empty($hal)) {
                // jika halaman tidak kosong, tampilkan halaman yang diminta
                include_once "$hal.php";
            } else {
                // jika halaman kosong, tampilkan halaman default (home)
                include_once "home.php";
            }
            ?>
      </div>
      </div>