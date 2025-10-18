<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>FindPath - Rekomendasi Peminatan RPL &amp; SK</title>
  <meta name="description" content="FindPath: Sistem pakar untuk rekomendasi peminatan jurusan RPL (Rekayasa Perangkat Lunak) dan SK (Sistem Komputer) menggunakan aturan berbasis pengetahuan.">
  <meta keywords="sistem pakar, RPL, SK, peminatan, rekomendasi, forward chaining">

  <!-- Favicons -->
  <link href="assets/img/icon.png" rel="icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

  <!-- CSS File -->
  <link href="css/style.css" rel="stylesheet">

  <!-- Temporary inline overrides to force hero blur and caption styling (for verification) -->
  

</head>


<body class="index-page">
  <?php
  include('navbar.php');
  ?>

  <main class="main">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <div class="carousel-overlay"></div>
          <img src="image/slide1.jpg" class="d-block w-100" alt="Slide 1">
          <div class="carousel-caption">
            <h1>Temukan Peminatan yang Cocok untukmu</h1>
            <p>Jawab beberapa pertanyaan singkat dan dapatkan rekomendasi peminatan jurusan yang sesuai dengan profilmu.</p>
            <p><a href="login-user.php" class="btn btn-lg btn-primary">Mulai Konsultasi</a></p>
          </div>
        </div>
        <div class="carousel-item">
          <div class="carousel-overlay"></div>
          <img src="image/slide2.jpg" class="d-block w-100" alt="Slide 2">
          <div class="carousel-caption">
            <h2>Rekomendasi yang Dipersonalisasi</h2>
            <p>Hasil rekomendasi dibuat berdasarkan minat, nilai, dan preferensi belajar kamu.</p>
          </div>
        </div>
        <div class="carousel-item">
          <div class="carousel-overlay"></div>
          <img src="image/slide3.jpg" class="d-block w-100" alt="Slide 3">
          <div class="carousel-caption">
            <h2>Siap untuk Masa Depan</h2>
            <p>Pemilihan jurusan yang tepat membantu membuka peluang karir yang lebih baik. Mulai sekarang dan temukan jalurmu.</p>
          </div>
        </div>
      </div>
      
    </div>


<!-- Hero Section -->
<section id="hero" class="hero section py-5">
  <div class="container">
    <div class="hero-content text-center">
      <h1 class="hero-title">Bantu Kamu Menemukan Peminatan yang Tepat</h1>
      <p class="hero-subtitle">
        Sistem pakar yang membantu merekomendasikan jurusan berdasarkan minat, bakat, 
        dan nilai Kamu untuk mendapatkan saran jurusan yang paling sesuai.
      </p>
      <a href="#" class="btn-hero">Mulai Sekarang</a>
    </div>
  </div>
</section>
<!-- /Hero Section -->

