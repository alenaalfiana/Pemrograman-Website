<div class="container-fluid" style="max-width: 900px;">

  <div class="bg-white border rounded-3 p-4">

    <h5 class="mb-2">Login</h5>

    <form method="POST" action="controller/memberController.php">

      <div class="mb-3">
        <label class="form-label small text-muted">Username</label>
        <input type="text" class="form-control"
               name="username"
               placeholder="Masukkan username"
               required>
      </div>

      <div class="mb-4">
        <label class="form-label small text-muted">Password</label>
        <input type="password" class="form-control"
               name="password"
               placeholder="Masukkan password"
               required>
      </div>

      <input type="hidden" name="proses" value="login">
      
      <div class="d-flex justify-content-between">

        <button type="reset" class="btn btn-light px-3">
          Reset
        </button>

        <button type="submit" class="btn btn-dark px-4">
          Login
        </button>

      </div>

    </form>

  </div>

</div>