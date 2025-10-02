<?php
include ("./config2.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Portofolio Adelleya Haryani</title>
  <meta content="" name="description">
  <meta content="" name="keywords">


  <!-- Vendor CSS Files -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <!-- AOS CSS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: false,
    mirror: true
  });
</script>



  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<script>
const translations = {
  en: {
    "nav-home": "Home",
    "nav-about": "About",
    "nav-exp": "Experience",
    "nav-project": "Project",
    "nav-cert": "Certificate",
    "nav-contact": "Contact & Feedback",

    // section titles
    "about-title": "About Me",
    "exp-title": "Experience",
    "exp-sub": "My journey and activities",
    "project-title": "Project Design",
    "project-sub": "This is my project",
    "cert-title": "Certificate",
    "cert-sub": "Here are some of my achievements and certifications",
    "contact-title": "Send Message Us",
    "contact-get": "Get in Touch"
  },
  id: {
    "nav-home": "Beranda",
    "nav-about": "Tentang",
    "nav-exp": "Pengalaman",
    "nav-project": "Proyek",
    "nav-cert": "Sertifikat",
    "nav-contact": "Kontak & Feedback",

    // section titles
    "about-title": "Tentang Saya",
    "exp-title": "Pengalaman",
    "exp-sub": "Perjalanan dan aktivitas saya",
    "project-title": "Desain Proyek",
    "project-sub": "Ini adalah proyek saya",
    "cert-title": "Sertifikat",
    "cert-sub": "Beberapa pencapaian dan sertifikasi saya",
    "contact-title": "Kirim Pesan",
    "contact-get": "Hubungi Saya"
  }
};

function setLanguage(lang) {
  for (const key in translations[lang]) {
    const el = document.getElementById(key);
    if (el) el.innerHTML = translations[lang][key];
  }
}
</script>

<body>


  <!-- ======= Header ======= -->
  <header id="header" class="fixed-top">
    <div class="container d-flex align-items-center justify-content-between">

      <h1 class="logo"><a href="index.html">LeyaFolio</a></h1>
      <!-- Uncomment below if you prefer to use an image logo -->
      <!-- <a href="index.html" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

      <nav id="navbar" class="navbar">
        <ul>
          <li><a class="nav-link scrollto active" href="#hero">Home</a></li>
          <li><a class="nav-link scrollto" href="#about">About</a></li>
          <li><a class="nav-link scrollto " href="#Experince">Experince</a></li>
          <li><a class="nav-link scrollto " href="#Project">Project</a></li>
          <li><a class="nav-link scrollto " href="#certificate">Certificate</a></li>
          <li><a class="nav-link scrollto" href="#contact">Contact and feedback</a></li>
        </ul>
        <i class="bi bi-list mobile-nav-toggle"></i>
      </nav><!-- .navbar -->
    </div>
  </header><!-- End Header -->


  

  <!-- ======= Hero Section ======= -->
  <div id="hero" class="hero route bg-image" style="background-image: url(assets/img/hero-bg.jpg)">
    <div class="overlay-itro"></div>
    <div class="hero-content display-table">
      <div class="table-cell">
        <div class="container">
          <!--<p class="display-6 color-d">Hello, world!</p>-->
          <h1 class="hero-title mb-4">I am Adelleya Haryani</h1>
          <p class="hero-subtitle"><span class="typed" data-typed-items="Web Developer | junior software enggineer"></span></p>
          <!-- <p class="pt-3"><a class="btn btn-primary btn js-scroll px-4" href="#about" role="button">Learn More</a></p> -->
        </div>
      </div>
    </div>
  </div><!-- End Hero Section -->

  <main id="main">

    <!-- ======= About Section ======= -->
<!-- ======= About Section ======= -->
<section id="about" class="about-mf sect-pt4 route">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="box-shadow-full p-4 rounded" style="background:#fff;" data-aos="fade-up">
          <div class="row align-items-center">

            <!-- Foto & Info -->
            <div class="col-md-4 text-center mb-4" data-aos="fade-right">
              <img src="assets/img/testimonial-2.jpg" 
                   class="img-fluid rounded-circle shadow mb-3" 
                   alt="Profile" width="200">
              <h4 class="mb-1">Adelleya Haryani</h4>
            </div>

            <!-- About Me -->
            <div class="col-md-8" data-aos="fade-left">
              <div class="about-me">
                <h5 class="mb-3">About Me</h5>
                <p class="lead text-justify">
                Hi, my name is <b>Adelleya Haryani</b> born in Jakarta on June 14, 2006.