<!-- Featured Services Section -->
<section id="featured-services" class="featured-services section py-5" style="background-color: #f3f3f3;">
  <div class="container">
    <div class="row gy-4">

      <!-- Service 1 -->
      <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="service-item text-center p-4 rounded-4 shadow-sm border-0 flex-fill"
             style="background-color: rgba(238, 237, 237, 0.9); backdrop-filter: blur(4px);">
          <div class="icon mb-3">
            <i class="bi bi-lightbulb text-primary fs-1"></i>
          </div>
          <h4 class="fw-semibold text-dark">Analisis Minat & Bakat</h4>
          <p class="text-secondary mt-2 mb-0">
            Menilai preferensi dan bakat Anda melalui pertanyaan terstruktur untuk menemukan bidang yang cocok.
          </p>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="200">
        <div class="service-item text-center p-4 rounded-4 shadow-sm border-0 flex-fill"
             style="background-color: rgba(238, 237, 237, 0.9); backdrop-filter: blur(4px);">
          <div class="icon mb-3">
            <i class="bi bi-graph-up text-primary fs-1"></i>
          </div>
          <h4 class="fw-semibold text-dark">Rekomendasi Berbasis Aturan</h4>
          <p class="text-secondary mt-2 mb-0">
            Sistem pakar menggunakan aturan yang dibuat ahli untuk memberikan rekomendasi yang dapat dipertanggungjawabkan.
          </p>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="300">
        <div class="service-item text-center p-4 rounded-4 shadow-sm border-0 flex-fill"
             style="background-color: rgba(238, 237, 237, 0.9); backdrop-filter: blur(4px);">
          <div class="icon mb-3">
            <i class="bi bi-people text-primary fs-1"></i>
          </div>
          <h4 class="fw-semibold text-dark">Panduan Karir Awal</h4>
          <p class="text-secondary mt-2 mb-0">
            Memberikan saran tentang jalur belajar dan peluang karir yang relevan dengan pilihan peminatan.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


    <!-- About Section -->
    <section id="about" class="about section">
    <section id="tentang" style="padding: 0; margin: 0; background: transparent; border: none;">
  <div style="padding: 90px 40px; background: linear-gradient(135deg, #f3f3f3); position: relative; overflow: hidden; font-family: 'Raleway', sans-serif;">
    
    <!-- Decorative Background -->
    <div style="position: absolute; top: -60px; right: -60px; width: 320px; height: 320px; background: radial-gradient(circle, rgba(80, 104, 169, 0.07) 0%, transparent 70%); border-radius: 50%; z-index: 0;"></div>
    <div style="position: absolute; bottom: -90px; left: -90px; width: 420px; height: 420px; background: radial-gradient(circle, rgba(50, 78, 123, 0.05) 0%, transparent 70%); border-radius: 50%; z-index: 0;"></div>

    <!-- Main Container -->
    <div style="max-width: 1280px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 70px; align-items: center; position: relative; z-index: 1;">
      
      <!-- Left: Text Content -->
      <div style="padding-right: 20px;">
        <h2 style="font-size: 3rem; font-weight: 800; color: #324e7b; margin-bottom: 15px; font-family: 'Ubuntu', sans-serif; line-height: 1.1;">
          Tentang <span style="background: linear-gradient(135deg, #5068a9, #324e7b); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">FindPath</span>
        </h2>
        <div style="width: 90px; height: 5px; background: linear-gradient(90deg, #5068a9, #86a6df); border-radius: 3px; margin-bottom: 30px;"></div>
        
        <p style="font-size: 1.08rem; line-height: 1.85; color: #4a5568; margin-bottom: 22px; text-align: justify;">
          <strong style="color: #5068a9; font-weight: 700;">FindPath</strong> adalah sistem pakar berbasis web yang membantu mahasiswa menentukan jurusan peminatan yang paling sesuai dengan minat, bakat, dan nilai akademik. Sistem ini menggunakan metode <strong style="color: #324e7b; font-weight: 600;">Forward Chaining</strong> untuk menganalisis data dan memberikan rekomendasi jurusan antara Rekayasa Perangkat Lunak (RPL) dan Sistem Komputer (SK).
        </p>
        
        

        <!-- Feature List -->
        <div style="margin-top: 25px;">
          <div style="display: flex; align-items: flex-start; margin-bottom: 20px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateX(8px)'" onmouseout="this.style.transform='translateX(0)'">
            <div style="min-width: 32px; height: 32px; background: linear-gradient(135deg, #5068a9, #86a6df); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; box-shadow: 0 4px 12px rgba(80, 104, 169, 0.3);">
              <span style="color: white; font-weight: bold; font-size: 16px;">✓</span>
            </div>
            <p style="font-size: 1.06rem; color: #4a5568; line-height: 1.6; margin: 0; padding-top: 4px;">Analisis minat dan preferensi belajar</p>
          </div>

          <div style="display: flex; align-items: flex-start; margin-bottom: 20px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateX(8px)'" onmouseout="this.style.transform='translateX(0)'">
            <div style="min-width: 32px; height: 32px; background: linear-gradient(135deg, #5068a9, #86a6df); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; box-shadow: 0 4px 12px rgba(80, 104, 169, 0.3);">
              <span style="color: white; font-weight: bold; font-size: 16px;">✓</span>
            </div>
            <p style="font-size: 1.06rem; color: #4a5568; line-height: 1.6; margin: 0; padding-top: 4px;">Evaluasi nilai akademik sebagai input rekomendasi</p>
          </div>

          <div style="display: flex; align-items: flex-start; margin-bottom: 20px; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateX(8px)'" onmouseout="this.style.transform='translateX(0)'">
            <div style="min-width: 32px; height: 32px; background: linear-gradient(135deg, #5068a9, #86a6df); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px; box-shadow: 0 4px 12px rgba(80, 104, 169, 0.3);">
              <span style="color: white; font-weight: bold; font-size: 16px;">✓</span>
            </div>
            <p style="font-size: 1.06rem; color: #4a5568; line-height: 1.6; margin: 0; padding-top: 4px;">Rekomendasi berbasis aturan dari pakar kurikulum</p>
          </div>
        </div>
      </div>

      <!-- Right: Image -->
      <div style="text-align: center; position: relative;">
        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 480px; height: 480px; background: radial-gradient(circle, rgba(80, 104, 169, 0.08) 0%, transparent 70%); border-radius: 50%; z-index: 0;"></div>
        
        <div style="position: relative; z-index: 1; display: inline-block; transition: transform 0.4s ease; cursor: pointer;" onmouseover="this.style.transform='translateY(-12px) scale(1.03)'" onmouseout="this.style.transform='translateY(0) scale(1)'">
          <img src="image/icon.png" alt="Ilustrasi FindPath" style="width: 100%; max-width: 440px; border-radius: 24px; background: white; padding: 30px; box-shadow: 0 18px 45px rgba(50, 78, 123, 0.18); transition: box-shadow 0.4s ease;" onmouseover="this.style.boxShadow='0 25px 60px rgba(50, 78, 123, 0.28)'" onmouseout="this.style.boxShadow='0 18px 45px rgba(50, 78, 123, 0.18)'">
        </div>
      </div>
    </div>
  </div>

  <!-- Responsive CSS -->
  <style>
    @media (max-width: 1024px) {
      #tentang > div {
        padding: 70px 35px !important;
      }
      #tentang > div > div {
        grid-template-columns: 1fr !important;
        gap: 50px !important;
      }
      #tentang h2 {
        font-size: 2.5rem !important;
        text-align: center !important;
      }
      #tentang > div > div > div:first-child {
        padding-right: 0 !important;
      }
      #tentang > div > div > div:first-child > div:nth-child(2) {
        margin-left: auto !important;
        margin-right: auto !important;
      }
      #tentang p {
        text-align: center !important;
      }
      #tentang > div > div > div:last-child {
        order: -1;
      }
    }

    @media (max-width: 768px) {
      #tentang > div {
        padding: 60px 25px !important;
      }
      #tentang h2 {
        font-size: 2.1rem !important;
      }
      #tentang p {
        font-size: 1rem !important;
      }
      #tentang img {
        max-width: 340px !important;
        padding: 25px !important;
      }
    }

    @media (max-width: 480px) {
      #tentang > div {
        padding: 50px 20px !important;
      }
      #tentang h2 {
        font-size: 1.8rem !important;
      }
      #tentang p {
        font-size: 0.95rem !important;
      }
      #tentang img {
        max-width: 290px !important;
        padding: 20px !important;
      }
    }
  </style>
