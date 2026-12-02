<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa API Tester (Tanpa AJAX)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 32px; color: #20233a; background: #f8f9fc; }
        h1 { margin-bottom: 6px; }
        p.note { color: #5d647b; margin-top: 0; }
        section { background: #fff; margin-bottom: 24px; padding: 18px 22px; border: 1px solid #dce0ec; border-radius: 10px; max-width: 600px; }
        h2 { margin-top: 0; font-size: 18px; }
        input, button { display: block; width: 100%; max-width: 520px; margin: 8px 0; padding: 9px 12px; box-sizing: border-box; border: 1px solid #cfd4e2; border-radius: 6px; }
        button { background: #6258e8; color: #fff; border: 0; font-weight: bold; cursor: pointer; }
        button:hover { background: #5147d5; }
        .links a { display: inline-block; margin-right: 14px; margin-bottom: 8px; color: #5147d5; font-weight: 600; }
    </style>
</head>
<body>
    <h1>Mahasiswa API Tester</h1>
    <p class="note">Halaman penguji langsung endpoint JSON (tanpa AJAX). Setiap form mengirim HTTP POST tradisional dan browser langsung menampilkan response JSON.</p>

    <section class="links">
        <h2>GET Endpoints</h2>
        <a href="../api/hello.php" target="_blank">GET Hello API</a>
        <a href="../api/mahasiswa/read.php" target="_blank">GET All Mahasiswa</a>
        <a href="../api/mahasiswa/read.php?q=Ikhsan" target="_blank">GET Filter (?q=Ikhsan)</a>
        <a href="../api/mahasiswa/detail.php?id=1" target="_blank">GET Detail ID 1</a>
        <a href="../api/mahasiswa/detail.php?id=999" target="_blank">GET Detail 404 (id=999)</a>
        <a href="../api/mahasiswa/detail.php" target="_blank">GET Detail 400 (tanpa id)</a>
    </section>

    <section>
        <h2>CREATE Mahasiswa (POST /api/mahasiswa/create.php)</h2>
        <form action="../api/mahasiswa/create.php" method="POST">
            <input name="nim" placeholder="NIM (contoh: 230099)" required>
            <input name="nama" placeholder="Nama lengkap" required>
            <input name="program_studi" placeholder="Program studi (contoh: Informatika)" required>
            <input type="email" name="email" placeholder="Email (contoh: mhs@email.com)" required>
            <button type="submit">Create (POST)</button>
        </form>
    </section>

    <section>
        <h2>UPDATE Mahasiswa (POST /api/mahasiswa/update.php)</h2>
        <form action="../api/mahasiswa/update.php" method="POST">
            <input type="number" name="id" placeholder="ID mahasiswa" required>
            <input name="nim" placeholder="NIM baru" required>
            <input name="nama" placeholder="Nama lengkap baru" required>
            <input name="program_studi" placeholder="Program studi baru" required>
            <input type="email" name="email" placeholder="Email baru" required>
            <button type="submit">Update (POST)</button>
        </form>
    </section>

    <section>
        <h2>DELETE Mahasiswa (POST /api/mahasiswa/delete.php)</h2>
        <form action="../api/mahasiswa/delete.php" method="POST">
            <input type="number" name="id" placeholder="ID mahasiswa yang dihapus" required>
            <button type="submit">Delete (POST)</button>
        </form>
    </section>

    <p><a href="../crud_mahasiswa.php">&larr; Kembali ke CRUD Mahasiswa</a></p>
</body>
</html>

