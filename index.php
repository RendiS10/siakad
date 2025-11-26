<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/fontawesome/css/all.js">

    <title>Mahasiswa</title>
    
  </head>
  <body>
      <div class="wrapper">
      
  
         <?php
        include 'system/menu.php';
        if (isset($_GET['menu'])) {
            $menu = $_GET['menu'];
            if ($menu == 1) {
                include 'system/home.php';
            }elseif ($menu == 2) {
                include 'system/datamahasiswa/datamahasiswa.php';
            }elseif ($menu == 3) {
                include 'system/statusmahasiswa/cek_status_mahasiswa.php';
            }elseif ($menu == 4) {
                include 'system/statuspembayaran/cek_status_pembayaran.php';
            }elseif ($menu == 5) {
              include 'system/datamahasiswa/formtambah.php';
            }
        }else {
            include 'system/home.php';
        }
        ?>






      </div>

        </div>


    
    </div>

      </div>

      <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    -->
    <script src="assets/fontawesome/js/all.js"></script>
  </body>
</html>