</section>

  <style>
    @keyframes fadeInLeft {
      from {opacity: 0; transform: translateX(-30px);}
      to {opacity: 1; transform: translateX(0);}
    }
    @keyframes fadeInRight {
      from {opacity: 0; transform: translateX(30px);}
      to {opacity: 1; transform: translateX(0);}
    }
  </style>
</section>

    <!-- /About Section -->

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section accent-background">

      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">
              <h3>Mau Tahu Peminatan yang Cocok?</h3>
              <p>Mulai konsultasi singkat sekarang untuk mendapatkan rekomendasi peminatan jurusan yang sesuai dengan potensi dan tujuan karirmu.</p>
              <a class="cta-btn" href="login-user.php">Mulai Konsultasi</a>
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Call To Action Section -->

    <?php
    // Data tim sekarang didefinisikan secara statis di sini
    $team_members = [
      [
        'name' => 'Puguh Habibi',
        'position' => '23080960058',
      ],
      [
        'name' => 'Fajar Irham Hakim',
        'position' => '23080960076',
      ],
      [
        'name' => 'Thalita Azalia',
        'position' => '230800960078',
      ],
      [
        'name' => 'Asna Layyinatus Syifa',
        'position' => '23080960132',
      ],
      [
        'name' => 'Daffa Pratama',
        'position' => '23080960137',
      ],
      [
        'name' => 'Ahmad Anang',
        'position' => '23080960146',
      ],
      // Tambahkan anggota tim lain di sini jika perlu
    ];
    ?>
    <!-- Team Section -->
    <section id="team" class="team section">
    <!-- Team Section - Compact Version -->
