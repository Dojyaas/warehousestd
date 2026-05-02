<?php
session_start();

//membuat koneksi database
$server = "localhost";
$username = "root";
$password = "";
$database = "warehousestd";

$koneksi = mysqli_connect($server, $username, $password, $database);

//menambah barang baru
if (isset($_POST['addnewbarang'])) {
  $namabarang = $_POST['namabarang'];
  $kodebarang = $_POST['kodebarang'];
  $deskripsi = $_POST['deskripsi'];
  $stock = $_POST['stock'];

  //soal gambar
  $allowed_extension = array('png', 'jpg');
  $nama = $_FILES['file']['name']; // ngambil nama gambar
  $dot = explode('.', $nama);
  $ekstensi = strtolower(end($dot)); // ngambil eksitensi
  $ukuran = $_FILES['file']['size']; // ngambil ukuran file
  $file_tmp = $_FILES['file']['tmp_name']; // ngambil lokasi file

  //penamaan file -> enkripsi
  $image = ''; //menggabungkan nama file yang di enkripsi dan ekstensi

  if (empty($file_tmp)) {
  } else {
    $image = md5(uniqid($nama, true) . time()) . '.' . $ekstensi;
    //proses upload gambar
    if (in_array($ekstensi, $allowed_extension) === true) {
      //validasi ukuran file
      if ($ukuran < 15000000) {
        move_uploaded_file($file_tmp, 'images/' . $image);
      } else {
        $_SESSION["error"] = "Ukuran terlalu besar";
        header('location:index.php');
      }
    } else {
      $_SESSION["error"] = "Ekstensi file salah";
      header('location:index.php');
    }
  }

  $addtotable = mysqli_query($koneksi, "insert into stock (namabarang, kodebarang, deskripsi, stock, image) values('$namabarang', '$kodebarang' ,'$deskripsi', '$stock', '$image')");
  if ($addtotable) {
    header('location:index.php');
  } else {
    echo 'gagal';
    header('location:index.php');
  }
}

//menambah barang masuk
if (isset($_POST['barangmasuk'])) {
  $barangnya = $_POST['barangnya'];
  $penerima = $_POST['penerima'];
  $qty = $_POST['qty'];

  $cekstocksekarang = mysqli_query($koneksi, "select * from stock where idbarang='$barangnya'");
  $ambildatanya = mysqli_fetch_array($cekstocksekarang);

  $stocksekarang = $ambildatanya['stock'];
  $tambahkanstocksekarangdenganquantity = $stocksekarang + $qty;

  $addtomasuk = mysqli_query($koneksi, "insert into masuk (idbarang, keterangan, qty) values('$barangnya', '$penerima', '$qty')");
  $updatestockmasuk = mysqli_query($koneksi, "update  stock set stock='$tambahkanstocksekarangdenganquantity'where idbarang='$barangnya' ");
  if ($addtomasuk && $updatestockmasuk) {
    header('location:masuk.php');
  } else {
    echo 'gagal';
    header('location:masuk.php');
  }
}


//menambah barang keluar
if (isset($_POST['addbarangkeluar'])) {
  $barangnya = $_POST['barangnya'];
  $penerima = $_POST['penerima'];
  $qty = $_POST['qty'];

  $cekstocksekarang = mysqli_query($koneksi, "select * from stock where idbarang='$barangnya'");
  $ambildatanya = mysqli_fetch_array($cekstocksekarang);

  $stocksekarang = $ambildatanya['stock'];

  if ($stocksekarang >= $qty) {
    //kalau barangnya cukup

    $tambahkanstocksekarangdenganquantity = $stocksekarang - $qty;

    $addtokeluar = mysqli_query($koneksi, "insert into keluar (idbarang, penerima, qty) values('$barangnya', '$penerima', '$qty')");
    $updatestockmasuk = mysqli_query($koneksi, "update  stock set stock='$tambahkanstocksekarangdenganquantity'where idbarang='$barangnya' ");
    if ($addtokeluar && $updatestockmasuk) {
      header('location:keluar.php');
    } else {
      echo 'gagal';
      header('location:keluar.php');
    }
  } else {
    echo 'Gagal';
    header('location:keluar.php');
  }
}

