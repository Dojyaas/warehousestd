<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Peminjaman Barang - Warehouse Studio Tribun Timur</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <!-- Navbar Brand-->
        <a class="navbar-brand ps-3" href="index.php">Warehouse Studio</a>
        <!-- Sidebar Toggle-->
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>

    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link" href="peminjaman.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Peminjaman Barang
                        </a>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <br>
                        <!-- <a class="nav-link" href="masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Barang Masuk
                        </a>
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Barang keluar -->
                        </a>
                        <a class="nav-link" href="logout.php">
                            Logout
                        </a>
                    </div>
                </div>

            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Peminjaman Barang</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Warehouse Studio Tribun Timur</li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                Pinjam Barang
                            </button>
                            <a href="export peminjaman.php" class="btn btn-info"> Export Data </a>
                            <br>
                            <div class="row mt-4">
                                <div class="col-2"> <input type="date" name="tgl_mulai" class="form-control"> </div>
                                <div class="col-2">
                                    <form method="post" class="form-inline">

                                        <input type="date" name="tgl_selesai" class="form-control ml-3">
                                        <br>

                                    </form>
                                </div>
                                <div class="col-2"><button type="submit" name="filter_tgl" class="btn btn-info ml-3"> Filter </button></div>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Jumlah</th>
                                            <th>PIC</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php

                                        if (isset($_POST['filter_tgl'])) {
                                            $mulai = $_POST['tgl_mulai'];
                                            $selesai = $_POST['tgl_selesai'];

                                            if ($mulai != null || $selesai != null) {
                                                $ambilsemuadatastock = mysqli_query($koneksi, "select * from peminjamana p, stock s where s.idbarang =p.idbarang and tanggal BETWEEN '$mulai' and DATE_ADD('$selesai', INTERVAL 1 DAY) order by namabarang");
                                            } else {
                                                $ambilsemuadatastock = mysqli_query($koneksi, "select * from keluar k, stock s where s.idbarang =p.idbarang");
                                            }
                                        } else {
                                            $ambilsemuadatastock = mysqli_query($koneksi, "select * from peminjamana p, stock s where s.idbarang =p.idbarang");
                                        }
                                        $ambilsemuadatastock = mysqli_query($koneksi, "select * from peminjamana p, stock s where s.idbarang = p.idbarang order by namabarang");
                                        while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                                            $idk = $data['idpeminjaman'];
                                            $idb = $data['idbarang'];
                                            $kdb = $data['kodebarang'];
                                            $tanggal = $data['tanggalpinjam'];
                                            $namabarang = $data['namabarang'];
                                            $qty = $data['qty'];
                                            $penerima = $data['peminjam'];
                                            $status = $data['status'];


                                        ?>

                                            <tr>
                                                <td><?= $tanggal; ?></td>
                                                <td><?= $kdb; ?></td>
                                                <td><?= $namabarang; ?></td>
                                                <td><?= $qty; ?></td>
                                                <td><?= $penerima; ?></td>
                                                <td><?= $status; ?></td>
                                                <td>

                                                    <?php
                                                    //cek status
                                                    if ($status == 'Dipinjam') {  ?>
                                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#edit<?= $idk; ?>">
                                                            Selesai
                                                        </button>
                                                    <?php  } else { ?>
                                                        </ button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete<?= $idb; ?>">
                                                        Selesai
                                                        </>

                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer">

                            </div>









                        <?php     }

                        ?>

                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="edit<?= $idk; ?>">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <!-- Modal Header -->
                                    <div class="modal-header">
                                        <h4 class="modal-title">Selesaikan</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
                                    </div>

                                    <!-- Modal body -->
                                    <form method="post">
                                        <div class="modal-body">
                                            Apakah barang ini sudah selesai dipinjam ?
                                            <br>
                                            <input type="hidden" name="idpinjam" value="<?= $idk; ?>">
                                            <input type="hidden" name="idbarang" value="<?= $idb; ?>">
                                            <br>
                                            <button type="submit" class="btn btn-primary" name="barangkembali">Iya</button>
                                            <br>

                                            <!-- Delete Modal -->
                                            <div id="modal" class="modal fade" id="delete<?= $idb; ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">

                                                        <!-- Modal Header -->
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Hapus Barang</h4>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>

                                                        <!-- Modal body -->
                                                        <form method="post">
                                                            <div class="modal-body">
                                                                Apakah kanda yakin ingin menghapus <?= $namabarang; ?>" ?
                                                                <input type="hidden" name="idb" value="<?= $idb; ?>">
                                                                <br>
                                                                <br>
                                                                <button type="submit" class="btn btn-danger" name="hapusbarang">Hapus</button>
                                                            </div>

                                                            <!-- Modal footer -->
                                                            <div class="modal-footer">



                                                            </div>

                                                    </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                        </div>
                        </form>
                    </div>
                </div>
        </div>




    <?php } ?>
    </tbody>
    </table>
    </div>
    </div>
    </div>
    </main>
    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; Warehouse Studio 2024</div>
                <div>
                    <a href="#">Privacy Policy</a>
                    &middot;
                    <a href="#">Terms &amp; Conditions</a>
                </div>
            </div>
        </div>
    </footer>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>

<!-- The Modal -->
<div class="modal fade" id="myModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Tambah Data Peminjaman</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <form method="post">
                <div class="modal-body">



                    </select>
                    <br>

                    <select name="barangnya" class="form-control">
                        <?php
                        $ambilsemuadatanya = mysqli_query($koneksi, "select * from stock order by namabarang");
                        while ($fetcharray = mysqli_fetch_array($ambilsemuadatanya)) {
                            $namabarangnya = $fetcharray['namabarang'];
                            $idbarangnya = $fetcharray['idbarang'];

                        ?>

                            <option value="<?= $idbarangnya; ?>"><?= $namabarangnya; ?></option>

                        <?php

                        }
                        ?>


                    </select>
                    <br>
                    <input type="number" name="qty" class="form-control" placeholder="Quantity" required>
                    <br>

                    <input type="text" name="penerima" placeholder="PIC" class="form-control" required>
                    <br>
                    <button type="submit" class="btn btn-primary" name="pinjam">Submit</button>
                    <br>

                </div>
            </form>

</html>