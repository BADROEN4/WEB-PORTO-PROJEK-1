<?php
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Personal Profile Afrida Isya</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free Website Template" name="keywords">
    <meta content="Free Website Template" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="wrapper">
        <div class="sidebar">
            <div class="sidebar-text d-flex flex-column h-100 justify-content-center text-center mt-5">
                <img class="mx-auto d-block w-75 bg-primary img-fluid rounded-circle mb-4 p-3" src="img/kembar3.jpg"
                    alt="Image">
                <h1 class="font-weight-bold">Afrida Isya</h1>
                <p class="mb-4">
                    I am Afrida Isha Raddiya, born in Grobogan on April 21 2003. I am a person who
                    competitive, so I participated in many championships up to the national level. Is at
                    In a family environment that tends to be active in politics, it makes me interested in
                    interact with many people through the organization
                </p>
                <div class="d-flex justify-content-center mb-5">
                    <a class="btn btn-outline-primary mr-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-primary mr-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-primary mr-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-primary mr-2" href="#"><i class="fab fa-instagram"></i></a>
                </div>
                <a href="" class="btn btn-lg btn-block btn-primary mt-auto">Hire Me</a>
            </div>
            <div class="sidebar-icon d-flex flex-column h-100 justify-content-center text-right">
                <i class="fas fa-2x fa-angle-double-right text-primary"></i>
            </div>
        </div>
        <div class="content">
            <!-- Navbar Start -->
            <div class="container p-0">
                <nav class="navbar navbar-expand-lg bg-secondary navbar-dark">
                    <a href="" class="navbar-brand d-block d-lg-none">Navigation</a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav m-auto">
                            <a href="index.html" class="nav-item nav-link active">Home</a>
                            <a href="about.html" class="nav-item nav-link">About</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu">
                                    <a href="blog.html" class="dropdown-item">Galeri</a>
                                    <a href="single.html" class="dropdown-item">Detail Galeri</a>
                                    <a href="kunjungan1.php" class="dropdown-item">Data Kunjungan</a>
                                </div>
                            </div>
                            <a href="contact.html" class="nav-item nav-link">Contact</a>
                        </div>
                    </div>
                </nav>
            </div>
            <!-- Navbar End -->

            <!-- Page Header Start -->
            <div class="container py-5 px-2 bg-primary">
                <div class="row py-5 px-4">
                    <div class="col-sm-6 text-center text-md-left">
                        <h1 class="mb-3 mb-md-0 text-white text-uppercase font-weight-bold">Pengunjung</h1>
                    </div>
                    <div class="col-sm-6 text-center text-md-right">
                        <div class="d-inline-flex pt-2">
                            <h4 class="m-0 text-white"><a class="text-white" href="index.html">Home</a></h4>
                            <h4 class="m-0 text-white px-2">/</h4>
                            <h4 class="m-0 text-white">Data Pengunjung</h4>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Page Header End -->

            <!-- Blog Detail Start -->
            <div class="container py-5 px-2 bg-white">
                <div class="row px-4">
                    <div class="col-12">
                        <h1 class="p-4 text-center">DAFTAR PENGUNJUNG</h1>
                        <div class="container">
                            <a href="tambah.php" class="btn btn-primary btn-md">Tambah Pengunjung</a>
                            <table class="table table-striped table-hover mt-3">
                                <thead class="table-primary">
                                    <th>Nama</th>
                                    <th>Nomor</th>
                                    <th>setatus</th>
                                    <th>Aksi</th>
                                </thead>
                                
                                <?php
                                $sqlGet = "SELECT * FROM tamu";
                                $query = mysqli_query($conn, $sqlGet);

                                while($data = mysqli_fetch_array($query)) {
                                    echo "
                                    <tbody>
                                    <tr>
                                        <td>$data[nama]</td>
                                        <td>$data[nomor]</td>
                                        <td>$data[setatus]</td>
                                        <td>
                                            <div class='row'>
                                                <div class='col d-flex justify-content-center'>
                                                <a href='update.php?nim=$data[nama]' class='btn btn-sm btn-warning'>Update</a>
                                                </div>
                                                <div class='col  d-flex justify-content-center'>
                                                <a href='hapus.php?nama=$data[nama]' class='btn btn-sm btn-danger'>Delete</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                                    ";
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Blog Detail End -->

                <!-- Footer Start -->
                <div class="container py-4 bg-secondary text-center mt-5">
                    <p class="m-0 text-white">
                        &copy; <a class="text-white font-weight-bold" href="#">Afrida Isya</a>. All Rights Reserved.
                        Designed by <a class="text-white font-weight-bold"
                            href="https://github.com/EXPLOITECO">GITHUB</a>
                    </p>
                </div>
                <!-- Footer End -->
            </div>
        </div>

        <!-- Back to Top -->
        <a href="#" class="back-to-top"><i class="fa fa-angle-double-up"></i></a>

        <!-- JavaScript Libraries -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/waypoints/waypoints.min.js"></script>

        <!-- Contact Javascript File -->
        <script src="mail/jqBootstrapValidation.min.js"></script>
        <script src="mail/contact.js"></script>

        <!-- Template Javascript -->
        <script src="js/main.js"></script>
</body>

</html>