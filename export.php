<?php
require 'function.php';
require 'cek.php';
?>
<html>

<head>
    <title>Stock Barang - Studio Tribun Timur</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.19/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.js"></script>

    <style>
        .zoomable {
            width: 100px;
        }

        .zoomable:hover {
            transform: scale(2.5);
            transition: 0.3s ease;
        }

        a {
            text-decoration: none;
            color: black;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Stock Barang - Studio Tribun Timur</h2>
        <h4>(Inventory - 2025)</h4>
        <div class="data-tables datatable-dark">
            <table class="table table-bordered" id="mauexport" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Kode Barang</th>
                        <th>Deskripsi</th>
                        <th>Stock</th>
                        <th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $ambilsemuadatastock = mysqli_query($koneksi, "select * from stock order by namabarang");
                    $i = 1;
                    $jsImageData = [];

                    while ($data = mysqli_fetch_array($ambilsemuadatastock)) {
                        $namabarang = $data['namabarang'];
                        $kodebarang = $data['kodebarang'];
                        $deksripsi = $data['deskripsi'];
                        $stock = $data['stock'];
                        $idb = $data['idbarang'];
                        $ket = $data['ket'];
                        $gambar = $data['image'];

                        if ($gambar == null) {
                            $img = 'No Photo';
                            $src = '';
                        } else {
                            $img = '<img src="http://localhost/warehousestd/images/' . $gambar . '" class="zoomable">';
                            // $image_path = $_SERVER['DOCUMENT_ROOT'] . '/warehousestd/images/' . $gambar;

                            $image_path = dirname(__FILE__) . '\images\\' . $gambar;

                            if (file_exists($image_path)) {
                                $type = pathinfo($image_path, PATHINFO_EXTENSION);
                                $dataimg = file_get_contents($image_path);

                                if ($dataimg !== false && strlen($dataimg) > 0) {
                                    $imgData = base64_encode($dataimg);
                                    $src = 'data:image/' . $type . ';base64,' . $imgData;
                                } else {
                                    $src = '';
                                }
                            } else {
                                $src = '';
                            }
                        }

                        $jsImageData[$i] = $src;
                    ?>
                        <tr>
                            <td><?= $i; ?></td>
                            <td><?= $img; ?></td>
                            <td><?= $namabarang; ?></td>
                            <td><?= $kodebarang; ?></td>
                            <td><?= $deksripsi; ?></td>
                            <td><?= $stock; ?></td>
                            <td><?= $ket; ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Kirim data gambar base64 ke JS -->
    <script>
        var base64Images = <?php echo json_encode($jsImageData); ?>;
    </script>

    <!-- Inisialisasi DataTables -->
    <script>
        $(document).ready(function() {
            $('#mauexport').DataTable({
                dom: 'Bfrtip',
                buttons: [{
                    extend: 'pdfHtml5',
                    orientation: 'landscape',
                    customize: function(doc) {
                        if (doc && doc.content && doc.content[1] && doc.content[1].table) {
                            for (var i = 1; i < doc.content[1].table.body.length; i++) {
                                var immg = base64Images[i];

                                if (
                                    typeof immg === 'string' &&
                                    immg.startsWith('data:image/') &&
                                    immg.length > 100
                                ) {
                                    doc.content[1].table.body[i][1] = {
                                        image: immg,
                                        width: 60
                                    };
                                } else {
                                    doc.content[1].table.body[i][1] = {
                                        text: 'No Image'
                                    };
                                }
                            }
                        }
                    },
                    exportOptions: {
                        stripHtml: false
                    }
                }]
            });
        });
    </script>

    <!-- CDNs untuk DataTables Export -->
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
</body>

</html>