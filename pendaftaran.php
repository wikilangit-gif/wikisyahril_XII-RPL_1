
<html>
<head>
    <title>Nikolas Saputra KELAS 12</title>
</head>
<?php include 'navigasi.php';?>
<style>/* Reset default margin dan padding */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
    color: #2c3e50;
    padding: 24px;
}

form {
    max-width: 500px;
    margin: 18px auto;
    background-color: #ffffff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}

label, input, select, textarea {
    display: block;
    width: 100%;
    font-size: 16px;
    margin-bottom: 15px;
}

input, select, textarea {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: #fafafa;
}

input:focus, select:focus, textarea:focus {
    border-color: #3498db;
    outline: none;
    background-color: #fff;
}

button {
    background-color: #3498db;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #2980b9;
}</style>
<body>

    <h1>PENDAFTARAN ANIME</h1>

    <form action="" method="POST" enctype="multipart/form-data">
        Nama :<br>
        <input type="text" name="nama_produk" required><br><br>

       karakter:<br>
        <select name="kategori" required>
            <option value="" disabled selected>Pilih Kategori</option>
            <option value="naruto">naruto </option>
            <option value="sasuk">Saseuke</option>
        </select><br><br>
       <label>nama anime:</label>
        <select name="kategori" required>
            <option value="" disabled selected>Pilih Kategori</option>
            <option value="BAN BRIGDSTONE">naruto shipuden </option>
            <option value="BAN DUNLOP">one pick</option>
            <option value="BAN GT">dandandan</option>
          </select><br><br>

        nomer hp:<br>
        <input type="number" name="harga" required><br><br>

        pesan untuk penjual:<br>
        <textarea name="deskripsi" required></textarea><br><br>

        jumlah pemesanan:<br>
        <input type="number" name="stok" required><br><br>

        <button type="submit" name="submit">Tambah Produk</button>
    </form>

</body>
<?php include 'footer.php'?>
</html>