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
              <?php if(isset($_SESSION['suksess'])) { ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:30px;">
                <p><i class="fas fa-check-circle"></i><?= $_SESSION['suksess']; ?> </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php } ?>
              <?php if(isset($_SESSION['gagall'])) { ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:30px;">
                <p><i class="fas fa-check-circle"></i><?= $_SESSION['gagall']; ?> </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php } ?>
              <?php if(isset($_SESSION['suksesss'])) { ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:30px;">
                <p><i class="fas fa-check-circle"></i><?= $_SESSION['suksesss']; ?> </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php } ?>
              <?php if(isset($_SESSION['gagalll'])) { ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin-top:30px;">
                <p><i class="fas fa-check-circle"></i><?= $_SESSION['gagalll']; ?> </p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
              <?php } ?>
              
            <div class="card" style="margin-top:30px;">
                <div class="card-header d-flex justify-content-sm-between" >
                    <h4>Data mahasiswa</h4>
                    <a href="?menu=5" class="btn btn-primary btn-md float-end">Tambah Data</a>
                </div>
                <div class="card-body">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Nama </th>
                  <th scope="col">Gender</th>
                  <th scope="col">Prodi</th>
                  <th scope="col">Jurusan</th>
                  <th scope="col">Semester</th>
                  <th scope="col">Option</th>
                </tr>
              </thead>
              <?php 
              include 'config/koneksi.php';
              $sql = mysqli_query($conn, "SELECT * FROM mahasiswas  ");
              $i = 1;
                while ($data = mysqli_fetch_array($sql)) :
                ?>
              <tbody>
                <tr>
                  <th scope="row"><?= $i++?></th>
                  <td><?= $data['nama'] ?>
                <br><em><?= $data ['nim']?></em> 
              </td>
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
                  <td><?= $data['semester'] ?></td>
                  <td>
                      <a data-bs-toggle="modal" data-bs-target="#edit<?= $data['id']?>" class="btn btn-warning"><i class="fa fa-edit"></i></a>
                      <a href="system/datamahasiswa/delete.php?id=<?= $data['id']?>" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                  </td>   
                </tr>
              </tbody>
              <!-- Modal -->
            <div class="modal fade" id="edit<?= $data['id']?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog ">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                  <form action="system/datamahasiswa/update.php" method="POST">
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">ID</label>
                    <input type="text" class="form-control" name="id"  value="<?= $data['id']?>" readonly>
                  </div>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nama Mahasiswa</label>
                    <input type="text" class="form-control" name="nama"  value="<?= $data['nama']?>">
                  </div>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Nim</label>
                    <input type="number" class="form-control" name="nim" value="<?= $data['nim']?>">
                  </div>
                  <div class="mb-3">
                  <label for="exampleInputEmail1" class="form-label">Gender</label>
                  <select class="form-select" aria-label="Default select example" name="gender">
                    <option value="<?= $data['gender'] ?>"><?= $data['gender'] ?></option>
                    <option value="male">male</option>
                    <option value="female">female</option>
                  </select>
                </div>
                <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Prodi</label>
                  <select class="form-select" aria-label="Default select example" name="prodi">
                    <option value="<?= $data['prodi'] ?>"><?= $data['prodi'] ?></option>
                    <option value="IFSI">IFSI</option>
                    <option value="MI">MI</option>
                    <option value="RPL">RPL</option>
                  </select>
                </div>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Jurusan</label>
                    <input type="text" class="form-control" name="jurusan" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['jurusan'] ?>">
                  </div>
                  <div class="mb-3">
                    <label for="exampleInputEmail1" class="form-label">Semester</label>
                    <input type="number" class="form-control" name="semester" id="exampleInputEmail1" aria-describedby="emailHelp" value="<?= $data['semester'] ?>">
                  </div>  
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="btn btn-primary">Save</button>
                </div>
              </form>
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
<script>
        document.getElementById("menutup").style.display="block";
        setTimeout(function()
        {
            document.getElementById("menutup").style.display="none";
            <?php session_destroy(); ?>
        }, 5000);
    </script>
