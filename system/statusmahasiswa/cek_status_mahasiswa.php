<?php session_start(); ?>
<div class="container">
    <div class="row justify-content-center">
        <!-- Custom tabs (Charts with tabs)-->
        <div class="col-8">
         <?php if(isset($_SESSION['sukses'])) { ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:30px;">
                <p><i class="fas fa-check-circle"></i><?= $_SESSION['sukses']; ?> </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php } ?>
              <?php if(isset($_SESSION['gagal'])) { ?>
              <div class="alert alert-danger alert-dismissible fade show" role="alert" style="margin-top:30px;">
                <p><i class="fas fa-exclamation-triangle"></i><?= $_SESSION['gagal']; ?> </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php } ?>
            <div class="card" style="margin-top:20px;">
                <div class="card-header">
                <h5> <b> Status Mahasiswa </b> </h5>
                </div>
                <div class="card-body">
                <p> Halaman ini berisi Data Mahasiswa yang statusnya <i> <b> Nonaktif </i> </p>
                    <div class="table">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                            <th scope="col">NO</th>
                            <th scope="col">Nama</th>
                            <th scope="col">NIM</th>
                            <th scope="col">Gender</th>
                            <th scope="col">Prodi</th>
                            <th scope="col">Jurusan</th>
                            <th scope="col">Options</th>
                            </tr>
                        </thead>
                        <?php 
              include 'config/koneksi.php';
              $sql = mysqli_query($conn, "SELECT * FROM mahasiswas where status= 'nonaktif' ORDER BY id DESC");
              $i = 1;
                while ($data = mysqli_fetch_array($sql)) :
                ?>
                        <tbody>
                            <tr>
                            <th scope="row"><?= $i++?></th>
                  <td><?= $data['nama'] ?></td>
                <td><?= $data ['nim']?></td> 
              
                <td><?php
                  if ($data['gender'] == "male") {
                    ?><a href="" style="color : blue; text-decoration: none ;" ><i class="fas fa-male"></i><?=$data['gender']?></a>
                <?php  
                }else {
                    ?><a href="" style="color : red; text-decoration: none ;"><i class="fas fa-female"></i><?=$data['gender']?></a>
                <?php  
                }
                  
                  $data['gender'] ?></td>
                  <td><?= $data['prodi'] ?></td>
                  <td><?= $data['jurusan'] ?></td>
                            <td>
                            <a href="system/statusmahasiswa/update.php?id=<?= $data['id']?>" class="btn btn-outline-warning">Aktivasi</a>
                            </td>
                            </tr>
                        </tbody>                        

                            </div>
                          </div>
                        </div>
                        <?php
                endwhile
              ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php session_unset(); ?>

