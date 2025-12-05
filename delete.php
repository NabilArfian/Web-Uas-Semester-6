<?php 
include('conn.php');

if (isset($_GET['id'])) {
    $id  = (int) $_GET['id'];

    $sql = "DELETE FROM artikel WHERE id = $id";
    $hasil = mysqli_query($conn, $sql);

    if ($hasil) {
        echo "<script>
                alert('Artikel berhasil dihapus');
                window.location.href='list.php';
              </script>";
        exit();
    } else {
        echo "Data gagal dihapus: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
