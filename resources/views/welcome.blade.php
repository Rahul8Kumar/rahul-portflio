<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Rahul Kumar - Portfolio</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/favicon.png')}}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png')}}" rel="apple-touch-icon">

  

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/aos/aos.css')}}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('assets/css/main.css')}}" rel="stylesheet">

  <style>
  /* Uniform Portfolio Image Styling */
.portfolio-img {
  width: 100%;
  height: 250px; /* Adjust this height as needed */
  object-fit: cover; /* Crops image nicely without distortion */
  border-radius: 10px; /* Optional - gives smooth rounded corners */
}

/* Ensure portfolio content looks aligned */
.portfolio-content {
  overflow: hidden;
  border-radius: 10px;
  background: #fff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transition: transform 0.3s ease-in-out;
}

.portfolio-content:hover {
  transform: translateY(-5px);
}

</style>

</head>

<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
      <img src="{{ asset('assets/img/my-profile-img.png')}}" alt="" class="img-fluid rounded-circle">
    </div>

    <a href="index.html" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="assets/img/logo.png" alt=""> -->
      <h1 class="sitename">Rahul Kumar</h1>
    </a>

    <div class="social-links text-center">
      <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
      <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
      <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
      <a href="#" class="google-plus"><i class="bi bi-skype"></i></a>
      <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
    </div>

    <nav id="navmenu" class="navmenu">
      <ul>
        <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i>Home</a></li>
        <li><a href="#about"><i class="bi bi-person navicon"></i> About</a></li>
        <li><a href="#resume"><i class="bi bi-file-earmark-text navicon"></i> Resume</a></li>
        <li><a href="#portfolio"><i class="bi bi-images navicon"></i> Portfolio</a></li>
        <li><a href="#services"><i class="bi bi-hdd-stack navicon"></i> Services</a></li>
        <li class="dropdown"><a href="#"><i class="bi bi-menu-button navicon"></i> <span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
          <ul>
            <li><a href="#">Dropdown 1</a></li>
            <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="#">Deep Dropdown 1</a></li>
                <li><a href="#">Deep Dropdown 2</a></li>
                <li><a href="#">Deep Dropdown 3</a></li>
                <li><a href="#">Deep Dropdown 4</a></li>
                <li><a href="#">Deep Dropdown 5</a></li>
              </ul>
            </li>
            <li><a href="#">Dropdown 2</a></li>
            <li><a href="#">Dropdown 3</a></li>
            <li><a href="#">Dropdown 4</a></li>
          </ul>
        </li>
        <li><a href="#contact"><i class="bi bi-envelope navicon"></i> Contact</a></li>
      </ul>
    </nav>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in" class="">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <h2>Rahul Kumar</h2>
        <p>I'm <span class="typed" data-typed-items=" Developer, Freelancer, PHP Developer, Laravel Developer">Software Developer</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
<section id="about" class="about section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>About</h2>
    <p>I’m <strong>Rahul Kumar</strong>, a passionate and detail-oriented <strong>PHP & Laravel Developer</strong> with hands-on experience in building dynamic, secure, and scalable web applications. I specialize in crafting responsive interfaces and efficient backend systems using <strong>PHP, Laravel, MySQL, JavaScript, HTML, CSS, and Bootstrap</strong>.</p>

    <p>Over the past few years, I’ve worked on a variety of projects — from <strong>student management systems</strong> and <strong>exam portals</strong> to <strong>payment dashboards</strong> and <strong>institute automation platforms</strong>. My development approach combines functionality with design precision, ensuring smooth user experiences and robust data handling.</p>

    <p>I’m continuously learning new technologies and improving my skills to stay ahead in the ever-evolving web development landscape. My ultimate goal is to build innovative digital solutions that help organizations operate more efficiently and deliver better value to users.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4 justify-content-center">
      <div class="col-lg-4">
        <img src="assets/img/my-profile-img.png" class="img-fluid rounded-3 shadow-sm" alt="Rahul Kumar Profile Image">
      </div>
      <div class="col-lg-8 content">
        <h2>PHP & Laravel Developer</h2>
        <p class="fst-italic py-3">
          Turning ideas into interactive, secure, and optimized web applications.
        </p>
        <div class="row">
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i> <strong>Birthday::</strong> <span id="birthDate">21 January 2002</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span>www.rahulkumar.dev</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>+91 7070288366</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>City:</strong> <span>Gopalganj, Bihar, India</span></li>
            </ul>
          </div>
          <div class="col-lg-6">
            <ul>
              <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span id="age"></span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Degree:</strong> <span>B.Tech in Computer Science & Engineering</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>rahul12.r20@gmail.com</span></li>
              <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>Available</span></li>
            </ul>
          </div>
        </div>
        <p class="py-3">
          I love solving real-world problems through code and continuously strive to improve user experience through innovation and clean design. Every project I work on is a step toward becoming a more refined and creative developer.
        </p>
      </div>
    </div>

  </div>

