<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Для тебя, любимая ❤️</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #ffe6e6, #ffb3c6);
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            position: relative;
        }

        .card {
            background: rgba(255, 255, 255, 0.85);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            backdrop-filter: blur(10px);
            z-index: 10;
            max-width: 90%;
            animation: fadeIn 2s ease-in-out;
        }

        h1 {
            color: #d90429;
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        p {
            color: #4a0404;
            font-size: 1.3rem;
            line-height: 1.6;
        }

        /* Аккуратная скрытая надпись в самом низу */
        .footer-note {
            position: absolute;
            bottom: 20px;
            color: rgba(74, 4, 4, 0.5); /* Полупрозрачный цвет, чтобы не выделялась */
            font-size: 0.9.rem;
            font-style: italic;
            letter-spacing: 1px;
            z-index: 10;
            animation: fadeIn 3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .heart {
            position: absolute;
            color: #ff4d6d;
            font-size: 20px;
            opacity: 0.7;
            animation: fly 6s linear infinite;
            bottom: -50px;
            z-index: 1;
        }

        @keyframes fly {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
                opacity: 0.7;
            }
            100% {
                transform: translateY(-105vh) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>Люблю тебя, моя кисонька! ❤️</h1>
        <p>Ты лучшее, что случалось со мной.</p>
    </div>

    <div class="footer-note">
        для любимой софочки
    </div>

    <!-- Генерация летающих сердечек на фоне через PHP -->
    <?php
    for ($i = 0; $i < 20; $i++) {
        $left = rand(0, 100);
        $delay = rand(0, 50) / 10;
        $size = rand(15, 35);
        echo "<div class='heart' style='left: {$left}%; animation-delay: {$delay}s; font-size: {$size}px;'>❤️</div>";
    }
    ?>

</body>
</html>