I graduated from <b>SMKS Telekomunikasi Telesandi Bekasi</b>, majoring in Software Engineering.
During school, I learned a lot about developing web-based and desktop applications, as well as designing applications and websites.
In addition, I completed a 6-month internship at Bank BRI, where I gained administrative experience such as entering and managing data, among other tasks.
I enjoy learning new things, working in a team, and I am ready to improve my skills both in the professional field and in real projects.
              </div>

              <!-- Skills -->
              <div class="row mt-4">
                <div class="col-md-6" data-aos="zoom-in">
                  <h6 class="mb-2">Hard Skills</h6>
                  <ul class="list-unstyled">
                    <li>💻 UI/UX Design</li>
                    <li>🎨 Graphic Design</li>
                    <li>🌐 Web Development</li>
                    <li>🗄️ Database Management</li>
                  </ul>
                </div>
                <div class="col-md-6" data-aos="zoom-in" data-aos-delay="200">
                  <h6 class="mb-2">Soft Skills</h6>
                  <ul class="list-unstyled">
                    <li>🤝 Communication</li>
                    <li>👥 Teamwork</li>
                    <li>💡 Problem Solving</li>
                    <li>⏳ Time Management</li>
                    <li>✨ Creativity</li>
                  </ul>
                </div>
              </div>

              <!-- Software -->
              <div class="mt-4" data-aos="fade-up">
                <div class="col-md-6" data-aos="zoom-in">
                <h6 class="mb-2">Software</h6>
                <div class="d-flex gap-3 flex-wrap">
                  <img src="assets/img/canva.jpg" alt="Figma" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/capcut.jpg" alt="Photoshop" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/chatgpt.jpg" alt="Illustrator" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/vsc.jpg" alt="VS Code" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/xampp.jpg" alt="XAMPP" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/pinterest.jpg" alt="Pinterest" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/ms.word.jpg" alt="MS Word" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/ppt.jpg" alt="ppt" width="40" class="shadow-sm rounded p-1 bg-light">
                  <img src="assets/img/excel.jpg" alt="excel" width="40" class="shadow-sm rounded p-1 bg-light">
                </div>
              </div>

            </div> <!-- end col-md-8 -->
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- End About Section -->

<!-- Tambahin AOS -->
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true
  });
</script>

<!-- End About Section -->

    <!-- ======= Experience Section ======= -->
    <section id="Experince" class="sect-pt4 route">
  <div class="container">
    <div class="row">
      <div class="col-sm-12" data-aos="fade-down">
        <div class="title-box text-center">
          <h3 class="title-a">Experience</h3>
          <p class="subtitle-a">My journey and activities</p>
          <div class="line-mf"></div>
        </div>
      </div>
    </div>

    <div class="row">

      <!-- Experience Card 1 -->
      <div class="col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="card shadow-sm border-0 rounded-3">
          <img src="assets/img/experince.jpg" class="card-img-top rounded-top" alt="Experience 1">
          <div class="card-body text-center">
            <h5 class="card-title">Internship at BRI</h5>
            <p class="card-text">
              I learned administration and back-office tasks, handling documents and customer service workflow. 
              In addition, I was responsible for archiving customer loan documents during my 6-month internship 
              at BRI, from July 2024 to December 2024.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

