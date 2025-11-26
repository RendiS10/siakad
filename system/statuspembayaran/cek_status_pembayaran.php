<?php session_start(); ?>
<div class="container">
    <div class="row justify-content-center">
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
                <h5> <b> Status Pembayaran </b> </h5>
                </div> 
                <div class="card-body">
                <p> Halaman ini Berisi Daftar Mahasiswa yang belum menyelesaikan administrasi Pembayaran Senilai Rp. 5.000.000 </p>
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
                            <th scope="col">Jumlah Tunggakan</th>
                            <th scope="col">Options</th>
                            </tr>
                        </thead>
                        <?php 
              include 'config/koneksi.php';
              $sql = mysqli_query($conn, 'SELECT * FROM mahasiswas where total_pembayaran < 5000000');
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
                  <td>Rp. <?= 5000000 - $data['total_pembayaran']?></td>
                
                            <td>
                            <a align="center"data-bs-toggle="modal" data-bs-target="#editbayar<?= $data['id']?>" class="btn btn-outline-warning">Bayar</a>
                            </td>
                            </tr>
                        </tbody>
                        <!-- Modal -->
                            <div class="modal fade" id="editbayar<?= $data['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Pembayaran</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">
                                    <form action="system/statuspembayaran/bayar.php" method="POST">
                                    <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">ID</label>
                                    <input type="text" class="form-control" name="id"  value="<?= $data['id']?>" readonly>
                                  </div>
                                  <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Nama Mahasiswa</label>
                                    <input type="text" class="form-control" name="nama"  value="<?= $data['nama']?>" readonly>
                                  </div>
                                  <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Nim</label>
                                    <input type="number" class="form-control" name="nim" value="<?= $data['nim']?>" readonly>

                                  </div>
                                  <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Sisa Bayar</label>
                                    <input type="text" class="form-control" name="sisabayar" value="<?= 5000000 - $data['total_pembayaran']?> " readonly>

                                  </div>
                                  <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label">Bayar</label>
                                    <input type="text" class="form-control" name="bayar" >

                                  </div>
                                    
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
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
</div>
<?php session_unset();?>