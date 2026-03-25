<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Guard Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/icons/font/bootstrap-icons.css">

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-dark navbar-custom">
        <div class="container-fluid">

            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-shield-lock me-2"></i> Smart-Guard System
            </span>

            <ul class="navbar-nav flex-row">
                <li class="nav-item me-3">
                    <a class="nav-link text-white" href="#">Admin</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="#">Logout</a>
                </li>
            </ul>

        </div>
    </nav>


    <div class="container-fluid">

        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar">

                <h5 class="text-white px-3">Menu</h5>

                <a href="#">Dashboard</a>
                <a href="#">Register Rider</a>
                <a href="#">Rider List</a>
                <a href="#">RFID Logs</a>
                <a href="#">Alcohol Detection</a>
                <a href="#">Accident Alerts</a>
                <a href="#">GPS Location</a>

            </div>


            <!-- MAIN CONTENT -->
            <div class="col-md-10 content">

                <h1>Welcome to Smart-Guard</h1>

                <p>This is your system dashboard.</p>

                <button class="btn btn-primary">Test Button</button>

            </div>

        </div>

    </div>

</body>

</html>