</section>
<!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-emoji-smile"></i>
          <span data-purecounter-start="0" data-purecounter-end="25" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Happy Clients</strong> <span>Successfully delivered projects</span></p>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-journal-richtext"></i>
          <span data-purecounter-start="0" data-purecounter-end="45" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Projects</strong> <span>Web applications & websites developed</span></p>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-headset"></i>
          <span data-purecounter-start="0" data-purecounter-end="1200" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Hours of Support</strong> <span>Dedicated to client solutions & maintenance</span></p>
        </div>
      </div><!-- End Stats Item -->

      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-code-slash"></i>
          <span data-purecounter-start="0" data-purecounter-end="10000" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Lines of Code</strong> <span>Written with passion and precision</span></p>
        </div>
      </div><!-- End Stats Item -->

    </div>

  </div>

</section>
<!-- /Stats Section -->

    <!-- Skills Section -->
<section id="skills" class="skills section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Skills</h2>
    <p>Experienced in developing dynamic and responsive web applications using modern technologies and frameworks.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row skills-content skills-animation">

      <div class="col-lg-6">

        <div class="progress">
          <span class="skill"><span>HTML</span> <i class="val">100%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>CSS / Bootstrap</span> <i class="val">95%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>JavaScript / jQuery</span> <i class="val">85%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->

      </div>

      <div class="col-lg-6">

        <div class="progress">
          <span class="skill"><span>PHP</span> <i class="val">95%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>Laravel Framework</span> <i class="val">90%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->

        <div class="progress">
          <span class="skill"><span>MySQL / Database Management</span> <i class="val">90%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->
     

      </div>
      <div class="col-md-6">
           <div class="progress">
          <span class="skill"><span>Ajax</span> <i class="val">90%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          </div>
        </div><!-- End Skills Item -->
              <div class="col-md-6">

        <div class="progress">
          <span class="skill"><span>API / Rest API</span> <i class="val">95%</i></span>
          <div class="progress-bar-wrap">
            <div class="progress-bar" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
        </div><!-- End Skills Item -->
      </div>

    </div>

  </div>

