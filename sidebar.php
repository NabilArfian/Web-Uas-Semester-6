<?php
include('conn.php');

$sql = "SELECT id, judul FROM artikel ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sidebar</title>
    <link rel="stylesheet" href="css/sidebar.css">
</head>
<body>
    <h3>Artikel Kami</h3>
    <hr>
    <ol>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
        ?>
                <li>
                    <a href="artikel.php?id=<?php echo $row['id']; ?>" target="content">
                        <?php echo htmlspecialchars($row['judul']); ?>
                    </a>
                </li>
        <?php
            }
        } else {
            echo "<li>Belum ada artikel.</li>";
        }
        ?>
    </ol>
</body>
</html>