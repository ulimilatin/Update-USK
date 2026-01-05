<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['id_user'])){
    header("location:login.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

$sql = "SELECT t.*, c.category FROM todo t
        LEFT JOIN category c ON t.id_category = c.id_category
        WHERE t.id_user = '$id_user'";

    if($category !== ""){
        $sql .= " AND t.id_category = '$category'";
    }

    if($search !== ""){
        $sql .= " AND t.title LIKE '%$search%'";
    }

    if(!empty($_GET['status'])){
        $sql .= " AND t.status = '".$_GET['status']."'";
    }

    if(!empty($_GET['is_favorite'])){
        $sql .= " AND t.is_favorite = 1";
    }

$sql .= " ORDER BY t.id_todo DESC";

$query = mysqli_query($koneksi, $sql);
$todos = [];

while($row = mysqli_fetch_assoc($query)){
    $todos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f8;
            margin:0;
        }

        .container{
            max-width:1100px;
            margin:30px auto;
            text-align:center;
        }

        .filter{
            margin-bottom:15px;
        }

        select{
            padding:6px 10px;
        }

        .btn-tambah{
            display:inline-block;
            background:#28a745;
            color:#fff;
            padding:8px 14px;
            border-radius:5px;
            text-decoration:none;
            margin-bottom:25px;
        }

        .todo-grid{
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(280px,1fr));
            gap:20px;
        }

        .card{
            padding:15px;
            border-radius:8px;
            text-align:left;
            box-shadow:0 2px 6px rgba(0,0,0,.1);
            background:#fff;
        }

        .card.done{
            background:#2d3748;
            color:#fff;
        }

        .card h4{
            margin:0 0 8px;
        }

        .card p{
            margin:4px 0;
            font-size:14px;
        }

        .actions{
            margin-top:10px;
        }

        .btn{
            padding:5px 10px;
            font-size:13px;
            border-radius:4px;
            color:#fff;
            text-decoration:none;
        }

        .btn-edit{ 
            background:#0d6efd; 
        }

        .btn-hapus{ 
            background:#dc3545; 
        }
    </style>
</head>

<body>

<?php include "nav.php"; ?>

<div class="container">

    <div class="filter">
        <label>Filter Kategori:</label>
        <select name="category" onchange="location='?category='+this.value">
            <option value="">Semua</option>
            <option value="1" <?= $category=='1'?'selected':'' ?>>Work</option>
            <option value="2" <?= $category=='2'?'selected':'' ?>>Personal</option>
            <option value="3" <?= $category=='3'?'selected':'' ?>>Other</option>
        </select><br><br>

        <label>Filter Status:</label>
        <select name="status" onchange="location='?status='+this.value">
            <option value="">Semua</option>
            <option value="pending" <?= ($_GET['status'] ?? '') == 'pending' ? 'selected' : '' ?>>Pending</option>
            <option value="done" <?= ($_GET['status'] ?? '') == 'done' ? 'selected' : '' ?>>Done</option>
        </select><br><br>

        <label>Filter Favorite:</label>
        <select name="is_favorite" onchange="location='?is_favorite='+this.value">
            <option value="">Semua</option>
            <option value="1" <?= ($_GET['is_favorite'] ?? '') == '1' ? 'selected' : '' ?>>Favorite</option>
        </select>
    </div>

    <a href="tambah.php" class="btn-tambah">[+] Tambah</a>

    <div class="todo-grid">

        <?php foreach($todos as $todo): ?>
        <div class="card <?= $todo['status']=='done'?'done':'' ?>">
            <h4 style="<?= $todo['status']=='done'?'text-decoration: line-through;':'' ?>">
                <?= $todo['title'] ?>
            </h4><br>
            <p style="<?= $todo['status']=='done'?'text-decoration: line-through;':'' ?>">
                <?= $todo['description'] ?>
            </p><br>
            <p style="<?= $todo['status']=='done'?'text-decoration: line-through;':'' ?>">
                <b>Kategori:</b> <?= $todo['category'] ?>
            </p><br>
            <p style="<?= $todo['status']=='done'?'text-decoration: line-through;':'' ?>">
                <b>Status:</b> <?= ucfirst($todo['status']) ?>
            </p>

            <div class="actions">
                <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>" class="btn btn-edit">Edit</a>
                <a href="hapus.php?id_todo=<?= $todo['id_todo'] ?>"
                   onclick="return confirm('Yakin ingin menghapus?')"
                   class="btn btn-hapus">Hapus</a>

                <a href="favorite.php?id=<?= $todo['id_todo']; ?>">
                    <?= $todo['is_favorite'] ? '💕' : '❤'; ?>
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>