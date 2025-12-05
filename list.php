<?php

include('conn.php'); 


$sql = "SELECT id, judul, isi, gambar FROM artikel ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Artikel - Cycling Ways</title>
    <link rel="stylesheet" href="css/list.css">
</head>
<body>

    <div class="container">

        <h1 class="main-title">
            Daftar Artikel
        </h1>
        
        <div class="add-button-container">
             <a href="form.php" class="btn-add">
                + Tambah Artikel Baru
            </a>
        </div>


        <?php
    
        if (mysqli_num_rows($result) > 0) {

            while($row = mysqli_fetch_assoc($result)) {
        ?>
                <div class="article-card">
                    <input type="hidden" name="id" value=" <?php echo htmlspecialchars($row['id']); ?>">
    
                    <div class="article-image-container">
                        <img src="uploads/<?php echo htmlspecialchars($row['gambar']); ?>" alt="<?php echo htmlspecialchars($row['judul']); ?>" class="article-image">
                    </div>

                    <div class="article-content">
                        
                        <h2 class="article-title">
                            <?php echo htmlspecialchars($row['judul']); ?>
                        </h2>
                        
                        <p class="article-summary">
                            <?php echo htmlspecialchars(substr($row['isi'], 0, 150)) . '...'; ?>
                        </p>
                        
                        <div class="article-actions">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" target="content" class="btn btn-edit">Ubah</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">Hapus</a>
                        </div>
                    </div>
                </div>

        <?php
            }
        } else {
            echo '<p class="no-articles-message">Belum ada artikel yang ditambahkan.</p>';
        }
        ?>

    </div> 
</body>
</html>