//Update Info Barang
if (isset($_POST['updatebarang'])) {
  $idb = $_POST['idb'];
  $namabarang = $_POST['namabarang'];
  $deskripsi = $_POST['deskripsi'];
  $kodebarang = $_POST['kodebarang'];
  $stock = $_POST['stockbarang'];
  $thbeli = $_POST['thbeli'];
  $ket = $_POST['ket'];



  //soal gambar
  $allowed_extension = array('png', 'jpg');
  $nama = $_FILES['file']['name']; // ngambil nama gambar
  $dot = explode('.', $nama);
  $ekstensi = strtolower(end($dot)); // ngambil eksitensi
  $ukuran = $_FILES['file']['size']; // ngambil ukuran file
  $file_tmp = $_FILES['file']['tmp_name']; // ngambil lokasi file

  //penamaan file -> enkripsi
  $image = md5(uniqid($nama, true) . time()) . '.' . $ekstensi; //menggabungkan nama file yang di enkripsi dan ekstensi

  if (empty($file_tmp)) {
    //jika tidak ingin upload gambar
    $update = mysqli_query($koneksi, "update stock set namabarang='$namabarang', kodebarang='$kodebarang',deskripsi='$deskripsi', stock='$stock', thbeli='$thbeli', ket='$ket' where idbarang='$idb'");
    if ($update) {
      header('location:index.php');
    } else {
      echo 'gagal';
      header('location:index.php');
    }
  } else {
    //jika ingin upload gambar
    move_uploaded_file($file_tmp, 'images/' . $image);
    $update = mysqli_query($koneksi, "update stock set namabarang='$namabarang', kodebarang='$kodebarang',deskripsi='$deskripsi', stock='$stock', image='$image' where idbarang='$idb'");
    if ($update) {
      header('location:index.php');
    } else {
      echo 'gagal';
      header('location:index.php');
    }
  }
}



//Menghapus barang dari stock
if (isset($_POST['hapusbarang'])) {
  $idb = $_POST['idb']; //idbarang

  $gambar = mysqli_query($koneksi, "SELECT image FROM stock WHERE idbarang='$idb'");
  $get = mysqli_fetch_array($gambar);
  $img = 'images/' . $get['image'];
  unlink($img);

  $gambar = mysqli_query($koneksi, "select * from stock where idbarang='idb'");
  $get = mysqli_fetch_array($gambar);
  $img = 'images/' . $get['image'];
  unlink($img);

  $hapus = mysqli_query($koneksi, "delete from stock where idbarang='$idb'");

  if ($hapus) {
    header('location:index.php');
  } else {
    echo 'Gagal';
    header('location:index.php');
  }
}


//Mengubah data barang masuk
if (isset($_POST['updatebarangmasuk'])) {
  $idb = $_POST['idb'];
  $idm = $_POST['idm'];
  $deskripsi = $_POST['keterangan'];
  $qty = $_POST['qty'];

  $lihatstock = mysqli_query($koneksi, "select * from stock where idbarang='$idb'");
  $stocknya = mysqli_fetch_array($lihatstock);
  $stockskrg = $stocknya['stock'];

  $qtyskrng = mysqli_query($koneksi, "select * from masuk where idmasuk='$idm' ");
  $qtynya = mysqli_fetch_array($qtyskrng);
  $qtyskrng = $qtynya['qty'];

  if ($qty > $qtyskrng) {
    $selisih = $qty - $qtyskrng;
    $kurangin = $stockskrg - $selisih;
    $kuranginstocknya = mysqli_query($koneksi, "update stock set stock='$kurangin' where idbarang='$idb'");
    $updatenya = mysqli_query($koneksi, "update masuk set qty='$qty', keterangan='$deskripsi' where idmasuk='$idm'");
    if ($kuranginstocknya && $updatenya) {
      header('location:masuk.php');
    } else {
      echo 'Gagal';
      header('location:masuk.php');
    }
  } else {
    $selisih = $qtyskrng - $qty;
    $kurangin = $stockskrg + $selisih;
    $kuranginstocknya = mysqli_query($koneksi, "update stock set stock='$kurangin'where idbarang='$idb'");
    $updatenya = mysqli_query($koneksi, "update masuk set qty='$qty', keterangan='$deskripsi' where idmasuk='$idm'");
    if ($kuranginstocknya && $updatenya) {
      header('location:masuk.php');
    } else {
      echo 'Gagal';
      header('location:masuk.php');
    }
  }
}



//Menghapus Barang Masuk
if (isset($_POST['hapusbarangmasuk'])) {
  $idb = $_POST['idb'];
  $qty = $_POST['kty'];
  $idm = $_POST['idm'];

  $getdatastock = mysqli_query($koneksi, " select * from stock where idbarang='$idb'");
  $data = mysqli_fetch_array($getdatastock);
  $stok = $data['stock'];

  $selisih =  $stok - $qty;

  $update = mysqli_query($koneksi, "update stock set stock='$selisih' where idbarang='$idb' ");
  $hapusdata = mysqli_query($koneksi, "delete from masuk where idmasuk='$idm' ");

  if ($update && $hapusdata) {
    header('location:masuk.php');
  } else {
    header('location:masuk.php');
  }
}

