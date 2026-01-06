<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = htmlspecialchars($_POST['nama_lengkap']);
    $email = htmlspecialchars($_POST['email']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $content = htmlspecialchars($_POST['content']);

    $error = [];

    if (empty($nama_lengkap)) {
        $error[] = "Nama Lengkap wajib diisi.";
    }

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        $errors[] = "Email harus menggunakan domain @gmail.com.";
    }

    if (!empty($no_hp) && !preg_match("/^[0-9]+$/", $no_hp)) {
        $error[] = "No. HP hanya boleh berisi angka.";
    }

    if (!empty($errors)) {
        echo "<h3>Terjadi kesalahan:</h3><ul>";
        foreach ($errors as $err) {
            echo "<li>" . $err . "</li>";
        }   
        echo "</ul>";
        echo "<a href='index.php'>Kembali ke formulir</a>";
    
    } else {
        echo "<h2>Data berhasil diterima</h2>";
        echo "<p>Nama: $nama_lengkap</p>";
        echo "<p>Email: $email</p>";
        echo "<p>No. HP: $no_hp</p>";
        echo "<p>Pesan: $content</p>";
    }
} else {
    echo "Metode request tidak valid.";
}
?>