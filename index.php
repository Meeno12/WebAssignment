<?php
include "koneksi.php";
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Kota Lama | Homestay di Semarang</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
  <link rel="icon" href="./logo.png" />

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
  <style>
    @media (min-width: 768px) {
      .w-md-25 {
        width: 25% !important;
      }
  
      .w-md-75 {
        width: 75% !important;
      }
    }

    .to_top {
      position: fixed;
      right: 10px;
      bottom: 10px;
      padding:10px;
      border-radius: 200px;
    }
    .to_top>svg {
      width: 35px;
      height: 35px;
    }
    :root {
      --text-theme: black;
      --bg-theme: #dbf9ff;
      --secondary-bg: white;
    }
    .text-theme {
      color: var(--text-theme) !important;
    }
    .bg-theme {
      background-color: var(--bg-theme) !important;
    }
    .secondary-bg {
      background-color: var(--secondary-bg) !important;
    }
  </style>
  <script>
    let dark = false;
    const scrollToTop = () => scrollTo({top: 0,behavior: 'smooth'})
    const switchTheme = () => {
      const { style } = document.documentElement;
      dark = !dark;
      if (dark) {
        style.setProperty('--text-theme', 'white');
        style.setProperty('--bg-theme', '#3e3e41');
        style.setProperty('--secondary-bg', '#656565');
      } else {
        style.setProperty('--text-theme', 'black');
        style.setProperty('--bg-theme', '#dbf9ff');
        style.setProperty('--secondary-bg', 'white');
      }
    }
    document.addEventListener("DOMContentLoaded", () => {
      const backToTop = document.getElementById("toTop");
      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });
      document.getElementById("time").innerHTML = new Date().toISOString().split("T").join(" ").slice(0, -5);;
    });

  </script>
</head>

