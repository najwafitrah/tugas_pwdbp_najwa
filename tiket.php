<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: /db_tiket/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Tiket</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            font-family: 'Poppins', sans-serif;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px;
        }

        .btn-custom {
            border-radius: 10px;
            padding: 10px;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
        }

        .title {
            font-weight: 600;
            color: #0d6efd;
        }

        .radio-group input {
            margin-right: 5px;
        }

        .radio-group label {
            margin-right: 15px;
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card card-custom p-4">
                
                <h3 class="text-center title mb-4">✈️ Form Pemesanan Tiket</h3>

                <form action="/db_tiket/simpan.php" method="POST">

                    <input type="text" name="nama" class="form-control mb-3" placeholder="Nama Lengkap" required>

                    <select name="kode" class="form-select mb-3">
                        <option value="">-- Pilih Maskapai --</option>
                        <option value="Garuda">Garuda Indonesia</option>
                        <option value="Lion">Lion Air</option>
                        <option value="Batik">Batik Air</option>
                    </select>

                    <div class="mb-3">
                        <label class="fw-semibold">Kelas:</label><br>
                        <div class="radio-group mt-2">
                            <label><input type="radio" name="kelas" value="Eksekutif" required> Eksekutif</label>
                            <label><input type="radio" name="kelas" value="Bisnis"> Bisnis</label>
                            <label><input type="radio" name="kelas" value="Ekonomi"> Ekonomi</label>
                        </div>
                    </div>

                    <input type="number" name="jumlah" class="form-control mb-4" placeholder="Jumlah Tiket" required>

                    <button class="btn btn-primary btn-custom w-100">
                        🚀 Pesan Sekarang
                    </button>

                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
