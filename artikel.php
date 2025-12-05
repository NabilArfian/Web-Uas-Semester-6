<?php
include('conn.php');

$article = null;

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql = "SELECT judul, isi, gambar FROM artikel WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $article = mysqli_fetch_assoc($result);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($article) ? htmlspecialchars($article['judul']) : 'Artikel Tidak Ditemukan'; ?></title>
    <link rel="stylesheet" href="css/artikel.css">
</head>
<body>

    <div class="container">

        <?php
        if ($article):
        ?>
            <h5 class="article-title">
                <?php echo htmlspecialchars($article['judul']); ?>
            </h5>

            <div class="article-image-container">
                <img src="uploads/<?php echo htmlspecialchars($article['gambar']); ?>" 
                     alt="<?php echo htmlspecialchars($article['judul']); ?>" 
                     class="article-image">
            </div>

            <div class="article-content">
                <?php
                echo nl2br(htmlspecialchars($article['isi']));
                ?>
            </div>

        <?php
        else:
        ?>
            <div class="welcome-message">
                <h1>Selamat Datang!</h1>
                <p>Silakan pilih judul artikel di sidebar untuk mulai membaca.</p>
            </div>
        <?php
        endif;
        ?>

    </div>

</body>
</html>