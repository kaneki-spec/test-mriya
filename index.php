<html><head><base href="https://crmpmobile.com/">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRMP Mobile Server - Погрузись в мир мобильного ролевого экшена в России</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.css" />
<style>
  :root {
    --primary-color: #ff3c6f;
    --secondary-color: #00ffcc;
    --dark-color: #0a0a1a;
    --light-color: #f0f0f0;
    --accent-color: #ff9900;
  }
  
  body {
    font-family: 'Rajdhani', sans-serif;
    background: linear-gradient(135deg, var(--dark-color) 0%, #1a0f3c 100%);
    color: var(--light-color);
    overflow-x: hidden;
  }
  
  .navbar {
    background-color: rgba(10, 10, 26, 0.8);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
  }
  
  .navbar.scrolled {
    background-color: rgba(10, 10, 26, 0.95);
  }
  
  .navbar-brand {
    font-family: 'Orbitron', sans-serif;
    font-weight: 700;
    color: var(--secondary-color) !important;
  }
  
  .nav-link {
    color: var(--light-color) !important;
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
  }
  
  .nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: var(--secondary-color);
    transform: translateX(-100%);
    transition: transform 0.3s ease;
  }
  
  .nav-link:hover::after {
    transform: translateX(0);
  }
  
  .nav-link:hover {
    color: var(--secondary-color) !important;
    transform: translateY(-2px);
  }
  
  .hero {
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    background: url('https://example.com/russian-cityscape.jpg') no-repeat center center;
    background-size: cover;
    position: relative;
    overflow: hidden;
  }
  
  .hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
  }
  
  .hero-content {
    position: relative;
    z-index: 1;
  }
  
  .hero h1 {
    font-family: 'Orbitron', sans-serif;
    font-size: 4.5rem;
    font-weight: 700;
    text-shadow: 0 0 10px rgba(0, 255, 204, 0.5);
    margin-bottom: 1rem;
    letter-spacing: 2px;
  }
  
  .hero p {
    font-size: 1.8rem;
    margin-bottom: 2rem;
    text-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
  }
  
  .btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    padding: 0.75rem 2rem;
    font-weight: 600;
    text-transform: uppercase;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .btn-primary::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: all 0.5s;
  }
  
  .btn-primary:hover::before {
    left: 100%;
  }
  
  .btn-primary:hover {
    background-color: #ff1a4f;
    border-color: #ff1a4f;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(255, 60, 111, 0.4);
  }
  
  .features {
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 4rem;
    margin-top: 5rem;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
  }
  
  .features:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
  }
  
  .feature-icon {
    font-size: 4rem;
    color: var(--secondary-color);
    margin-bottom: 2rem;
    text-shadow: 0 0 10px rgba(0, 255, 204, 0.5);
    transition: all 0.3s ease;
  }
  
  .features:hover .feature-icon {
    transform: scale(1.1);
  }
  
  .section-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 3rem;
    position: relative;
    padding-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 3px;
  }
  
  .section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
  }
  
  .game-modes {
    background-color: var(--dark-color);
    padding: 7rem 0;
    position: relative;
    overflow: hidden;
  }
  
  .game-modes::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255, 60, 111, 0.1) 0%, transparent 70%);
    animation: pulse 15s infinite;
  }
  
  @keyframes pulse {
    0% {
      transform: scale(0.8);
    }
    50% {
      transform: scale(1.2);
    }
    100% {
      transform: scale(0.8);
    }
  }
  
  .mode-card {
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 3rem 2rem;
    text-align: center;
    transition: all 0.5s ease;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.1);
  }
  
  .mode-card:hover {
    transform: translateY(-15px) scale(1.05);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    border-color: var(--secondary-color);
  }
  
  .mode-icon {
    font-size: 5rem;
    color: var(--accent-color);
    margin-bottom: 2rem;
    transition: all 0.5s ease;
  }
  
  .mode-card:hover .mode-icon {
    transform: scale(1.2);
    color: var(--secondary-color);
  }
  
  .mode-card h3 {
    font-family: 'Orbitron', sans-serif;
    font-size: 1.8rem;
    margin-bottom: 1rem;
    color: var(--secondary-color);
  }
  
  .mode-card p {
    font-size: 1.1rem;
    color: var(--light-color);
    opacity: 0.8;
  }
  
  .screenshots {
    padding: 7rem 0;
    background: linear-gradient(135deg, #1c0d3c 0%, #0d0d2a 100%);
  }
  
  .swiper {
    width: 100%;
    padding-top: 50px;
    padding-bottom: 50px;
  }
  
  .swiper-slide {
    background-position: center;
    background-size: cover;
    width: 300px;
    height: 300px;
    border-radius: 15px;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
    transition: all 0.3s ease;
  }
  
  .swiper-slide:hover {
    transform: scale(1.05);
  }
  
  .swiper-slide img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 15px;
  }
  
  .download {
    background: linear-gradient(135deg, #2b064d 0%, #170b5a 100%);
    padding: 7rem 0;
    position: relative;
    overflow: hidden;
  }
  
  .download::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('https://example.com/russian-pattern.png') repeat;
    opacity: 0.1;
    pointer-events: none;
  }
  
  footer {
    background-color: #050510;
    padding: 3rem 0;
    position: relative;
    overflow: hidden;
  }
  
  .social-icons a {
    color: var(--light-color);
    font-size: 1.8rem;
    margin: 0 1rem;
    transition: all 0.3s ease;
  }
  
  .social-icons a:hover {
    color: var(--secondary-color);
    transform: translateY(-5px) scale(1.2);
  }
  
  @media (max-width: 768px) {
    .hero h1 {
      font-size: 3rem;
    }
    
    .hero p {
      font-size: 1.3rem;
    }
    
    .features {
      padding: 2rem;
    }
    
    .section-title {
      font-size: 2.5rem;
    }
  }
