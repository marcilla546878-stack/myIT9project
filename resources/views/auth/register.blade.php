<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://img.lovepik.com/bg/20240225/Immerse-in-Online-Shopping-Experience-Stylish-3D-Rendered-Boutique-Bags_3701511_wh1200.jpg');
            background-size: cover;      
            background-position: center; 
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .glass-container {
            position: relative;
            width: 380px;
            padding: 40px;
            border-radius: 20px;
            backdrop-filter: blur(15px);
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.4);
            z-index: 10;
            overflow: hidden;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 14px;
            margin-bottom: 5px;
            color: #555;
        }

        input {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        button {
            padding: 10px;
            font-size: 16px;
            color: white;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .form-toggle {
            text-align: center;
            margin-top: 10px;
        }

        .form-toggle a {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .form-toggle a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>


    <div class="container mt-5 bg-danger">

        <h2>Create Account</h2>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label>First Name:</label>
            <input type="text" name="first_name" required>

            <label>Middle Name:</label>
            <input type="text" name="middle_name" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Phone Number:</label>
            <input type="text" name="phone_number" required>

            <label>Gender:</label>
            <input type="text" name="gender" required>

            <label>Birth Date:</label>
            <input type="text" name="birthdate" required>


            <button type="submit">Register</button>
        </form>
        <div class="form-toggle">
            <p>Already have an account? <a href="{{ route('login') }}">Login here</a></p>
        </div>
    </div>
</body>

</html>
