<?php
session_start();
require_once 'includes/db.php';


// Hardcoded admin credentials
$admin_email = 'admin@gmail.com';
$admin_pass = 'admin123';


$error = '';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   $email = trim($_POST['email']);
   $password = trim($_POST['password']);


   // Check admin login
   if ($email === $admin_email && $password === $admin_pass) {
       $_SESSION['user_id'] = 0; // special ID for admin
       $_SESSION['user_name'] = 'Admin';
       $_SESSION['role'] = 'admin';
       header('Location: admin/dashboard.php');
       exit();
   }


   // Check user login from database
   $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
   $stmt->execute([$email]);
   $user = $stmt->fetch(PDO::FETCH_ASSOC);


   if ($user && password_verify($password, $user['password'])) {
       $_SESSION['user_id'] = $user['id'];
       $_SESSION['user_name'] = $user['name'];
       $_SESSION['role'] = 'user';
       header('Location: home.php');
       exit();
   } else {
       $error = "Invalid email or password";
   }
}
?>


<!DOCTYPE html>
<html>
<head>
   <meta charset="UTF-8">
   <title>Login - BookSaw</title>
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
           max-width: 400px;
           width: 90%;
           animation: float 6s ease-in-out infinite;
       }


       h1 { font-size: 3rem; margin-bottom: 10px; }
       h2 { font-size: 1.5rem; margin-bottom: 30px; font-weight: 400; }


       form input {
           width: 80%;
           padding: 12px 15px;
           margin: 10px 0;
           border: none;
           border-radius: 50px;
           font-size: 1rem;
       }


       form button {
           padding: 15px 30px;
           font-size: 1.2rem;
           border: none;
           border-radius: 50px;
           cursor: pointer;
           font-weight: bold;
           color: #000DFF;
           background: #fff;
           transition: 0.3s;
       }


       form button:hover {
           background: #000DFF;
           color: #fff;
           transform: translateY(-5px);
           box-shadow: 0 10px 20px rgba(0,0,0,0.4);
       }


       p { margin-top: 20px; }
       p a { color: #fff; text-decoration: underline; }
       .error { color: red; margin-top: 10px; }


       @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }


       .star {
           position: absolute;
           background: white;
           border-radius: 50%;
           opacity: 0.8;
           pointer-events: none;
           animation: twinkle 2s infinite;
       }


       @keyframes twinkle { 0%, 100% { opacity: 0.8; transform: scale(1); } 50% { opacity: 0.3; transform: scale(0.5); } }


       @media (max-width: 500px) {
           h1 { font-size: 2.2rem; }
           h2 { font-size: 1.2rem; }
           form input { width: 90%; }
           form button { font-size: 1rem; padding: 12px 25px; }
       }
   </style>
</head>
<body>
   <div class="container">
       <h1>BookSaw</h1>
       <h2>Login to your account</h2>
       <form method="POST">
           <input type="email" name="email" placeholder="Email" required><br>
           <input type="password" name="password" placeholder="Password" required><br><br>
           <button type="submit">Login</button>
       </form>
       <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>
       <p>Don't have an account? <a href="register.php">Register here</a></p>
   </div>


   <script>
       // Floating stars
       const numStars = 50;
       for (let i = 0; i < numStars; i++) {
           const star = document.createElement('div');
           star.classList.add('star');
           const size = Math.random() * 3 + 1;
           star.style.width = `${size}px`;
           star.style.height = `${size}px`;
           star.style.top = `${Math.random() * window.innerHeight}px`;
           star.style.left = `${Math.random() * window.innerWidth}px`;
           star.style.animationDuration = `${Math.random() * 3 + 2}s`;
           document.body.appendChild(star);
       }


       // Button click animation
       const buttons = document.querySelectorAll('form button');
       buttons.forEach(btn => {
           btn.addEventListener('click', () => {
               btn.style.transform = 'scale(0.95)';
               setTimeout(() => btn.style.transform = 'scale(1)', 150);
           });
       });
   </script>
</body>
</html>





