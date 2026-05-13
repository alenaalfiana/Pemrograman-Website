<style>
  .custom-accordion {
    max-width: 1000px;
    margin: 2px auto;
  }

  .custom-accordion .accordion-item {
    background: #f2f2f2;
    border: 1px solid #dddddd;
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 10px;
  }

  .custom-accordion .accordion-button {
    background-color: #e3e3e3;
    color: #333;
    font-weight: 500;
    padding: 14px 18px;
    box-shadow: none;
    transition: background-color .35s ease, color .35s ease;
  }

  .custom-accordion .accordion-button:not(.collapsed) {
    background-color: #d6d6d6;
    color: #111;
  }

  .custom-accordion .accordion-button:focus {
    box-shadow: none;
    border: none;
  }

  .custom-accordion .accordion-button::after {
    transition: transform .35s ease;
  }

  .custom-accordion .accordion-collapse {
    transition: height .4s ease;
  }

  .custom-accordion .accordion-body {
    background-color: #fafafa;
    color: #555;
    font-size: 14px;
    line-height: 1.7;
    padding: 16px 18px;
    border-top: 1px solid #e4e4e4;
    animation: fadeSmooth .35s ease;
  }

  .custom-accordion strong {
    color: #333;
  }

  @keyframes fadeSmooth {
    from {
      opacity: 0;
      transform: translateY(-4px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<div class="accordion custom-accordion" id="accordionAbout">

  <!-- Keahlian -->
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#keahlian">
        Keahlian
      </button>
    </h2>
    <div id="keahlian" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
      <div class="accordion-body">

        <strong>Hard Skill</strong><br>
        Laravel<br>
        PHP & JavaScript<br>
        CSS & Bootstrap<br>
        Figma (UI/UX)<br>
        Canva<br>
        Capcut / Alight Motion<br>
        IbisPaint & Ilustrasi Manual<br>
        Bahasa Inggris (Intermediate)

        <br><br>

        <strong>Soft Skill</strong><br>
        Komunikatif & kerja tim<br>
        Terampil presentasi<br>
        Adaptif dan fleksibel<br>
        Kreatif & inovatif<br>
        Berpengalaman sebagai mentor

      </div>
    </div>
  </div>

  <!-- Pengalaman -->
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pengalaman">
        Pengalaman
      </button>
    </h2>
    <div id="pengalaman" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">

        <strong>Juli - September 2024 | Ujian Kompetensi Keahlian</strong><br>
        Membuat aplikasi PPDB berbasis data lapangan dan wawancara.
        Merancang database, relasi, flowchart, dan UI aplikasi.

        <br><br>

        <strong>Juli - September 2024 | Magang Edu-Tech Developer</strong><br>
        Mengembangkan aplikasi manajemen kantor (Laravel 8, MySQL).
        Membuat modul Scratch & Web serta menjadi mentor pelatihan.

        <br><br>

        <strong>Februari – Maret 2024 | Bootcamp Project</strong><br>
        Merancang aplikasi pendaftaran kursus dari database hingga UI,
        serta menyusun dokumentasi lengkap.

      </div>
    </div>
  </div>

  <!-- Sertifikasi -->
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sertifikasi">
        Sertifikasi
      </button>
    </h2>
    <div id="sertifikasi" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        2025 — Web Developer (BNSP)<br>
        2024 — Junior Web Developer (BNSP)<br>
        2024 — TOEIC Score: 680<br>
        2023 — Operator Komputer Muda (BNSP)
      </div>
    </div>
  </div>

  <!-- Hobi -->
  <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#hobi">
        Hobi
      </button>
    </h2>
    <div id="hobi" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
      <div class="accordion-body">
        Menggambar<br>
        Editing Gambar & Video<br>
        Mendengarkan Musik<br>
        Bermain Game Berbahasa Inggris<br>
        Fotografi<br>
        Menulis
      </div>
    </div>
  </div>

</div>