</section><!-- End Experience Section -->

   
        <!-- ======= Project Section ======= -->
        <section id="Project" class="Project-mf sect-pt4 route">
  <div class="container">
    <div class="row">
      <div class="col-sm-12" data-aos="fade-down">
        <div class="title-box text-center">
          <h3 class="title-a">Project Design</h3>
          <p class="subtitle-a">this is my project</p>
          <div class="line-mf"></div>
        </div>
      </div>
    </div>

    <!-- === Photo Project === -->
    <div class="row justify-content-center">
      <div class="col-sm-12 text-center mb-4" data-aos="zoom-in">
        <h4>📸 Photo Projects (UI/UX & Figma)</h4>
      </div>

      <!-- Project 1 -->
      <div class="col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="work-box text-center">
          <a href="assets/img/project-1.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox">
            <div class="work-img">
              <img src="assets/img/project-1.jpg" alt="Prototype" class="img-fluid">
            </div>
          </a>
          <h2 class="w-title mt-2">Prototype</h2>
          <div class="w-more">
            <span class="w-ctegory">Web Design</span> / <span class="w-date">14 Okt 2024</span>
          </div>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="work-box text-center">
          <a href="assets/img/project-3.jpg" data-gallery="portfolioGallery" class="portfolio-lightbox">
            <div class="work-img">
              <img src="assets/img/project-3.jpg" alt="Prototype" class="img-fluid">
            </div>
          </a>
          <h2 class="w-title mt-2">Prototype</h2>
          <div class="w-more">
            <span class="w-ctegory">Web Design</span> / <span class="w-date">24 Okt 2024</span>
          </div>
        </div>
      </div>

      <!-- Project 3 -->
      <div class="col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="work-box text-center">
          <a href="assets/img/section 1 (4).png" data-gallery="portfolioGallery" class="portfolio-lightbox">
            <div class="work-img">
              <img src="assets/img/section 1 (4).png" alt="Cover Cd" class="img-fluid">
            </div>
          </a>
          <h2 class="w-title mt-2">Cover Cd</h2>
          <div class="w-more">
            <span class="w-ctegory">Design Cd</span> / <span class="w-date">12 April 2025</span>
          </div>
        </div>
      </div>

      <!-- Project 4 -->
      <div class="col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="400">
        <div class="work-box text-center">
          <a href="assets/img/logo.png" data-gallery="portfolioGallery" class="portfolio-lightbox">
            <div class="work-img">
              <img src="assets/img/logo.png" alt="Logo Brand" class="img-fluid">
            </div>
          </a>
          <h2 class="w-title mt-2">Logo Brand</h2>
          <div class="w-more">
            <span class="w-ctegory">Design Logo</span> / <span class="w-date">16 Mei 2025</span>
          </div>
        </div>
      </div>

      <!-- Project 5 -->
      <div class="col-md-4 col-sm-6 mb-4" data-aos="fade-up" data-aos-delay="500">
        <div class="work-box text-center">
          <a href="assets/img/POSTER.png" data-gallery="portfolioGallery" class="portfolio-lightbox">
            <div class="work-img">
              <img src="assets/img/POSTER.png" alt="Poster City Light" class="img-fluid">
            </div>
          </a>
          <h2 class="w-title mt-2">Poster City Light</h2>
          <div class="w-more">
            <span class="w-ctegory">Design Poster</span> / <span class="w-date">27 September 2025</span>
          </div>
        </div>
      </div>
    </div>

    <!-- ======= Video Project Section ======= -->
    <div class="row mt-5">
      <div class="col-sm-12" data-aos="fade-down">
        <div class="title-box text-center">
          <h3 class="title-a">Video Projects</h3>
          <p class="subtitle-a">this is my project</p>
          <div class="line-mf"></div>
        </div>
      </div>
    </div>

    <!-- Example YouTube Embed -->
    <div class="row">
      <div class="col-md-6 mb-4 mx-auto" data-aos="zoom-in">
        <div class="ratio ratio-16x9 shadow rounded">
          <iframe 
            src="https://www.youtube.com/embed/jvkTqS32Ywo" 
            title="YouTube video project" 
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
            allowfullscreen>
          </iframe>
        </div>
      </div>
    </div>

  </div>
</section>

    </section><!-- End Project Section -->

   <!-- ======= Certificate Section ======= -->
<section id="certificate" class="sect-pt4 route">
  <div class="container">
    <div class="row">
      <div class="col-sm-12">
        <div class="title-box text-center" data-aos="fade-down">
          <h3 class="title-a">Certificate</h3>
          <p class="subtitle-a">Here are some of my achievements and certifications</p>
          <div class="line-mf"></div>
        </div>
      </div>
    </div>

    <div class="row justify-content-center">

      <!-- Certificate Card 1 -->
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="100">
        <div class="card shadow-sm border-0 rounded-3 text-center">
          <img src="assets/img/sertif3.jpg" class="card-img-top rounded-top" alt="Certificate 1">
          <div class="card-body">
            <h5 class="card-title">Certificate Of Competency</h5>
          </div>
        </div>
      </div>

      <!-- Certificate Card 2 -->
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="200">
        <div class="card shadow-sm border-0 rounded-3 text-center">
          <img src="assets/img/sertif4.jpg" class="card-img-top rounded-top" alt="Certificate 2">
          <div class="card-body">
            <h5 class="card-title">Certificate Of Expertise level 1</h5>
          </div>
        </div>
      </div>

      <!-- Certificate Card 3 -->
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="300">
        <div class="card shadow-sm border-0 rounded-3 text-center">
          <img src="assets/img/sertif 5.jpg" class="card-img-top rounded-top" alt="Certificate 3">
          <div class="card-body">
            <h5 class="card-title">Certificate Of Expertise level 2</h5>
          </div>
        </div>
      </div>

      <!-- Certificate Card 4 -->
      <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="400">
        <div class="card shadow-sm border-0 rounded-3 text-center">
          <img src="assets/img/new.jpg" class="card-img-top rounded-top" alt="Certificate 4">
          <div class="card-body">
            <h5 class="card-title">Certificate Of Achievement</h5>
            <p class="card-text">Basic English 2: Pre-Intermediate</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

