<?php 
include "koneksi.php";

$id_todo = $_GET['id_todo'];

$sql = "SELECT * FROM todo WHERE id_todo = $id_todo";
$query = mysqli_query($koneksi, $sql);
$todo = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data</title>
    <style>
        body{
            font-family: Arial;
            background: #f8f9fa;
            padding: 20px;
        }
        .card{
            background: white;
            padding: 25px;
            border-radius: 5px;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1{
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label{
            display: block;
            margin: 8px 0 4px;  
            color: #444;
        }
        input, textarea, select{
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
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
    <div class="card">
        <h1>Edit Todo</h1>
    <form action="proses_edit.php"method="get">
        <input type="hidden" name="id_todo" value="<?= $todo['id_todo'] ?>">
        
        <label for="title">Judul Todo</label>
        <input type="text" name="title" id="title" value="<?= $todo['title'] ?>" required>

        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="3"><?= $todo['description'] ?></textarea>
        
        <p>
        <label for="">Kategori</label>
        <select name="id_category" required>
            <option value="">Pilih Kategori</option>
            <?php
            $kategori_query = mysqli_query($koneksi,"SELECT * FROM category");
            while($kategori = mysqli_fetch_assoc($kategori_query)){
                $selected = ($kategori['id_category']==$todo['id_category'])?'selected':'';
                echo "<option value='".$kategori['id_category']."'$selected>".$kategori['category']."</option>";
            }
            ?>
        </select>
            </p>

        <label>Status</label>
        <select name="status" required>
            <option value="pending" <?= ($todo['status']=='pending')?'selected': '' ?>>Pending</option>
            <option value="done" <?=($todo['status']=='done')?'selected': '' ?>>Done</option>
        </select>

        <input type="submit" value="Simpan" class="btn-save">
        <a href="index.php">Kembali</a>
    </form>
    </div>
</body>
</html>