</section>
<!-- /Skills Section -->
<!-- Resume Section -->
<section id="resume" class="resume section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Resume</h2>
    <p>Full Stack PHP & Laravel Developer with 2+ years of experience in designing, developing, and maintaining scalable, secure, and user-friendly web applications. Skilled in full-stack development, REST API integration, and database optimization with a strong foundation in Agile methodologies and modern web technologies.</p>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="row">

      <!-- Left Column -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <h3 class="resume-title">Summary</h3>

        <div class="resume-item pb-0">
          <h4>Rahul Kumar</h4>
          <p><em>Senior Full Stack PHP & Laravel Developer with expertise in backend and frontend development. Proficient in PHP, Laravel, MySQL, JavaScript, and API integration. Dedicated to delivering optimized, responsive, and secure applications while maintaining clean and efficient code.</em></p>
          <ul>
            <li>Gopalganj, Bihar, India</li>
            <li>+91 70702 88366</li>
            <li>rahul12.r20@gmail.com</li>
            <li><a href="https://www.linkedin.com/in/rahulkumar79" target="_blank">linkedin.com/in/rahulkumar79</a></li>
          </ul>
        </div><!-- End Resume Item -->

        <h3 class="resume-title">Education</h3>

        <div class="resume-item">
          <h4>Bachelor of Technology (B.Tech) in Computer Science &amp; Engineering</h4>
          <h5>2020 - 2024</h5>
          <p><em>Maharishi Markandeshwar (Deemed to be) University, Mullana, Haryana</em></p>
          <p>Focused on computer science fundamentals, web technologies, and database systems. Completed multiple academic and professional projects in PHP, Laravel, and MySQL.</p>
        </div><!-- End Resume Item -->

        <h3 class="resume-title">Certifications</h3>
        <div class="resume-item">
          <ul>
            <li>PHP Laravel Certificate — Coding Ninjas</li>
            <li>PHP for Beginners 2023 (The Complete PHP MySQL Course) — Udemy</li>
            <li>Web Development Bootcamp (MERN Stack) — Code Help</li>
          </ul>
        </div><!-- End Resume Item -->
      </div>

      <!-- Right Column -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">

        <h3 class="resume-title">Professional Experience</h3>

        <div class="resume-item">
          <h4>PHP Developer</h4>
          <h5>Mar 2023 – Present</h5>
          <p><em>Mania Group of Technology, Patna, Bihar</em></p>
          <ul>
            <li>Building and optimizing dynamic web solutions using PHP, Laravel, and MySQL.</li>
            <li>Integrated RESTful APIs and improved backend performance for business-critical systems.</li>
            <li>Enhanced UI/UX and implemented AJAX for real-time data handling.</li>
          </ul>
        </div><!-- End Resume Item -->

        <div class="resume-item">
          <h4>PHP Developer</h4>
          <h5>May 2023 – Feb 2025</h5>
          <p><em>SOI Technology, Gopalganj, Bihar</em></p>
          <ul>
            <li>Developed and maintained scalable web applications using PHP, MySQL, JavaScript, and Laravel.</li>
            <li>Worked on modules including student management, payment automation, and exam portals.</li>
            <li>Optimized application performance and maintained secure database architecture.</li>
          </ul>
        </div><!-- End Resume Item -->

        <h3 class="resume-title">Key Projects</h3>

        <div class="resume-item">
          <ul>
            <li><strong>MLM System (marrsinfra.com):</strong> Built a PHP-MySQL based MLM platform with multi-level user hierarchies, referral tracking, and automated commission systems.</li>
            <li><strong>ERP System (bvv.co.in):</strong> Developed a custom ERP for college management including student, faculty, fees, and exam modules with role-based access.</li>
            <li><strong>POSLite (siddhisunrises.com):</strong> Created a lightweight POS system with real-time billing, inventory tracking, and responsive UI using AJAX and REST APIs.</li>
          </ul>
        </div><!-- End Resume Item -->

      </div>

    </div>

  </div>

</section><!-- /Resume Section -->

<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Portfolio</h2>
    <p>A showcase of my most impactful web development projects, built using PHP, Laravel, MySQL, JavaScript, Bootstrap, and REST APIs. Each project reflects my focus on clean code, scalability, and user-centric design.</p>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

      <!-- Portfolio Filters -->
      <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <li data-filter="*" class="filter-active">All</li>
        <li data-filter=".filter-web">Web App</li>
        <li data-filter=".filter-system">System</li>
      </ul><!-- End Portfolio Filters -->

      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

        <!-- MLM System -->
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-web">
          <div class="portfolio-content h-100">
            <img src="assets/img/portfolio/mlm-system.jpeg" class="img-fluid portfolio-img" alt="MLM System">
            <div class="portfolio-info">
              <h4>MLM System</h4>
              <p>PHP-MySQL based MLM platform with multi-level user hierarchies, referral tracking, and automated commission payouts using AJAX & REST APIs.</p>
              <a href="assets/img/portfolio/mlm-system.jpeg" title="MLM System" data-gallery="portfolio-gallery-web" class="glightbox preview-link">
                <i class="bi bi-zoom-in"></i>
              </a>
              <a href="https://marrsinfra.com" target="_blank" title="Live Project" class="details-link">
                <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
        </div><!-- End Portfolio Item -->

        <!-- ERP System -->
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-system">
          <div class="portfolio-content h-100">
            <img src="assets/img/portfolio/erp-system.png" class="img-fluid portfolio-img" alt="ERP System">
            <div class="portfolio-info">
              <h4>ERP System</h4>
              <p>Custom ERP for college management including modules for students, faculty, exams, fees, and attendance with secure, role-based access control.</p>
              <a href="assets/img/portfolio/erp-system.png" title="ERP System" data-gallery="portfolio-gallery-system" class="glightbox preview-link">
                <i class="bi bi-zoom-in"></i>
              </a>
              <a href="https://bvv.co.in" target="_blank" title="Live Project" class="details-link">
                <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
        </div><!-- End Portfolio Item -->

        <!-- POSLite -->
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-web">
          <div class="portfolio-content h-100">
            <img src="assets/img/portfolio/poslite.png" class="img-fluid portfolio-img" alt="POSLite System">
            <div class="portfolio-info">
              <h4>POSLite</h4>
              <p>Lightweight POS system for small businesses with real-time billing, inventory tracking, and sales reporting using AJAX and REST APIs.</p>
              <a href="assets/img/portfolio/poslite.png" title="POSLite" data-gallery="portfolio-gallery-web" class="glightbox preview-link">
                <i class="bi bi-zoom-in"></i>
              </a>
              <a href="https://siddhisunrises.com" target="_blank" title="Live Project" class="details-link">
                <i class="bi bi-link-45deg"></i>
              </a>
            </div>
          </div>
        </div><!-- End Portfolio Item -->

      </div><!-- End Portfolio Container -->

    </div>

  </div>

