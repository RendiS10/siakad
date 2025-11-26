
<?php
session_start();
?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
       
            <div class="card" style="margin-top:30px;">
                <div class="card-header">
                    <h4>Form Tambah Data</h4>
                </div>
                <div class="card-body">
                <form action="system/datamahasiswa/create.php" method="POST">
                <div class="form-group">
              <label for="nama">Nama</label>
              <input type="text" name="nama" id="nama" class="form-control 
              <?php
                if(isset($_SESSION['fail']))
                echo "is-invalid";
              ?>
              " placeholder="masukan nama">
              <?php if(isset($_SESSION['fail'])) { ?>
                <div class="small text-danger"><?= $_SESSION['fail']; ?></div>
              <?php } ?>  
            </div>

            <div class="form-group">
              <label for="nim">NIM</label>
              <input type="number" name="nim" id="nim" class="form-control 
              <?php
                if(isset($_SESSION['fail']))
                echo "is-invalid";
              ?>
              " placeholder="masukan nim">
              <?php if(isset($_SESSION['fail'])) { ?>
                <div class="small text-danger"><?= $_SESSION['fail']; ?></div>
              <?php } ?>  
            </div>
                  <div class="mb-3">
                  <label for="exampleInputEmail1" class="form-label">Gender</label>
                  <select class="form-select" aria-label="Default select example" name="gender">
                    <option selected>Gender</option>
                    <option value="male">male</option>
                    <option value="female">female</option>
                  </select>
                </div>
                <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Prodi</label>
                  <select class="form-select" aria-label="Default select example" name="prodi">
                    <option selected>Prodi</option>
                    <option value="IFSI">IFSI</option>
                    <option value="MI">MI</option>
                    <option value="RPL">RPL</option>
                  </select>
                </div>
            <div class="form-group">
              <label for="semester">Jurusan</label>
              <input type="text" name="jurusan" id="jurusan" class="form-control 
                <?php
                  if(isset($_SESSION['fail']))
                  echo "is-invalid";
                ?>
                " placeholder="masukan jurusan">
                <?php if(isset($_SESSION['fail'])) { ?>
                  <div class="small text-danger"><?= $_SESSION['fail']; ?></div>
                <?php } ?>  
            </div>
            <div class="form-group">
              <label for="semester">Semester</label>
              <input type="number" name="semester" id="semester" class="form-control 
                <?php
                  if(isset($_SESSION['fail']))
                  echo "is-invalid";
                ?>
                " placeholder="masukan semester">
                <?php if(isset($_SESSION['fail'])) { ?>
                  <div class="small text-danger"><?= $_SESSION['fail']; ?></div>
                <?php } ?>  
            </div>
                  
            <div class="mb-3">
                  <label for="exampleInputEmail1" class="form-label">Status</label>
                  <select class="form-select" aria-label="Default select example" name="status">
                    <option selected>Status</option>
                    <option value="nonaktif">Nonaktif</option>
                  </select>
                </div>
            <div class="mb-3">
              <label for="total_pembayaran">Pembayaran</label>
              <input type="number" name="total_pembayaran" id="total_pembayaran" class="form-control 
              <?php
                if(isset($_SESSION['fail']))
                echo "is-invalid";
              ?>
              " placeholder="masukan pembayaran">
              <?php if(isset($_SESSION['fail'])) { ?>
                <div class="small text-danger"><?= $_SESSION['fail']; ?></div>
              <?php } ?>  
            </div>

                
                  <a href="?menu=2" class="btn btn-secondary">Back</a>
                  <button type="submit" class="btn btn-primary">Save</button>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
        document.getElementById("menutup").style.display="block";
        setTimeout(function()
        {
            document.getElementById("menutup").style.display="none";
            <?php session_destroy(); ?>
        }, 5000);
    </script>
