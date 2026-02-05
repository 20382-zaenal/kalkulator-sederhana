<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        .main{
            display: grid;
            justify-content: center;
            align-items: center;
            height: 10vh;
        }
        h2{
            display: grid;
            justify-content: center;
            align-items: center;
        }
        form {
            display: grid;
            justify-content: center;
            align-items: center;
        }
        .input{
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .php {
            display: grid;
        }

    </style>
    <title>Document</title>
</head>
<body>
    <div class="main">
        <form method="post">
            <h2>Kalkulator</h2>
            <input type="number" name="number1" placeholder="ketik : ">
            <input type="number" name="number2" placeholder="ketik : ">
            <div class="input">
                  <select name="operasi">
                      <option value="#">--tidak ada--</option>
                      <option value="+">tambah</option>
                      <option value="-">kurang</option>
                      <option value="x">kali</option>
                      <option value=":">bagi</option>
                      <option value="2^">kuadrat</option>
                  </select>
            <input type="submit" name="submit">
            </div>
        </form>
        <div class="php">
       <?php 
       if(isset($_POST['submit'])) {
        $a = $_POST['number1'];
        $b = $_POST['number2'];
        $hasil = 0;
        $op = $_POST['operasi'];
        switch($op) {
            case '+':
                if($a == null || $b == null) {
                    echo "ERROR : Nilai Anda salah";
                }
                else {
                  $hasil = $a + $b;
                  echo "<h3>Hasil<b> : $hasil</h3>";
                }
                break;
             case '-':
                if($a == null || $b == null) {
                    echo "ERROR : Nilai Anda salah";
                }
                else {
                  $hasil = $a - $b;
                    echo "<h3>Hasil<b> : $hasil</h3>";
                }
                break;
             case 'x':
                if($a == null || $b == null) {
                    echo "ERROR : Nilai Anda salah";
                }
                else {
                  $hasil = $a * $b;
                    echo "<h3>Hasil<b> : $hasil</h3>";
                }
                break;
             case ':':
                if($a == null || $b == null) {
                    echo "ERROR : Nilai Anda salah";
                }
                else {
                  $hasil = $a / $b;
                    echo "<h3>Hasil<b> : $hasil</h3>";
                }
                break;
             case '2^':
                if($a == null || $b != "") {
                    echo "ERROR : Nilai Anda salah";
                }
                else {
                  $hasil = $a * $a;
                    echo "<h3>Hasil<b> : $hasil</h3>";
                }
                break;
            default:{
                echo "ERROR : Anda Belum Mengisi Nilai!!!";
            }
        }
       }
       ?>
     </div>
    </div>
</body>
</html>