</section><!-- /Portfolio Section -->

 <!-- Services Section -->
<section id="services" class="services section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Services</h2>
    <p>I offer professional web development services focused on performance, functionality, and clean design. From backend logic to responsive front-end interfaces, I build complete digital solutions tailored to your needs.</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">

      <!-- Service 1 -->
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">
        <div class="icon flex-shrink-0"><i class="bi bi-code-slash"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Web Application Development</a></h4>
          <p class="description">Building secure, high-performance web applications using PHP, Laravel, MySQL, and JavaScript to meet business objectives efficiently.</p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 2 -->
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="200">
        <div class="icon flex-shrink-0"><i class="bi bi-layers"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Laravel API Integration</a></h4>
          <p class="description">Developing and integrating RESTful APIs for seamless data exchange between web, mobile, and external platforms.</p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 3 -->
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="300">
        <div class="icon flex-shrink-0"><i class="bi bi-braces"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Custom ERP & CMS Solutions</a></h4>
          <p class="description">Creating tailored ERP and CMS systems for educational institutions and businesses with modular, role-based access control.</p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 4 -->
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="400">
        <div class="icon flex-shrink-0"><i class="bi bi-display"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Responsive UI/UX Design</a></h4>
          <p class="description">Designing modern, mobile-friendly, and user-centric interfaces using HTML5, CSS3, Bootstrap, and JavaScript.</p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 5 -->
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="500">
        <div class="icon flex-shrink-0"><i class="bi bi-database"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Database Design & Optimization</a></h4>
          <p class="description">Structuring and optimizing MySQL databases for better scalability, faster performance, and secure data handling.</p>
        </div>
      </div><!-- End Service Item -->

      <!-- Service 6 -->
      <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="600">
        <div class="icon flex-shrink-0"><i class="bi bi-tools"></i></div>
        <div>
          <h4 class="title"><a href="#" class="stretched-link">Maintenance & Support</a></h4>
          <p class="description">Providing continuous website maintenance, updates, and technical support to ensure smooth and secure performance.</p>
        </div>
      </div><!-- End Service Item -->

    </div>
  </div>

</section><!-- /Services Section -->

   <!-- Testimonials Section -->
<section id="testimonials" class="testimonials section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Testimonials</h2>
    <p>Here’s what clients and collaborators say about my work — reflecting my commitment to quality, performance, and long-term partnerships.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": "auto",
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "breakpoints": {
            "320": {
              "slidesPerView": 1,
              "spaceBetween": 40
            },
            "1200": {
              "slidesPerView": 3,
              "spaceBetween": 1
            }
          }
        }
      </script>

      <div class="swiper-wrapper">

        <!-- Testimonial 1 -->
        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>Rahul did an excellent job on our ERP project. His understanding of Laravel and MySQL is impressive. The system runs smoothly and has helped us automate many manual tasks efficiently.</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-1.jpg" class="testimonial-img" alt="Ankit Sharma">
            <h3>Ankit Sharma</h3>
            <h4>Director, BVV College</h4>
          </div>
        </div><!-- End testimonial item -->

        <!-- Testimonial 2 -->
        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>Working with Rahul was a great experience. He developed our MLM platform with perfect functionality and attention to detail. The interface is user-friendly, and performance is top-notch.</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="Priya Verma">
            <h3>Priya Verma</h3>
            <h4>Project Manager, Marrs Infra Pvt. Ltd.</h4>
          </div>
        </div><!-- End testimonial item -->

        <!-- Testimonial 3 -->
        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>Rahul is a skilled and dedicated developer. He helped us build a reliable POS system that’s easy to use and well-structured. His responsiveness and professionalism are commendable.</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="Rajesh Patel">
            <h3>Rajesh Patel</h3>
            <h4>Owner, Siddhi Sunrise</h4>
          </div>
        </div><!-- End testimonial item -->

        <!-- Testimonial 4 -->
        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>I’ve collaborated with Rahul on multiple freelance projects. He writes clean code, understands client needs quickly, and delivers on time — a true professional in every sense.</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="Neha Singh">
            <h3>Neha Singh</h3>
            <h4>Freelance Designer</h4>
          </div>
        </div><!-- End testimonial item -->

        <!-- Testimonial 5 -->
        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>Rahul’s technical skills and problem-solving approach made our project a success. He has a great sense of UI/UX and ensures everything works perfectly across devices.</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="Amit Kumar">
            <h3>Amit Kumar</h3>
            <h4>Founder, TechBridge Solutions</h4>
          </div>
        </div><!-- End testimonial item -->

      </div>
      <div class="swiper-pagination"></div>
    </div>

  </div>

