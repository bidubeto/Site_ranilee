<?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dra. Rani Aniceto | Medicina Estética</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-6Z02DZ44ZN"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-6Z02DZ44ZN');
    </script>
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <a href="index.php">
                    <img src="assets/logorani.jpg" alt="Logo Dra. Rani Aniceto">
                </a>
            </div>
            
            <div class="mobile-menu-btn" onclick="toggleMenu()">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>

            <nav class="nav-menu">
                <ul id="nav-list">
                    <li><a href="index.php" class="<?php echo ($currentPage == 'index.php') ? 'active' : ''; ?>">Inicio</a></li>
                    <li><a href="contato.php" class="<?php echo ($currentPage == 'contato.php') ? 'active' : ''; ?>">Contacto</a></li>
                    <li><a href="clubbotox.php" class="<?php echo ($currentPage == 'clubbotox.php') ? 'active' : ''; ?>">Club del Botox</a></li>
                </ul>
            </nav>

            <div class="header-social">
                <a href="https://www.instagram.com/dra.ranileeaniceto/" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
            </div>
        </div>
    </header>

    <script>
    function toggleMenu() {
        const menu = document.getElementById('nav-list');
        const btn = document.querySelector('.mobile-menu-btn');
        menu.classList.toggle('show');
        btn.classList.toggle('active');
    }
    </script>