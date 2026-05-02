<?php
require 'function.php';
require 'cek.php';

//Dapetin ID Barang yang dipassing di halaman sebelumnya
$idbarang = $_GET['id']; //get id barang
//get informasi barang
$get = mysqli_query($koneksi, "SELECT * FROM stock WHERE idbarang='$idbarang'");
$fetch = mysqli_fetch_assoc($get);
// set variable
$namabarang = $fetch['namabarang'];
$kodebarang = $fetch['kodebarang'];
$deskripsi = $fetch['deskripsi'];
$stock = $fetch['stock'];
$thbeli = $fetch['thbeli'];
$ket = $fetch['ket'];


//cek ada gambar atau tidak
$gambar = $fetch['image']; //ambil gambar
if ($gambar == null) {
    //jika tidak ada gmabar
    $img = 'No Photo';
} else {
    //jika ada gambar
    $img = '<img src="images/' . $gambar . '" class="zoomable">';
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Warehouse - Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        .zoomable {
            width: 200px;
            height: 200px;

        }

        .zoomable:hover {
            transform: scale(1.5);
            transition: 0.3s ease;
        }
    </style>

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
                            Inventory Studio
                        </a>

                        <a class="nav-link" href="peminjaman.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Peminjaman Barang
                        </a>
                        <!-- <a class="nav-link" href="masuk.php">
                             <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Barang Masuk
                        </a> 
                            <a class="nav-link" href="keluar.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div> 
                                Barang keluar -->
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
                    <h1 class="mt-4">Detail Barang Studio</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Warehouse Studio Tribun Timur</li>
                    </ol>
                    <br>


                    <div class="card mb-2">
                        <div class="card-header">
                            <?= $img; ?>
                            <?= $namabarang; ?>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-3">Deskripsi</div>
                        <div class="col-md-9">: <?= $deskripsi; ?></div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-3">Stock</div>
                        <div class="col-md-9">: <?= $stock; ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">Keterangan</div>
                        <div class="col-md-9">: <?= $ket; ?></div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">Tahun Pembelian</div>
                        <div class="col-md-9">: <?= $thbeli; ?></div>


                    </div>
                    <tbody>




                    </tbody>



                    </table>
                </div>
        </div>
    </div>
    </main>
    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-cF justify-content-between small">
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
                <h4 class="modal-title">Tambah Barang</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal">&times;</button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <form action="./function.php" method="post" enctype="multipart/form-data">
                    <input type="text" name="namabarang" placeholder="Nama Barang" class="form-control">
                    <br>
                    <input type="deskripsi" name="deskripsi" placeholder="Deskripsi Barang" class="form-control">
                    <br>
                    <input type="number" name="stock" class="form-control" placeholder="Stock">
                    <br>
                    <input type="number" name="kodebarang" class="form-control" placeholder="Kode Barang">
                    <br>
                    <input type="file" name="file" class="form-control">
                    <br>
                    <button type="sumbit" class="btn btn-primary" name="addnewbarang">Submit</button>
            </div>
            </form>

            <!-- Modal footer -->
            <div class="modal-footer">

            </div>

        </div>
    </div>
</div>


</body>

</html>