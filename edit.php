<?php
include('conn.php');

$data = [];

if (isset($_GET['id'])) {
    $id = (int)$_GET['id']; 

    $sql = "SELECT id, judul, isi, gambar FROM artikel WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
    } else {
        die("Error: Artikel tidak ditemukan.");
    }
} else {
    die("Error: ID artikel tidak disediakan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Artikel</title>
    <link rel="stylesheet" href="css/edit.css">
</head>
<body>

    <div class="container">
        
        <h1>Ubah Artikel</h1>
        
        <form action="update.php" method="post" enctype="multipart/form-data">
            
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($data['gambar']); ?>">

            <div class="form-group">
                <label for="judul">Judul Artikel</label>
                <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($data['judul']); ?>" required>
            </div>

            <div class="form-group">
                <label for="isi">Isi Artikel</label>
                <textarea id="isi" name="isi" rows="10" required><?php echo htmlspecialchars($data['isi']); ?></textarea>
            </div>

            <div class="current-image-group">
                <label>Gambar Saat Ini</label>
                <img src="uploads/<?php echo htmlspecialchars($data['gambar']); ?>" alt="Gambar saat ini" class="current-image">
            </div>

            <div class="form-group">
                <label for="gambar_baru">Ganti Gambar (Opsional)</label>
                <input type="file" id="gambar_baru" name="gambar_baru" accept="image/*">
            </div>
            
            <div class="button-group">
                <button type="submit" class="btn btn-save">Simpan Perubahan</button>
                <a href="list.php" target="content" class="btn btn-cancel">Batal</a>
            </div>
        </form>
    </div>

</body>
</html>