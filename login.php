<!DOCTYPE html>
<html>
<head>
    <title>Login - Barangay ProfilePlus</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div id="home" class="banner">
        <div class="navbar">
            <img src="logo.png" class="logo">
            <h1 class="title">Barangay ProfilePlus</h1>
            <ul>
                <li><a href="index.php#home">Home</a></li>
                <li><a href="index.php#about">About</a></li>
                <li><a href="index.php#contact">Contact</a></li>
                <li><a href="index.php#map">Map</a></li>
            </ul>
        </div>
        <div class="content">
            <h1>LOGIN</h1>
            <p>Select your login type below to proceed:</p>
            <div class="login-box">
                <button type="button" onclick="window.location.href='admin_login.php'"><span></span>Administrator</button>
                <button type="button" onclick="window.location.href='resident_login.php'"><span></span>Resident</button>
            </div>
        </div>
    </div>
</body>
</html>
