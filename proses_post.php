
<?php
    $nama = htmlspecialchars($_POST['nama']);
    $nim = htmlspecialchars($_POST['nim']);
    $alamat = htmlspecialchars($_POST['alamat']);
    $password = htmlspecialchars($_POST['password']);
    $prodi = htmlspecialchars($_POST['prodi']);
    $gender = htmlspecialchars($_POST['gender']);
    $hobi = htmlspecialchars($_POST['hobi']);

?>
    Nama : <?php echo $nama; ?><br>
    NIM : <?php echo $nim; ?><br>
    Alamat : <?php echo $alamat; ?><br>
    Password : <?php echo $password; ?><br>
    Program Studi : <?php echo $prodi; ?><br>
    Gender : <?php echo $gender; ?><br>
    Hobi : <?php echo $hobi; ?>
