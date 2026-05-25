<?php  include 'koneksi.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Smk 1 Triple J</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
    <ul class="navbar-nav mr-auto">
        <li class="nav-item">
            <div class="nav-link">
                <img class="m-4" width="55px"
                    src="img/tj.png">
                    <div>
                <h1 class="h3 mb-0 font-weight-bold text-dark">SMK INDONESIA DIGITAL</h1>
                <h6 class="text-gray-800">maju seiring perkembangan digital</h6>
                    </div>
            </div>
        </li>
    </ul>
    </nav>
    <div class="body">
    
<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM foto WHERE galery_id = '$id'";
    $datafoto = mysqli_query($conn, $query);
    ?>
    <div class="row"> <!-- Mulai baris di sini -->
    <?php
    while ($row = mysqli_fetch_array($datafoto)){
        ?>
        <div class="col-mr-3 m-1"> <!-- Menggunakan kolom lebar md-3 (25% width) untuk setiap foto -->
            <div class="card "> <!-- Tambahkan margin bawah (mb-3) pada setiap card -->
                <img src="uploads/<?php echo $row['file'] ?>" class="img-thumbnail" style="height:100px" alt="<?php echo $row['galery_id']; ?>">
                <a href="hapus_foto.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-md mt-2" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?');"><i class="fas fa-trash"></i></a>
            </div>
        </div>
        <?php
    }
    ?>
    </div> <!-- Tutup baris di sini -->
    <?php
}
?>

    </div>

</body>
</html>