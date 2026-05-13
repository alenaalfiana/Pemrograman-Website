<style>
  .profile-card {
    max-width: 1000px;
    margin: 3px auto;
    border: none;
    border-radius: 12px;
    background-color: #f5f5f5;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  }

  .profile-header {
    background-color: #e0e0e0;
    color: #333;
    font-weight: 600;
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
  }

  .profile-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    border-radius: 12px;
    border: 4px solid #ffffff;
    margin-top: -60px;
    background-color: #ddd;
  }

  .profile-body {
    padding: 20px;
  }

  .profile-name {
    font-weight: 750;
    color: #333;
  }

  .profile-text {
    color: #666;
    font-size: 14px;
  }

  .profile-footer {
    background-color: #eeeeee;
    font-size: 12px;
    color: #777;
  }
</style>

<div class="card text-center profile-card">
  <div class="card-header profile-header">
  </div>

<div class="card-body profile-body">
  <!-- Ganti src dengan foto kamu -->
  <img src="images/foto-saya.jpg" alt="Profile Photo" class="profile-img">

  <h5 class="profile-name mt-3">Alena Alfiana</h5>

  <p class="profile-text">
    Mahasiswa aktif Teknik Informatika di STT Nurul Fikri. <br>
    Memiliki minat dalam pengembangan web, desain antarmuka, 
    dan teknologi modern.
  </p>

  <!-- Skill Section -->
  <div class="mt-3">
    <p class="profile-text mb-2"><strong>Skills:</strong></p>
    <span class="badge bg-secondary-subtle text-dark border">PHP</span>
    <span class="badge bg-secondary-subtle text-dark border">CSS</span>
    <span class="badge bg-secondary-subtle text-dark border">JavaScript</span>
    <span class="badge bg-secondary-subtle text-dark border">Laravel</span>
    <span class="badge bg-secondary-subtle text-dark border">UI/UX Design</span>
  </div>
</div>

  <div class="card-footer profile-footer">
    Diupdate berkala.
  </div>
</div>