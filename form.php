<!DOCTYPE html>
<html lang="id">

<head>
    <title>Tambah Artikel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/form.css">
</head>

<body>

    <div class="container">
        
        <h1>Formulir Tambah Artikel</h1>

        <form name="frm_artikel" enctype="multipart/form-data" action="save.php" method="POST">
            <fieldset>
                <legend>Detail Artikel</legend>

                <div class="form-group">
                    <label for="judul">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" required>
                </div>

                <div class="form-group">
                    <label for="isi">Isi Artikel</label>
                    <textarea id="isi" name="isi" rows="6" required></textarea>
                </div>

                <div class="form-group">
                    <label for="gambar">Upload Gambar</label>
                    <input type="file" id="gambar" name="gambar" accept="image/*" required>
                </div>
                
            </fieldset>

            <div class="button-group">
                <button type="submit" class="btn btn-submit">Tambah Artikel</button>
                <button type="reset" class="btn btn-reset">Kosongkan Formulir</button>
            </div>
        </form>

    </div>

</body>

</html>