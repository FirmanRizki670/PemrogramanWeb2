<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Percabangan: Pilih Warna Latar Belakang</title>
    <script>
        function changeBackgroundColor() {
            var color = document.getElementById("colorSelect").value;
            var message;

            if (color === "red") {
                document.body.style.backgroundColor = "red";
                message = "Latar belakang diubah menjadi merah.";
            } else if (color === "green") {
                document.body.style.backgroundColor = "green";
                message = "Latar belakang diubah menjadi hijau.";
            } else if (color === "blue") {
                document.body.style.backgroundColor = "blue";
                message = "Latar belakang diubah menjadi biru.";
            } else {
                message = "Pilih warna yang valid.";
            }

            document.getElementById("result").innerHTML = message;
        }

        function resetBackgroundColor() {
            document.body.style.backgroundColor = "white";  // Mengembalikan ke latar belakang putih
            document.getElementById("colorSelect").value = "";  // Mengosongkan pilihan warna
            document.getElementById("result").innerHTML = "Latar belakang kembali ke warna awal.";
        }
    </script>
</head>
<body>
    <h2>Pilih Warna Latar Belakang</h2>
    <select id="colorSelect">
        <option value="">--Pilih warna--</option>
        <option value="red">Merah</option>
        <option value="green">Hijau</option>
        <option value="blue">Biru</option>
    </select>
    <button onclick="changeBackgroundColor()">Ubah Warna</button>
    <button onclick="resetBackgroundColor()">Reset</button>

    <p id="result"></p>
</body>
</html>