<section id="team" class="team-compact section py-5" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
  <div class="container">
    <!-- Section Header -->
    <div class="text-center mb-4">
      <h3 class="fw-bold mb-2" style="color: #324e7b; font-size: 1.75rem;">Tim Pengembang</h3>
      <div style="width: 80px; height: 3px; background: linear-gradient(90deg, #5068a9, #86a6df); margin: 0 auto; border-radius: 2px;"></div>
      <p class="text-muted mt-3" style="font-size: 0.95rem;">Dikembangkan oleh mahasiswa Teknologi Informasi TIF-5B</p>
    </div>

    <!-- Team Members Grid -->
    <div class="row justify-content-center g-3">
      <?php foreach ($team_members as $index => $member) : 
        $colors = [
          'linear-gradient(135deg, #5068a9, #324e7b)',
          'linear-gradient(135deg, #324e7b, #5068a9)',
          'linear-gradient(135deg, #86a6df, #5068a9)',
          'linear-gradient(135deg, #5068a9, #86a6df)',
          'linear-gradient(135deg, #324e7b, #86a6df)',
          'linear-gradient(135deg, #86a6df, #324e7b)'
        ];
        $gradient = $colors[$index % 6];
      ?>
        <div class="col-lg-2 col-md-3 col-sm-4 col-6">
          <div class="team-card-compact" style="background: white; border-radius: 12px; padding: 20px 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); transition: all 0.3s ease; border: 1px solid rgba(80, 104, 169, 0.1);">
            <!-- Avatar with Initials -->
            <div class="avatar-compact" style="width: 60px; height: 60px; margin: 0 auto 12px; border-radius: 50%; background: <?php echo $gradient; ?>; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 10px rgba(80, 104, 169, 0.25);">
              <span style="color: white; font-weight: 700; font-size: 1.3rem; text-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                <?php 
                  $initials = '';
                  $words = explode(' ', $member['name']);
                  foreach($words as $word) {
                    $initials .= strtoupper(substr($word, 0, 1));
                  }
                  echo substr($initials, 0, 2);
                ?>
              </span>
            </div>
            
            <!-- Name -->
            <h6 class="mb-1" style="color: #324e7b; font-weight: 600; font-size: 0.85rem; line-height: 1.3;">
              <?php echo htmlspecialchars($member['name']); ?>
            </h6>
            
            <!-- ID/Position -->
            <p class="mb-0" style="color: #64748b; font-size: 0.7rem; font-weight: 400;">
              <?php echo htmlspecialchars($member['position']); ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<!-- /Team Section -->
     
</main>
  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">FindPath</strong> <span>All Rights Reserved</span></p>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>


  <!-- Vendor JS Files -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eI3M28C5U" crossorigin="anonymous"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
  
  <script>
  window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.navbar');
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });
</script>
</body>
</html>