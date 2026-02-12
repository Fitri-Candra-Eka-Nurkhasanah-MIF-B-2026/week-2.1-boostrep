<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .btn-input-form,
    .btn-kembali {
        background-color: #ffd1dc; /* pink pastel */
        border-color: #ffd1dc;
        color: #ff9cd9; /* biar teks tetap kebaca */
    }

    .btn-input-form:hover,
    .btn-kembali:hover {
        background-color: #ffbfd0; /* sedikit lebih gelap saat hover */
        border-color: #ffbfd0;
        color: #f0bbe2;
    }

    /* Paksa container tombol ke tengah */
    .d-flex {
        justify-content: center !important;
        text-align: center;
    }

    /* Supaya tombol tidak terlalu mepet */
    .btn-input-form,
    .btn-kembali {
        min-width: 180px;
    }
</style>


</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Tabel Data Warga </h1>
        
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-pink pastel">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Kota</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>tiger ungger</td>
                    <td>21</td>
                    <td>Jaksel</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>bobby maulana</td>
                    <td>22</td>
                    <td>jember</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>ismail bin mail</td>
                    <td>22</td>
                    <td>Kediri</td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>tok dalang</td>
                    <td>62</td>
                    <td>Semarang</td>
                </tr>
                <tr>
                    <td>5</td>
                    <td>Maruko Chan</td>
                    <td>19</td>
                    <td>Jepara</td>
                </tr>
                <tr>
                    <td>6</td>
                    <td>Jadoo</td>
                    <td>20</td>
                    <td>Probolinggo</td>

                </tr>
                <tr>
    <td>7</td>
    <td>Putri Amelia</td>
    <td>21</td>
    <td>Medan</td>
</tr>
<tr>
    <td>8</td>
    <td>Andi Pratama</td>
    <td>23</td>
    <td>Makassar</td>
</tr>
<tr>
    <td>9</td>
    <td>Lina Marlina</td>
    <td>20</td>
    <td>Palembang</td>
</tr>
<tr>
    <td>10</td>
    <td>Rizky Maulana</td>
    <td>22</td>
    <td>Bekasi</td>
</tr>
<tr>
    <td>11</td>
    <td>Nadia Safitri</td>
    <td>19</td>
    <td>Depok</td>
</tr>
<tr>
    <td>12</td>
    <td>Yoga Saputra</td>
    <td>21</td>
    <td>Tangerang</td>
</tr>
<tr>
    <td>13</td>
    <td>Intan Permata</td>
    <td>20</td>
    <td>Solo</td>
</tr>
<tr>
    <td>14</td>
    <td>Arif Rahman</td>
    <td>24</td>
    <td>Padang</td>
</tr>
<tr>
    <td>15</td>
    <td>Maya Sari</td>
    <td>22</td>
    <td>Balikpapan</td>
</tr>
<tr>
    <td>16</td>
    <td>Ilham Kurniawan</td>
    <td>23</td>
    <td>Pekanbaru</td>
</tr>
<tr>
    <td>17</td>
    <td>Salsa Aulia</td>
    <td>19</td>
    <td>Bogor</td>
</tr>
<tr>
    <td>18</td>
    <td>Dimas Anggara</td>
    <td>21</td>
    <td>Cirebon</td>
</tr>
<tr>
    <td>19</td>
    <td>Fitri Handayani</td>
    <td>20</td>
    <td>Manado</td>
</tr>
<tr>
    <td>20</td>
    <td>Hendra Gunawan</td>
    <td>22</td>
    <td>Banjarmasin</td>
</tr>
<tr>
    <td>21</td>
    <td>Andi Pratama</td>
    <td>20</td>
    <td>Jakarta</td>
</tr>
<tr>
    <td>22</td>
    <td>Salsa Putri</td>
    <td>19</td>
    <td>Bandung</td>
</tr>
<tr>
    <td>23</td>
    <td>Rizky Maulana</td>
    <td>21</td>
    <td>Surabaya</td>
</tr>
<tr>
    <td>24</td>
    <td>Putri Aulia</td>
    <td>20</td>
    <td>Yogyakarta</td>
</tr>
<tr>
    <td>25</td>
    <td>Fajar Nugraha</td>
    <td>22</td>
    <td>Semarang</td>
</tr>
<tr>
    <td>26</td>
    <td>Dinda Maharani</td>
    <td>19</td>
    <td>Medan</td>
</tr>
<tr>
    <td>27</td>
    <td>Bagas Saputra</td>
    <td>21</td>
    <td>Makassar</td>
</tr>
<tr>
    <td>28</td>
    <td>Nabila Rahma</td>
    <td>20</td>
    <td>Palembang</td>
</tr>

            </tbody>
        </table>
  <class="d-flex justify-content-center gap-2 mt-3">
    <a href="Form 2.php" class="btn btn-primary btn-input-form">Input Form</a>
    <a href="Belajar.php" class="btn btn-primary btn-kembali">Sebelumnya</a>
</div>


    </class=>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