</section><!-- /Testimonials Section -->

 <!-- Contact Section -->
<section id="contact" class="contact section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Contact</h2>
    <p>Get in touch with me for project collaborations, freelance opportunities, or any web development-related queries. I’ll be glad to connect with you!</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <!-- Contact Info -->
      <div class="col-lg-5">
        <div class="info-wrap">

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
            <i class="bi bi-geo-alt flex-shrink-0"></i>
            <div>
              <h3>Address</h3>
              <p>Gopalganj, Bihar, India - 841428</p>
            </div>
          </div><!-- End Info Item -->

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
            <i class="bi bi-telephone flex-shrink-0"></i>
            <div>
              <h3>Call Me</h3>
              <p>+91 7070288366</p>
            </div>
          </div><!-- End Info Item -->

          <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
            <i class="bi bi-envelope flex-shrink-0"></i>
            <div>
              <h3>Email</h3>
              <p>rahul12.r20@gmail.com</p>
            </div>
          </div><!-- End Info Item -->

          <!-- Google Map -->
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14446.050486540623!2d84.4373535!3d26.4730703!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399308ba05ab1f11%3A0x7a27b73dd11bc8f9!2sGopalganj%2C%20Bihar%20841428!5e0!3m2!1sen!2sin!4v1730406660000!5m2!1sen!2sin" 
            frameborder="0" 
            style="border:0; width: 100%; height: 270px;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>

        </div>
      </div><!-- End Contact Info -->

      <!-- Contact Form -->
      <div class="col-lg-7">
        <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
          <div class="row gy-4">

            <div class="col-md-6">
              <label for="name-field" class="pb-2">Your Name</label>
              <input type="text" name="name" id="name-field" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="col-md-6">
              <label for="email-field" class="pb-2">Your Email</label>
              <input type="email" class="form-control" name="email" id="email-field" placeholder="Enter your email address" required>
            </div>

            <div class="col-md-12">
              <label for="subject-field" class="pb-2">Subject</label>
              <input type="text" class="form-control" name="subject" id="subject-field" placeholder="Subject of your message" required>
            </div>

            <div class="col-md-12">
              <label for="message-field" class="pb-2">Message</label>
              <textarea class="form-control" name="message" rows="10" id="message-field" placeholder="Type your message here..." required></textarea>
            </div>

            <div class="col-md-12 text-center">
              <div class="loading">Sending...</div>
              <div class="error-message"></div>
              <div class="sent-message">Your message has been sent successfully. Thank you!</div>

              <button type="submit">Send Message</button>
            </div>

          </div>
        </form>
      </div><!-- End Contact Form -->

    </div>

  </div>

</section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer position-relative light-background">

    <div class="container">
      <div class="copyright text-center ">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Rahul Kumar</strong> <span>All Rights Reserved</span></p>
      </div>
      <div class="credits">
     
        Designed by <a href="#">Rahul Kumar</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>
<script>
  const birthDate = new Date('2002-01-21'); // YYYY-MM-DD
  const today = new Date();
  let age = today.getFullYear() - birthDate.getFullYear();
  const monthDiff = today.getMonth() - birthDate.getMonth();
  if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
    age--;
  }
  document.getElementById('age').textContent = age + ' Years';
</script>
</body>

</html>