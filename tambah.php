<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
    <div class="container">

    <center>
    <h1>Tambah Postingan</h1>
    </center>

    <form action="proses_tambah.php" method="post" 
    enctype="multipart/form-data" class="form-control">
        <label for="">Gambar</label>
        <input type="file" name="gambar" id="" required class="form-control"><br>
        <label for="">Caption</label>
        <input type="text" name="caption" id="" autocomplete="" class="form-control"><br>
        <label for="">Lokasi</label>
        <input type="text" name="lokasi" id="" autocomplete="" class="form-control"><br>
        <input type="submit" value="Simpan" name="simpan" class="btn btn-primary">
    </form>
</body>
</html>