</section>



   <<!-- ======= Contact Section ======= -->
<section id="contact" class="paralax-mf footer-paralax bg-image sect-mt4 route" 
  style="background-image: url(assets/img/overlay-bg.jpg)">
  <div class="overlay-mf"></div>
  <div class="container">
    <div class="row">
      <div class="col-sm-12">
        <div class="contact-mf">
          <div id="contact" class="box-shadow-full">
            <div class="row">
              
              <!-- LEFT FORM -->
              <div class="col-md-6" data-aos="fade-up">
                <div class="title-box-2" data-aos="fade-right">
                  <h5 class="title-left">Send Message Us</h5>
                </div>
                <div>
                  <form id="contactForm" action="forms/contact.php" method="post" role="form" class="php-email-form" data-aos="zoom-in">
                    <div class="row">
                      <div class="col-md-12 mb-3">
                        <div class="form-group">
                          <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" required>
                        </div>
                      </div>
                      <div class="col-md-12 mb-3">
                        <div class="form-group">
                          <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required>
                        </div>
                      </div>
                      <div class="col-md-12 mb-3">
                        <div class="form-group">
                          <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
                        </div>
                      </div>
                      <div class="col-md-12 text-center my-3">
                        <div class="loading">Loading</div>
                        <div class="error-message"></div>
                        <div class="sent-message">Your message has been sent. Thank you!</div>
                      </div>
                      <div class="col-md-12 text-center">
                        <button type="submit" class="button button-a button-big button-rouded">Send Message</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>

              <!-- RIGHT CONTACT INFO -->
              <div class="col-md-6" data-aos="fade-left">
                <div class="title-box-2 pt-4 pt-md-0">
                  <h5 class="title-left">Get in Touch</h5>
                </div>
                <div class="more-info" data-aos="zoom-in">
                  <p class="lead" style="text-align: center;">
                    Please input your opinion about my portfolio,<br>
                    how do you see my portfolio and maybe there are shortcomings.<br><br>
                    Thank You !
                  </p>
                  <ul class="lead" style="text-align: center;" data-aos="fade-up">
                    <li><span class="bi bi-geo-alt"></span> (17510) Bekasi, West Java</li>
                    <li><span class="bi bi-phone"></span> (+62) 851-5643-5214</li>
                    <li><span class="bi bi-envelope"></span> adelleyaharyani8@gmail.com</li>
                  </ul>
                </div>
                <div class="socials" data-aos="fade-up">
                  <ul style="text-align: center;">
                    <li>
                      <a href="https://www.instagram.com/__lydel?igsh=cjhycGM4aTVjZnlr ">
                        <img src="assets/img/ig.jpg" alt="Instagram" style="width:35px; height:35px; object-fit:contain;">
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
              <!-- END RIGHT -->
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><!-- End Contact Section -->

<!-- 🔥 SweetAlert2 Script -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault(); // biar ga reload

    // Popup lucu
    Swal.fire({
      title: '🎉 Thank You!',
      text: 'Your message has been sent successfully!',
      icon: 'success',
      confirmButtonText: 'Okay 😊',
      background: '#fdf6f0',
      color: '#333',
      confirmButtonColor: '#4e73df'
    });

    // reset form
    this.reset();
  });
</script>


<!-- Tambahin di <head> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

<!-- Tambahin sebelum </body> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init({
    duration: 1000, // durasi animasi
    once: true      // animasi jalan sekali
  });
</script>

  </main><!-- End #main -->
  <div id="preloader"></div>
  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>


  <script src="assets/js/main.js"></script>

</body>

</html>