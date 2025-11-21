<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Success</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #ff7e5f, #8e44ad);
            overflow: hidden;
            position: relative;
        }

        /* Abstract diagonal division */
        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            clip-path: polygon(0 40%, 100% 60%, 100% 100%, 0% 100%);
        }

        body::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.08);
            clip-path: polygon(0 20%, 100% 40%, 100% 100%, 0% 100%);
        }

        /* Glassmorphism card */
        .success-container {
            position: relative;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            z-index: 2;
        }

        .success-container h1 {
            font-size: 2.2rem;
            margin-bottom: 10px;
            color: #fff;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }

        .success-container p {
            font-size: 1.1rem;
            margin-bottom: 20px;
            color: #f3f3f3;
        }

        .success-container a {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(45deg, #ff9a44, #fc6076);
            color: white;
            font-size: 1rem;
            text-decoration: none;
            border-radius: 30px;
            transition: all 0.3s ease;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(255, 100, 100, 0.3);
        }

        .success-container a:hover {
            background: linear-gradient(45deg, #ff5722, #d4145a);
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 100, 100, 0.5);
        }

        @media (max-width: 500px) {
            .success-container {
                padding: 20px;
            }

            .success-container h1 {
                font-size: 1.8rem;
            }

            .success-container p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <div class="success-container">
        <h1>✅ Payment Successful!</h1>
        <p>Your payment has been successfully processed. Thank you for your order.</p>
        <a href="index.php">Go to Home</a>
    </div>

</body>
</html>