<body class="text-theme">
  <!-- scrollTop -->
  <div class="to_top bg-theme d-none" id="toTop" onclick="scrollToTop()"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"stroke-width="2" stroke-linecap="round" stroke-linejoin="round"class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-up"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M12 5l0 14" /><path d="M18 11l-6 -6" /><path d="M6 11l6 -6" /></svg></div>

  <!-- nav begin -->
  <nav class="navbar secondary-bg navbar-expand-lg bg-body-tertiary sticky-top">
    <div class="container secondary-bg">
      <a class="navbar-brand fw-bold text-theme" href="#">Kota Lama Homestay</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
          <li class="nav-item">
            <a class="nav-link text-theme" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-theme" href="#article">Article</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-theme" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-theme" href="#schedule">Schedule</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-theme" href="#about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-theme" href="login.php" target="_blank">Login</a>
          </li>
          <button  class="bg-theme text-theme" onclick="switchTheme()">Switch</button>
        </ul>
      </div>
    </div>
  </nav>
  <!-- nav end -->

  <!-- hero begin -->
  <section id="hero" class="text-center text-sm-start p-5 bg-theme">
    <div class="container">
      <div class="d-sm-flex flex-sm-row-reverse align-items-center">
        <img src="https://i.pinimg.com/1200x/fd/91/37/fd9137c23a0f3c4fb46c6bd9d75df22e.jpg" class="img-fluid" width="300"
          alt="Suasana homestay di Semarang" />
        <div>
          <h1 class="fw-bold display-4">
            Menginap Hangat di Kota Semarang
          </h1>
          <h4 class="lead display-6">
            Homestay nyaman dengan sentuhan arsitektur kolonial, dekat dengan
            Gereja Blenduk, Taman Srigunting, dan kuliner khas Semarang.
          </h4>
          <h4 id="time"></h4>
        </div>
      </div>
    </div>
  </section>
  <!-- hero end -->

  <!-- article begin -->
  <section id="article" class="text-center p-5 secondary-bg">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">article</h1>
      <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql);
        while ($row = $hasil->fetch_assoc()) {
        ?>
        <div class="col">
          <div class="card h-100 secondary-bg text-theme">
            <?php if ($row['gambar'] != '') {
              $src = filter_var($row['gambar'], FILTER_VALIDATE_URL) !== false ? $row['gambar'] : 'img/' . $row['gambar'];
            ?>
            <img src="<?= htmlspecialchars($src) ?>" class="card-img-top object-fit-cover" style="aspect-ratio: 3/2"
              alt="<?= htmlspecialchars($row['judul']) ?>" />
            <?php } ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
              <p class="card-text">
                <?= htmlspecialchars($row['isi']) ?>
              </p>
            </div>
            <div class="card-footer">
              <small class="text-theme"><?= $row['tanggal'] ?></small>
            </div>
          </div>
        </div>
        <?php
        }
        ?>
      </div>
    </div>
  </section>
  <!-- article end -->

  <!-- gallery begin -->
  <section id="gallery" class="text-center p-5 bg-theme">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3">gallery</h1>
      <div id="carouselExample" class="carousel slide">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="https://i.pinimg.com/1200x/20/a8/61/20a861b6715a50972da9eed46baca66a.jpg" class="d-block w-100 object-fit-cover" style="aspect-ratio: 3/2"
              alt="Ruang tamu" />
          </div>
          <div class="carousel-item">
            <img src="https://i.pinimg.com/1200x/fd/91/37/fd9137c23a0f3c4fb46c6bd9d75df22e.jpg" class="d-block w-100 object-fit-cover" style="aspect-ratio: 3/2"
              alt="Kamar tidur" />
          </div>
          <div class="carousel-item">
            <img src="https://i.pinimg.com/736x/03/c8/8b/03c88bccbdc4cd87daeb8a430a39ba72.jpg" class="d-block w-100 object-fit-cover" style="aspect-ratio: 3/2"
              alt="Area sarapan" />
          </div>
          <div class="carousel-item">
            <img src="https://i.pinimg.com/1200x/5d/d5/cb/5dd5cbd3a09a7c55b10c37482754b674.jpg" class="d-block w-100 object-fit-cover" style="aspect-ratio: 3/2"
              alt="Taman homestay" />
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    </div>
  </section>
  <!-- gallery end -->
  <!-- schedule start -->
  <!-- Ceritanya jadwal penginapan sama rumah yang dipakai -->

  <section id="schedule" class="px-2 py-4 secondary-bg">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3 text-center">schedule</h1>
      <div class="row row-cols-2 row-cols-md-3 g-4 justify-content-center">
        <div class="col">
          <div class="card h-100 secondary-bg text-theme">
            <div class="card-body">
              <h5 class="card-title">Senin</h5>
              <ul class="card-text">
                <li>Joko - Melati</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 secondary-bg text-theme">
            <div class="card-body">
              <h5 class="card-title">Selasa</h5>
              <ul class="card-text">
                <li>Joko - Melati</li>
                <li>Bowo - Mawar</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 secondary-bg text-theme">
            <div class="card-body">
              <h5 class="card-title">Rabu</h5>
              <ul class="card-text">
                <li>Joko - Melati</li>
                <li>Bowo - Mawar</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-8">
          <div class="card h-100 secondary-bg text-theme">
            <div class="card-body">
              <h5 class="card-title">Kamis</h5>
              <ul class="card-text">
                <li>Gibran - Mawar</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 secondary-bg text-theme">
            <div class="card-body">
              <h5 class="card-title">Jumat</h5>
              <ul class="card-text">
                <li>Saroni - Melati</li>
                <li>Gibran - Mawar</li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- schedule end -->
  <!-- about start -->
  <section id="about" class="px-2 py-4 bg-theme">
    <div class="container">
      <h1 class="fw-bold display-4 pb-3 text-center">about me</h1>
      <div class="d-sm-flex flex-wrap flex-sm-row align-items-center">
        <div class="w-100 w-md-25 pe-0 pe-md-4 pb-4 pb-md-0">
          <img
            src="https://cdn.donmai.us/sample/f3/2b/__shameimaru_aya_touhou_drawn_by_miix777__sample-f32bd7b379d7b5af3e41f0043a421eb4.jpg"
            class="rounded-circle w-100" />
        </div>
        <p class="ps-0 md-ps-5 w-100 w-md-75">
          Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit eum fuga architecto, error repellat adipisci
          libero beatae aut velit illum facilis ratione soluta minus nobis voluptatem similique impedit culpa cumque ad
          nisi. Adipisci iusto eius dicta earum placeat reprehenderit dignissimos nobis dolores libero, molestias quaerat
          commodi, officia dolore magnam exercitationem.
        </p>
      </div>
    </div>
  </section>
  <!-- about end --
  <!-- footer begin -->
  <footer class="text-center secondary-bg p-5">
    <div>
      <a href="#"><i class="text-theme bi bi-instagram h2 p-2 text-dark"></i></a>
      <a href="#"><i class="text-theme bi bi-twitter h2 p-2 text-dark"></i></a>
      <a href="#"><i class="text-theme bi bi-whatsapp h2 p-2 text-dark"></i></a>
    </div>
    <div>Helmi Abdillah &copy; 2026</div>
  </footer>
  <!-- footer end -->

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
</body>

</html>