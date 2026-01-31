<!DOCTYPE html>
<html>
<head>
    <title>Form Input Data Pemain</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2>Input Data Pemain</h2>
        
        <form action="proses.php" method="POST">
            <!-- Nama Pemain -->
            <div class="form-group">
                <label for="nama">Nama Pemain:</label>
                <input type="text" class="form-control" name="nama" required>
            </div>
            
            <!-- Posisi Pemain -->
            <div class="form-group">
                <label for="posisi">Posisi:</label>
                <select class="form-control" name="posisi" required>
                    <option value="">-- Pilih Posisi --</option>
                    <option value="Kiper">Kiper</option>
                    <option value="Bek">Bek</option>
                    <option value="Gelandang">Gelandang</option>
                    <option value="Penyerang">Penyerang</option>
                </select>
            </div>
            
            <!-- Nomor Punggung -->
            <div class="form-group">
                <label for="no_punggung">Nomor Punggung:</label>
                <input type="number" class="form-control" name="no_punggung" min="1" max="99" required>
            </div>

            <!-- Tinggi Badan -->
            <div class="form-group">
                <label for="tinggi_badan">Tinggi Badan (cm):</label>
                <input type="number" class="form-control" name="tinggi_badan" required>
            </div>

            <!-- Berat Badan -->
            <div class="form-group">
                <label for="berat_badan">Berat Badan (kg):</label>
                <input type="number" class="form-control" name="berat_badan" required>
            </div>

            <!-- Angkatan -->
            <div class="form-group">
                <label for="angkatan">Angkatan:</label>
                <input type="number" class="form-control" name="angkatan" required>
            </div>

            <!-- Gol -->
            <div class="form-group">
                <label for="gol">Jumlah Gol:</label>
                <input type="number" class="form-control" name="gol" required>
            </div>

            <!-- Assist -->
            <div class="form-group">
                <label for="assist">Jumlah Assist:</label>
                <input type="number" class="form-control" name="assist" required>
            </div>

            <!-- Status -->
            <div class="form-group">
                <label for="status">Status:</label>
                <select class="form-control" name="status" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="aktif">Aktif</option>
                    <option value="cedera">Cedera</option>
                    <option value="cuti">Cuti</option>
                </select>
            </div>
            
            <!-- Tombol -->
            <button type="submit" class="btn btn-primary" name="simpan">Simpan Data</button>
            <a href="tampil-pemain.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>