<?php
    require_once 'db_config.php';

    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    if (!$conn) {
        echo "<script>
                alert('database tidak terhubung')
            </script>";
        exit;
    };

    $username = $_POST['username'];
    $password = $_POST['password'];
    $noMeja = $_POST['noMeja'];
    $jenisKelamin = $_POST['jenisKelamin'];
    $tanggalBooking = $_POST['tanggalBooking'];

    $stmt = $conn->prepare("INSERT INTO boking_meja_makan (username, password, noMeja, jenisKelamin, tanggalBooking) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $username, $password, $noMeja, $jenisKelamin, $tanggalBooking);

    if ($stmt->execute()) {
        echo "<script>alert('Antrean berhasil ditambahkan')</script>";
    } else {
        echo "<script>alert('Gagal menambahkan antrean')</script>";
    }

    $stmt->close();
    $conn->close();

    echo "<script>window.location='./index.php'</script>";
?>
