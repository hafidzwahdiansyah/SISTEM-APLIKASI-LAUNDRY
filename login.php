<?php
session_start();
include 'koneksi.php';

if (isset($_POST['username'])) {

  $username = $_POST['username'];
  $password = md5($_POST['password']);

  $cek_petugas = mysqli_query($koneksi, "SELECT*FROM petugas WHERE username='$username' AND password='$password'");

  if (mysqli_num_rows($cek_petugas) > 0) {
    
    $_SESSION['user'] = mysqli_fetch_array($cek_petugas);
    echo '<script>alert("Selamat, anda berhasil login");location.href="index.php";</script>';
  }else{
    $cek_pelanggan = mysqli_query($koneksi, "SELECT*FROM pelanggan WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($cek_pelanggan) > 0) {
    
        
    $_SESSION['user'] = mysqli_fetch_array($cek_pelanggan);
        echo '<script>alert("Selamat, anda berhasil login");location.href="index.php";</script>';

    }else{
      echo '<script>alert("Username/password salah");</script>';
    }

  }
}

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aplikasi Pembayaran Laundry</title>
  <link rel="stylesheet" href="assets2/css/styles.css" type="text/css">
  <link rel="stylesheet" href="">
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img style="height: 70px;" src="newlogo.png" width="400" alt="">
                </a>
                <p class="text-center" style="font-weight: bold; font-size: 17px;">Aplikasi Pembayaran Laundry</p>
                <p class="text-center" style="font-size: 13px;">Sign in to your account to continue</p> <br>
                <form method="post">
                <!-- <div class="mb-3 bg-success p-3">
                    Login berhasil
                  </div> -->
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Username :</label>
                    <input type="text" class="form-control" name="username" placeholder="Enter Username">
                  </div>
                  <div class="mb-4">
                    <label for="exampleInputPassword1" class="form-label">Password :</label>
                    <input type="password" class="form-control" id="exampleInputPassword1" name="password" placeholder="Enter Password">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox"  onclick="myFunction()">
                      <label class="form-check-label text-dark" >
                        Tampilkan Password
                      </label>
                    </div>
                  </div>
                  <button class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2" style="background-color: 009cff;">Login</button>
                  <div class="d-flex align-items-center justify-content-center">
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
        function myFunction() {
            var x = document.getElementById("exampleInputPassword1");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>