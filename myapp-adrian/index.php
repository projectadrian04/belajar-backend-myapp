<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pesan</title>
</head>
<body>
    <h1>Kirim Pesan Anda</h1>
    <form action="submit.php" method="POST">
        <label>Nama Lengkap :</label>
        <input type="text" name="nama_lengkap"> <br>

        <label>Email :</label>
        <input type="email" name="email"> <br>

        <label>No. HP :</label>
        <input type="text" name="no_hp"> <br>

        <label>Isi Pesan :</label>
        <textarea name="content"></textarea> <br>

        <button type="submit">Submit</button>
    </form>
</body>
</html>