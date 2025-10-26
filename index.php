<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to BookSaw</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            background: linear-gradient(135deg, #6B73FF, #000DFF);
            color: #fff;
            position: relative;
        }

        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            max-width: 500px;
            width: 90%;
            animation: float 6s ease-in-out infinite;
        }

        h1 { font-size: 3rem; margin-bottom: 10px; }
        h2 { font-size: 1.5rem; margin-bottom: 40px; font-weight: 400; }

        .auth-buttons {
            display: flex;
            justify-content: center;
            gap: 30px;
        }

        .auth-buttons a button {
            padding: 15px 30px;
            font-size: 1.2rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: bold;
            color: #000DFF;
            background: #fff;
        }

        .auth-buttons a button:hover {
            background: #000DFF;
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.4);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Floating stars */
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            opacity: 0.8;
            pointer-events: none;
            animation: twinkle 2s infinite;
        }

        @keyframes twinkle {
            0%, 100% { opacity: 0.8; transform: scale(1); }
            50% { opacity: 0.3; transform: scale(0.5); }
        }

        @media (max-width: 500px) {
            h1 { font-size: 2.2rem; }
            h2 { font-size: 1.2rem; }
            .auth-buttons a button { font-size: 1rem; padding: 12px 25px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> BookSaw</h1>
        <h2>Your favorite online bookstore</h2>
        <div class="auth-buttons">
            <a href="login.php"><button>Login</button></a>
            <a href="register.php"><button>Register</button></a>
        </div>
    </div>

    <script>
        // Create floating stars in the background
        const numStars = 50;
        for (let i = 0; i < numStars; i++) {
            const star = document.createElement('div');
            star.classList.add('star');
            const size = Math.random() * 3 + 1; // 1px to 4px
            star.style.width = `${size}px`;
            star.style.height = `${size}px`;
            star.style.top = `${Math.random() * window.innerHeight}px`;
            star.style.left = `${Math.random() * window.innerWidth}px`;
            star.style.animationDuration = `${Math.random() * 3 + 2}s`;
            document.body.appendChild(star);
        }

        // Button click animation
        const buttons = document.querySelectorAll('.auth-buttons button');
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                btn.style.transform = 'scale(0.95)';
                setTimeout(() => btn.style.transform = 'scale(1)', 150);
            });
        });
    </script>
</body>
</html>