//Mengubah data barang keluar
if (isset($_POST['updatebarangkeluar'])) {
  $idb = $_POST['idb'];
  $idk = $_POST['idk'];
  $penerima = $_POST['penerima'];
  $qty = $_POST['qty'];

  $lihatstock = mysqli_query($koneksi, "select * from stock where idbarang='$idb'");
  $stocknya = mysqli_fetch_array($lihatstock);
  $stockskrg = $stocknya['stock'];

  $qtyskrng = mysqli_query($koneksi, "select * from keluar where idkeluar='$idk' ");
  $qtynya = mysqli_fetch_array($qtyskrng);
  $qtyskrng = $qtynya['qty'];

  if ($qty > $qtyskrng) {
    $selisih = $qty - $qtyskrng;
    $kurangin = $stockskrg - $selisih;
    $kuranginstocknya = mysqli_query($koneksi, "update stock set stock='$kurangin' where idbarang='$idb'");
    $updatenya = mysqli_query($koneksi, "update keluar set qty='$qty', penerima='$penerima' where idkeluar='$idk'");
    if ($kuranginstocknya && $updatenya) {
      header('location:keluar.php');
    } else {
      echo 'Gagal';
      header('location:keluar.php');
    }
  } else {
    $selisih = $qtyskrng - $qty;
    $kurangin = $stockskrg + $selisih;
    $kuranginstocknya = mysqli_query($koneksi, "update stock set stock='$kurangin'where idbarang='$idb'");
    $updatenya = mysqli_query($koneksi, "update keluar set qty='$qty', penerima='$penerima' where idkeluar='$idk'");
    if ($kuranginstocknya && $updatenya) {
      header('location:keluar.php');
    } else {
      echo 'Gagal';
      header('location:keluar.php');
    }
  }
}



//Menghapus Barang Keluar
if (isset($_POST['hapusbarangkeluar'])) {
  $idb = $_POST['idb'];
  $qty = $_POST['kty'];
  $idk = $_POST['idk'];

  $getdatastock = mysqli_query($koneksi, " select * from stock where idbarang='$idb'");
  $data = mysqli_fetch_array($getdatastock);
  $stok = $data['stock'];

  $selisih =  $stok + $qty;

  $update = mysqli_query($koneksi, "update stock set stock='$selisih' where idbarang='$idb' ");
  $hapusdata = mysqli_query($koneksi, "delete from keluar where idkeluar='$idk' ");

  if ($update && $hapusdata) {
    header('location:keluar.php');
  } else {
    header('location:keluar.php');
  }
}

//Peminjaman Barang Cika
if (isset($_POST['pinjam'])) {
  $idbarang = $_POST['barangnya']; //untuk mengambil id barang
  $qty = $_POST['qty']; //mengambil jumlah qty
  $penerima = $_POST['penerima']; //mengambil nama penerima kanda

  //ambil stock sekarang
  $stok_saat_ini = mysqli_query($koneksi, "select * from stock where idbarang='$idbarang'");
  $stok_nya = mysqli_fetch_array($stok_saat_ini);
  $stok = $stok_nya['stock']; //ini valuenya

  //kurangin stocknya
  $new_stock = $stok - $qty;

  //mulai query insert
  $insertpinjam = mysqli_query($koneksi, "INSERT INTO peminjamana(idbarang,qty,peminjam) values('$idbarang','$qty','$penerima') ");

  //mengurangi barang dari stock
  $kurangistok = mysqli_query($koneksi, "update stock set stock='$new_stock' where idbarang ='$idbarang'");

  if ($insertpinjam && $kurangistok) {
    //Jika berhasil 
    echo '
            <script>
            alert("Berhasil kanda");
            window.location.href="peminjaman.php";
            </script>
            ';
  } else {
    //jika gagal
    echo '
            <script>
            alert("Gagalki ini kanda");
            window.location.href="peminjaman.php";
            </script>
            ';
  }
}

//Menyelesaikan pinjaman
if (isset($_POST['barangkembali'])) {


  $idpinjam = $_POST['idpinjam'];
  $idbarang = $_POST['idbarang'];

  //eksekusi  
  $update_status = mysqli_query($koneksi, "update peminjamana set status='Kembali' where idpeminjaman='$idpinjam'");


  //ambil stock sekarang
  $stok_saat_ini = mysqli_query($koneksi, "select * from stock where idbarang='$idbarang'");
  $stok_nya = mysqli_fetch_array($stok_saat_ini);
  $stok = $stok_nya['stock']; //ini valuenya

  //ambil qty dari idpinjam
  $stok_saat_ini1 = mysqli_query($koneksi, "select * from peminjamana where idpeminjaman='$idpinjam'");
  $stok_nya1 = mysqli_fetch_array($stok_saat_ini1);
  $stok1 = $stok_nya1['qty']; //ini valuenya

  //kurangin stocknya
  $new_stock = $stok1 + $stok;

  //kembalikan stocknya
  $kembalikan_stock = mysqli_query($koneksi, "update stock set stock='$new_stock' where idbarang ='$idbarang'");

  if ($update_status && $kembalikan_stock) {
    //Jika berhasil 
    echo '
        <script>
        alert("Berhasil kanda");
        window.location.href="peminjaman.php";
        </script>
        ';
  } else {
    //jika gagal
    echo '
        <script>
        alert("Gagalki ini kanda");
        window.location.href="peminjaman.php";
        </script>
        ';
  }
}
