<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    /* Base Styles */
    * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #333;
            line-height: 1.6;
        }

        .hidden {
            display: none !important;
        }

        .page {
            padding: 20px;
            max-width: 500px;
            margin: 0 auto;
            min-height: 100vh;
        }

        /* Intro Animation with Background Image */
        #intro {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(rgba(182, 16, 166, 0.5), rgba(41, 27, 62, 0.7)), url('https://images.unsplash.com/photo-1506929562872-bb421503ef21?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80') no-repeat center center;
            background-size: cover;
            color: white;
            text-align: center;
        }

        .animated-title {
            font-size: 3rem;
            animation: fadeIn 2s ease-in-out;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .animated-subtitle {
            font-size: 1.5rem;
            animation: fadeIn 2.5s ease-in-out;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

</style>
<body>
    <!-- Animated Intro with Background Image -->
    <div id="intro">
        <h1 class="animated-title">SARAL YATRI</h1>
        <p class="animated-subtitle">JOURNEY & COMFORT</p>
        <a href="signup.php">lets gooooo click me!</a>
    </div>
</body>
</html>