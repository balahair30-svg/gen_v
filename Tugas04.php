<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Nilai Mahasantri</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
            margin: 0;
            padding: 40px 16px;
        }
        .wrapper {
            max-width: 480px;
            margin: 0 auto;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            margin-bottom: 20px;
        }
        h2 {
            margin: 0 0 20px;
            font-size: 20px;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 12px;
        }
        h3 {
            margin: 0 0 16px;
            font-size: 17px;
            color: #111827;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #374151;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            color: #111827;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }
        button {
            width: 100%;
            padding: 11px;
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
            background-color: #2563eb;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 4px;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        td {
            padding: 8px 0;
        }
        td.label {
            color: #6b7280;
            width: 40%;
        }
        td.value {
            font-weight: 600;
            text-align: right;
            color: #111827;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-lulus {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-tidak {
            background-color: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <h2>Form Nilai Mahasantri</h2>
            <form method="post">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="form-group">
                    <label for="mata_kuliah">Mata Kuliah</label>
                    <select id="mata_kuliah" name="mata_kuliah" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <option value="Pengembangan Perangkat Lunak">Pengembangan Perangkat Lunak</option>
                        <option value="Digital Marketing">Digital Marketing</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="nilai">Nilai</label>
                    <input type="number" id="nilai" name="nilai" min="0" max="100" placeholder="0 - 100" required>
                </div>

                <button type="submit">Proses</button>
            </form>
        </div>

        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <?php
                $username   = $_POST['username'];
                $mataKuliah = $_POST['mata_kuliah'];
                $nilai      = (int) $_POST['nilai'];
                $isLulus    = $nilai >= 75;
                $status     = $isLulus ? "Lulus" : "Tidak Lulus";
            ?>
            <div class="card">
                <h3>Hasil Penilaian</h3>
                <table>
                    <tr>
                        <td class="label">Username</td>
                        <td class="value"><?= htmlspecialchars($username) ?></td>
                    </tr>
                    <tr>
                        <td class="label">Mata Kuliah</td>
                        <td class="value"><?= htmlspecialchars($mataKuliah) ?></td>
                    </tr>
                    <tr>
                        <td class="label">Nilai</td>
                        <td class="value"><?= $nilai ?></td>
                    </tr>
                    <tr>
                        <td class="label">Status</td>
                        <td class="value">
                            <span class="badge <?= $isLulus ? 'badge-lulus' : 'badge-tidak' ?>">
                                <?= $status ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
