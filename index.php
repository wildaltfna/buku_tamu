<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Form Buku Tamu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<main>
  <h1>Buku Tamu</h1>
  <form action="proses.php" method="post">
    <div>
      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" required>
    </div>

    <div>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" required>
    </div>

    <div>
      <label for="pesan">Pesan</label>
      <textarea id="pesan" name="pesan" rows="5" required></textarea>
    </div>

    <button type="submit">Kirim Pesan</button>
  </form>
</main>
</body>
</html>