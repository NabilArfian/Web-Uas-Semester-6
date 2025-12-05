<?php 
include('conn.php');

$judul = $_POST['judul'];
$isi = $_POST['isi'];


$nama_gambar = $_FILES['gambar']['name']; 
$lokasi_sementara = $_FILES['gambar']['tmp_name'];

$folder_tujuan = 'uploads/' . $nama_gambar;


if (move_uploaded_file($lokasi_sementara, $folder_tujuan)) {
   
    $sql = "INSERT INTO artikel (judul, gambar, isi) 
            VALUES ('$judul', '$nama_gambar', '$isi')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Artikel berhasil ditambah');
                window.location.href='list.php';
              </script>";
        exit();
    } else {
    
        echo "Data gagal tersimpan ke database: " . mysqli_error($conn);
    }

} else {
    echo "Gagal mengunggah gambar.";
}
?>