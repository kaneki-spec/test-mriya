<html><head><base href="https://max-music.ru/crmpsite1/online.php">
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Онлайн счетчик игроков - CRMP Mobile Server</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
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
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  
  .navbar {
    background-color: rgba(10, 10, 26, 0.8);
    backdrop-filter: blur(10px);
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
  
  .online-counter {
    background-color: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 3rem;
    margin-top: 5rem;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .online-counter::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(from 0deg, transparent, var(--secondary-color), transparent 30%);
    animation: rotate 8s linear infinite;
  }
  
  .online-counter::after {
    content: '';
    position: absolute;
    inset: 3px;
    background: rgba(10, 10, 26, 0.9);
    border-radius: 16px;
    z-index: 1;
  }
  
  @keyframes rotate {
    100% {
      transform: rotate(360deg);
    }
  }
  
  .online-counter:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 50px rgba(0, 255, 204, 0.3);
  }
  
  .counter-content {
    position: relative;
    z-index: 2;
  }
  
  .counter-icon {
    font-size: 4rem;
    color: var(--secondary-color);
    margin-bottom: 2rem;
    text-shadow: 0 0 10px rgba(0, 255, 204, 0.5);
  }
  
  .counter-number {
    font-family: 'Orbitron', sans-serif;
    font-size: 5rem;
    font-weight: 700;
    background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    text-shadow: 0 0 20px rgba(255, 60, 111, 0.5);
    animation: glow 2s ease-in-out infinite alternate;
    display: inline-block;
  }
  
  @keyframes glow {
    0% {
      filter: drop-shadow(0 0 2px var(--secondary-color));
    }
    100% {
      filter: drop-shadow(0 0 10px var(--secondary-color));
    }
  }
  
  .counter-details {
    display: flex;
    justify-content: space-around;
    margin-top: 2rem;
  }
  
  .counter-detail {
    text-align: center;
  }
  
  .detail-number {
    font-family: 'Orbitron', sans-serif;
    font-size: 2rem;
    color: var(--accent-color);
  }
  
  .detail-label {
    font-size: 1rem;
    color: var(--light-color);
    opacity: 0.8;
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
    background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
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
  
  footer {
    background-color: #050510;
    padding: 2rem 0;
    margin-top: auto;
  }
  
  .social-icons a {
    color: var(--light-color);
    font-size: 1.5rem;
    margin: 0 0.5rem;
    transition: all 0.3s ease;
  }
  
  .social-icons a:hover {
    color: var(--secondary-color);
    transform: translateY(-3px);
  }
  
  .server-logo {
    width: 80px;
    height: 80px;
    margin-bottom: 1rem;
  }
  
  .server-name {
    font-family: 'Orbitron', sans-serif;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 1rem;
    background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  
  @media (max-width: 768px) {
    .section-title {
      font-size: 2.5rem;
    }
    
    .counter-number {
      font-size: 4rem;
    }
    
    .counter-details {
      flex-direction: column;
    }
    
    .counter-detail {
      margin-bottom: 1rem;
    }
    
    .server-logo {
      width: 60px;
      height: 60px;
    }
    
    .server-name {
      font-size: 1.5rem;
    }
  }
</style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="/">
        <i class="fas fa-gamepad me-2"></i>CRMP Mobile
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="https://max-music.ru/crmpsite1/index.php">Главная</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://forum.crmpmobile.com" target="_blank">Форум</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://max-music.ru/crmpsite1/donate.php" target="_blank">Донат</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="/online-count">Онлайн</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

    <main class="flex-grow-1">
        <div class="container">
            <h1 class="text-center section-title mt-5">Онлайн счетчик игроков</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="online-counter text-center">
                        <div class="counter-content">
                            <img src="https://via.placeholder.com/80x80" alt="Логотип сервера" class="server-logo">
                            <h2 class="server-name">CRMP Mobile Server</h2>
                            <i class="fas fa-users counter-icon"></i>
                            <h2 class="mb-4">Сейчас играют:</h2>
                            <div class="counter-number" id="playerCount">
                                <?php
                                require_once 'SampQueryAPI.php';
                                
                                $ip = '62.122.214.9';
                                $port = 7777;
                                
                                $query = new SampQueryAPI($ip, $port);
                                
                                if ($query->isOnline()) {
                                    $serverInfo = $query->getInfo();
                                    if (isset($serverInfo['players'])) {
                                        echo $serverInfo['players'];
                                    } else {
                                        echo 'Н/Д';
                                    }
                                } else {
                                    echo 'Оффлайн';
                                }
                                ?>
                            </div>
                            <p class="mt-4">Присоединяйтесь к тысячам игроков в мире CRMP Mobile!</p>
              <div class="counter-details">
                <div class="counter-detail">
                  <div class="detail-number">24/7</div>
                  <div class="detail-label">Доступность</div>
                </div>
                <div class="counter-detail">
                  <div class="detail-number">100+</div>
                  <div class="detail-label">Уникальных квестов</div>
                </div>
                <div class="counter-detail">
                  <div class="detail-number">50+</div>
                  <div class="detail-label">Транспортных средств</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <footer class="text-center">
    <div class="container">
      <div class="social-icons mb-3">
        <a href="#" target="_blank"><i class="fab fa-vk"></i></a>
        <a href="#" target="_blank"><i class="fab fa-telegram"></i></a>
        <a href="#" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="#" target="_blank"><i class="fab fa-discord"></i></a>
      </div>
      <p>&copy; 2023 CRMP Mobile Server. Все права защищены.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script>
        const playerCount = parseInt(document.getElementById('playerCount').textContent) || 0;
        
        anime({
            targets: '#playerCount',
            innerHTML: [0, playerCount],
            easing: 'easeInOutExpo',
            round: 1,
            duration: 3000
        });

    // Анимация появления деталей
    anime({
      targets: '.counter-detail',
      opacity: [0, 1],
      translateY: [20, 0],
      delay: anime.stagger(200, {start: duration}),
      easing: 'easeOutQuad',
      duration: 1000
    });

    // Анимация свечения
    anime({
      targets: '.online-counter',
      boxShadow: [
        { value: '0 0 10px rgba(0, 255, 204, 0.2)' },
        { value: '0 0 30px rgba(0, 255, 204, 0.5)' },
        { value: '0 0 10px rgba(0, 255, 204, 0.2)' }
      ],
      duration: 4000,
      easing: 'easeInOutSine',
      direction: 'alternate',
      loop: true
    });

    // Анимация логотипа сервера
    anime({
      targets: '.server-logo',
      rotate: '1turn',
      duration: 2000,
      easing: 'easeInOutQuad'
    });

    // Анимация названия сервера
    anime({
      targets: '.server-name',
      scale: [0.9, 1],
      opacity: [0, 1],
      duration: 1500,
      easing: 'easeOutElastic(1, .8)'
    });
  </script>
</body>
</html>