</style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <i class="fas fa-gamepad me-2"></i>CRMP Mobile
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#features">Особенности</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#game-modes">Режимы игры</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#screenshots">Скриншоты</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#download">Скачать</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://forum.crmpmobile.com" target="_blank">Форум</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://max-music.ru/crmpsite1/donate.php" target="_blank">Донат</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://max-music.ru/crmpsite1/online.php">Онлайн</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero">
    <div class="container hero-content">
      <h1 data-aos="zoom-in">CRMP Mobile</h1>
      <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">Погрузись в захватывающий мир криминала в России</p>
      <a href="#download" class="btn btn-primary btn-lg" data-aos="fade-up" data-aos-delay="400">
        <i class="fas fa-rocket me-2"></i>Начать приключение
      </a>
    </div>
  </section>

  <section id="features" class="py-5">
    <div class="container">
      <h2 class="text-center section-title" data-aos="fade-up">Уникальные возможности</h2>
      <div class="row features">
        <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="200">
          <i class="fas fa-users feature-icon"></i>
          <h3>Глобальное сообщество</h3>
          <p>Присоединяйтесь к миллионам игроков со всей России и создавайте легенды вместе</p>
        </div>
        <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="400">
          <i class="fas fa-vr-cardboard feature-icon"></i>
          <h3>Иммерсивный геймплей</h3>
          <p>Погрузитесь в захватывающие миссии, динамичные события и неповторимую атмосферу российских городов</p>
        </div>
        <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="600">
          <i class="fas fa-code-branch feature-icon"></i>
          <h3>Постоянная эволюция</h3>
          <p>Наслаждайтесь регулярными обновлениями, революционными функциями и расширением игровой вселенной</p>
        </div>
      </div>
    </div>
  </section>

  <section id="game-modes" class="game-modes">
    <div class="container">
      <h2 class="text-center section-title" data-aos="fade-up">Режимы игры</h2>
      <div class="row">
        <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="200">
          <div class="mode-card">
            <i class="fas fa-car-alt mode-icon"></i>
            <h3>Уличные гонки</h3>
            <p>Соревнуйтесь в захватывающих гонках по улицам российских городов</p>
          </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="400">
          <div class="mode-card">
            <i class="fas fa-user-secret mode-icon"></i>
            <h3>Криминальные разборки</h3>
            <p>Станьте частью криминального мира или борцом с преступностью в эпической битве за контроль над городом</p>
          </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="flip-left" data-aos-delay="600">
          <div class="mode-card">
            <i class="fas fa-network-wired mode-icon"></i>
            <h3>Бизнес-империя</h3>
            <p>Создайте свою бизнес-империю, где каждое решение может изменить судьбу многих</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="screenshots" class="screenshots">
    <div class="container">
      <h2 class="text-center section-title" data-aos="fade-up">Скриншоты из игры</h2>
      <div class="swiper mySwiper" data-aos="fade-up" data-aos-delay="200">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <img src="https://example.com/screenshot1.jpg" alt="Скриншот из игры: Городская улица ночью">
          </div>
          <div class="swiper-slide">
            <img src="https://example.com/screenshot2.jpg" alt="Скриншот из игры: Погоня на автомобилях">
          </div>
          <div class="swiper-slide">
            <img src="https://example.com/screenshot3.jpg" alt="Скриншот из игры: Перестрелка в заброшенном здании">
          </div>
          <div class="swiper-slide">
            <img src="https://example.com/screenshot4.jpg" alt="Скриншот из игры: Панорама города">
          </div>
          <div class="swiper-slide">
            <img src="https://example.com/screenshot5.jpg" alt="Скриншот из игры: Встреча криминальных боссов">
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <section id="download" class="download">
    <div class="container text-center">
      <h2 class="section-title" data-aos="fade-up">Загрузи приключение</h2>
      <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">Доступно для Android и iOS устройств</p>
      <div class="row justify-content-center">
        <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="400">
          <a href="https://play.google.com/store" class="btn btn-lg btn-outline-light w-100">
            <i class="fab fa-google-play me-2"></i>Google Play
          </a>
        </div>
        <div class="col-md-4 mb-3" data-aos="zoom-in" data-aos-delay="600">
          <a href="https://www.apple.com/app-store/" class="btn btn-lg btn-outline-light w-100">
            <i class="fab fa-app-store-ios me-2"></i>App Store
          </a>
        </div>
      </div>
    </div>
  </section>

  <footer class="text-center">
    <div class="container">
      <div class="social-icons mb-4">
        <a href="#" target="_blank"><i class="fab fa-vk"></i></a>
        <a href="#" target="_blank"><i class="fab fa-telegram"></i></a>
        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="#" target="_blank"><i class="fab fa-discord"></i></a>
      </div>
      <p>&copy; 2023 CRMP Mobile Server. Все права защищены.</p>
      <a href="mailto:contact@crmpmobile.com" class="btn btn-primary mt-3">
        <i class="fas fa-envelope me-2"></i>Связаться с нами
      </a>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/smooth-scroll/16.1.3/smooth-scroll.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      AOS.init({
        duration: 1000,
        once: true
      });

      var scroll = new SmoothScroll('a[href*="#"]', {
        speed: 800,
        speedAsDuration: true
      });

      const navbar = document.querySelector('.navbar');
      window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
          navbar.classList.add('scrolled');
        } else {
          navbar.classList.remove('scrolled');
        }
      });

      var swiper = new Swiper(".mySwiper", {
        effect: "coverflow",
        grabCursor: true,
        centeredSlides: true,
        slidesPerView: "auto",
        coverflowEffect: {
          rotate: 50,
          stretch: 0,
          depth: 100,
          modifier: 1,
          slideShadows: true,
        },
        pagination: {
          el: ".swiper-pagination",
        },
      });

      // Добавляем эффект наведения для кнопок и карточек
      const buttons = document.querySelectorAll('.btn');
      const cards = document.querySelectorAll('.mode-card');

      buttons.forEach(button => {
        button.addEventListener('mouseenter', () => {
          button.style.transform = 'translateY(-5px)';
          button.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.2)';
        });

        button.addEventListener('mouseleave', () => {
          button.style.transform = 'translateY(0)';
          button.style.boxShadow = 'none';
        });
      });

      cards.forEach(card => {
        card.addEventListener('mouseenter', () => {
          card.style.transform = 'translateY(-10px) scale(1.05)';
          card.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.3)';
        });

        card.addEventListener('mouseleave', () => {
          card.style.transform = 'translateY(0) scale(1)';
          card.style.boxShadow = 'none';
        });
      });
    });
  </script>
</body>
</html>