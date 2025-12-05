<?php
include('conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);
    $gambar_lama = $_POST['gambar_lama']; 

    $gambar_untuk_db = $gambar_lama;

    if (isset($_FILES['gambar_baru']) && $_FILES['gambar_baru']['error'] == 0 && !empty($_FILES['gambar_baru']['name'])) {
        
        $nama_gambar_baru = $_FILES['gambar_baru']['name'];
        $lokasi_sementara = $_FILES['gambar_baru']['tmp_name'];
        $folder_tujuan = 'uploads/' . $nama_gambar_baru;

        if (move_uploaded_file($lokasi_sementara, $folder_tujuan)) {
           $gambar_untuk_db = $nama_gambar_baru;

            if (file_exists('uploads/' . $gambar_lama) && $gambar_lama != $gambar_untuk_db) {
                unlink('uploads/' . $gambar_lama);
            }
        }
    }

    $sql = "UPDATE artikel SET 
                judul = '$judul', 
                isi = '$isi', 
                gambar = '$gambar_untuk_db' 
            WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Artikel berhasil diperbaharui');
                window.location.href='list.php';
              </script>";
        exit();
    } else {
        echo "Error: Gagal memperbarui data. " . mysqli_error($conn);
    }

} else {
    header("Location: list.php");
    exit();
}
?>