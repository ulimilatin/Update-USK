<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
        }
        .container{
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1{
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        label{
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;;
        }
        input[type="text"],
        textarea,
        select{
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        textarea{
            resize: vertical;
            min-height: 80px;
        }
        select{
            background: white;
            cursor: pointer;
        }
        input[type="submit"]{
            background: #28a745;
            color: white;
            padding: 12px 225px;
            border: none;
            border-radius: 4px;
            font-size: 16px; 
            cursor: pointer;
            margin-top: 10px;
        }
        input[type="submit"]:hover{
            background: #218838;
        }
        .back-link{
            display: inline-block;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }
        .back-link:hover{
            text-decoration: underline;
        }
        .btn-save{
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 5px;
            width: 100%;
        }
        .btn-save:hover{
            background: #218838;
        }
        a{
            color: #007bff;
            text-decoration: none;
            display: block;
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tambah Todo</h1>
            <form action="proses_tambah.php" method="get">
                <label for="title">Judul Todo</label>   
                <input type="text" name="title" id="title" required placeholder="Masukkan judul todo">

                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="3" placeholder="Masukkan deskripsi"></textarea>

                <label for="id_category">Kategori</label>
                <select name="id_category" id="id_category" required>
                    <option value="">Pilih Kategori</option>
                    <?php
                    $kategori_query = mysqli_query($koneksi,"SELECT * FROM category");
                    while($kategori = mysqli_fetch_assoc($kategori_query)){
                        echo "<option value=".$kategori['id_category'].">".$kategori['category']."</option>";
                    }
                    ?>
                </select>

                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="pending">Pending</option>
                    <option value="done">Done</option>
                </select>

                <input type="submit" value="Tambah" class="btn-save">
                <a href="index.php">Kembali</a>
            </form>
    </div>
</body>
</html>