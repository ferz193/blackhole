<?php
// Устанавливаем правильный Content-Type для HTML
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BLACKHOLE PROJECT | Официальный сайт</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Rajdhani:wght@300;500;700&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #0a0a1a 0%, #1a1a2a 100%);
            color: #fff;
            font-family: 'Rajdhani', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            padding: 20px;
            position: relative;
        }
        
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }
        
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(30px);
        }
        
        .circle-1 {
            width: 300px;
            height: 300px;
            background: #ff00aa;
            top: 10%;
            left: 10%;
            animation: float 20s infinite ease-in-out;
        }
        
        .circle-2 {
            width: 400px;
            height: 400px;
            background: #00f3ff;
            bottom: 15%;
            right: 15%;
            animation: float 25s infinite ease-in-out reverse;
        }
        
        .circle-3 {
            width: 250px;
            height: 250px;
            background: #9900ff;
            top: 60%;
            left: 70%;
            animation: float 18s infinite ease-in-out;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            50% {
                transform: translate(20px, 30px) rotate(5deg);
            }
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        header {
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            padding: 20px;
        }
        
        .logo {
            font-family: 'Orbitron', sans-serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-transform: uppercase;
            background: linear-gradient(45deg, #ff00aa, #00f3ff, #9900ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 2px;
            text-shadow: 0 0 10px rgba(255, 0, 170, 0.3);
        }
        
        .subtitle {
            font-size: 1.4rem;
            margin-bottom: 30px;
            color: #a5a5c7;
        }
        
        .main-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        @media (max-width: 900px) {
            .main-content {
                grid-template-columns: 1fr;
            }
        }
        
        .resellers-section {
            background: rgba(15, 20, 40, 0.7);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid rgba(0, 243, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
            backdrop-filter: blur(10px);
            height: fit-content;
        }
        
        .resellers-section h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.8rem;
            background: linear-gradient(45deg, #00f3ff, #00a0ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .reseller-card {
            background: rgba(20, 25, 45, 0.8);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #ff00aa;
            transition: transform 0.3s ease;
        }
        
        .reseller-card:hover {
            transform: translateX(5px);
        }
        
        .reseller-card h3 {
            font-size: 1.3rem;
            margin-bottom: 10px;
            color: #00f3ff;
        }
        
        .reseller-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .reseller-link {
            display: flex;
            align-items: center;
            color: #a5a5c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .reseller-link:hover {
            color: #00f3ff;
        }
        
        .reseller-link i {
            margin-right: 10px;
            font-size: 1.2rem;
        }
        
        .download-section {
            background: rgba(15, 20, 40, 0.7);
            border-radius: 12px;
            padding: 25px;
            border: 1px solid rgba(0, 243, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.2);
            backdrop-filter: blur(10px);
            text-align: center;
        }
        
        .download-section h2 {
            margin-bottom: 25px;
            font-size: 1.8rem;
            background: linear-gradient(45deg, #ff00aa, #9900ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .download-btn {
            display: block;
            width: 100%;
            background: linear-gradient(45deg, #ff00aa, #9900ff);
            color: white;
            padding: 14px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            margin: 15px 0;
            transition: all 0.3s ease;
            text-align: center;
            border: none;
            cursor: pointer;
        }
        
        .download-btn:hover {
            box-shadow: 0 0 15px rgba(255, 0, 170, 0.5);
            transform: translateY(-2px);
        }
        
        .download-btn i {
            margin-right: 8px;
        }
        
        .telegram-section {
            text-align: center;
            margin: 40px 0;
            padding: 30px;
            background: rgba(15, 20, 40, 0.7);
            border-radius: 12px;
            border: 1px solid rgba(0, 168, 232, 0.3);
            box-shadow: 0 0 20px rgba(0, 168, 232, 0.2);
        }
        
        .telegram-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(45deg, #0088cc, #00a8e8);
            color: white;
            padding: 14px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        
        .telegram-btn:hover {
            box-shadow: 0 0 20px rgba(0, 168, 232, 0.5);
            transform: translateY(-2px);
        }
        
        .telegram-btn i {
            margin-right: 10px;
            font-size: 1.4rem;
        }
        
        footer {
            text-align: center;
            margin-top: 60px;
            padding: 20px;
            color: #a5a5c7;
            font-size: 0.9rem;
            border-top: 1px solid rgba(0, 243, 255, 0.2);
        }
        
        @media (max-width: 768px) {
            .logo {
                font-size: 2.5rem;
            }
            
            .subtitle {
                font-size: 1.2rem;
            }
            
            .main-content {
                gap: 20px;
            }
            
            .resellers-section, .download-section {
                padding: 20px;
            }
        }
        
        @media (max-width: 480px) {
            body {
                padding: 10px;
            }
            
            .logo {
                font-size: 2rem;
            }
            
            .container {
                padding: 10px;
            }
            
            .reseller-card {
                padding: 15px;
            }
            
            .download-btn {
                padding: 12px 15px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="bg-circle circle-1"></div>
        <div class="bg-circle circle-2"></div>
        <div class="bg-circle circle-3"></div>
    </div>
    
    <div class="container">
        <header>
            <h1 class="logo">BLACKHOLE</h1>
            <p class="subtitle">Официальный ресурс для загрузки и связи</p>
        </header>
        
        <div class="main-content">
            <div class="resellers-section">
                <h2>Официальные реселлеры</h2>
                
                <div class="reseller-card">
                    <h3>Thailand</h3>
                    <div class="reseller-info">
                        <a href="https://t.me/Aogames_com" class="reseller-link" target="_blank">
                            <i class="fab fa-telegram"></i> Канал: Aogames_com
                        </a>
                        <a href="https://t.me/KingXERX" class="reseller-link" target="_blank">
                            <i class="fas fa-user"></i> Профиль: @KingXERX
                        </a>
                        <p>Реселлер BlackHole</p>
                    </div>
                </div>
                
                <div class="reseller-card">
                    <h3>Основатель</h3>
                    <div class="reseller-info">
                        <a href="https://t.me/blackhole_project" class="reseller-link" target="_blank">
                            <i class="fab fa-telegram"></i> Канал: blackhole_project
                        </a>
                        <a href="https://t.me/uncle_tencent" class="reseller-link" target="_blank">
                            <i class="fas fa-user"></i> Профиль: @uncle_tencent
                        </a>
                        <p>Создатель проекта BlackHole</p>
                    </div>
                </div>
            </div>
            
            <div class="download-section">
                <h2>Загрузки</h2>
                <p>Выберите нужную версию для скачивания:</p>
                
                <a href="https://drive.google.com/uc?export=download&id=ВАШ_ID_ФАЙЛА_1" class="download-btn">
                    <i class="fas fa-download"></i> BLACKHOLE GLOBAL
                </a>
                
                <a href="https://drive.google.com/uc?export=download&id=ВАШ_ID_ФАЙЛА_2" class="download-btn">
                    <i class="fas fa-download"></i> BLACKHOLE KOREA
                </a>
                
                <a href="https://drive.google.com/uc?export=download&id=ВАШ_ID_ФАЙЛА_3" class="download-btn">
                    <i class="fas fa-download"></i> BLACKHOLE TAIWAN
                </a>
                
                <a href="https://drive.google.com/uc?export=download&id=ВАШ_ID_ФАЙЛА_4" class="download-btn">
                    <i class="fas fa-download"></i> BLACKHOLE VIETNAM
                </a>
            </div>
        </div>
        
        <div class="telegram-section">
            <h2>Присоединяйтесь к нашему сообществу</h2>
            <p>Подпишитесь на официальный Telegram-канал, чтобы быть в курсе всех обновлений</p>
            <a href="https://t.me/blackhole_project" class="telegram-btn" target="_blank">
                <i class="fab fa-telegram-plane"></i> Подписаться на канал
            </a>
        </div>
    </div>
    
    <footer>
        <p>BLACKHOLE PROJECT © 2023. Все права защищены.</p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.reseller-card, .download-btn');
            elements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });
        });
    </script>
</body>
</html>