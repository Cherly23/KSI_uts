<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS KSI: Algoritma BlarrBlarr</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --success: #10b981;
            --danger: #ef4444;
            --dark: #1f2937;
            --warning: #f59e0b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-image: url("https://www.amu.apus.edu/images/site/amu/cybersecurity-and-crypto.jpg");
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

        .container {
            background: linear-gradient(135deg, rgba(124, 218, 239, 0.9) 0%, rgba(48, 137, 169, 0.8) 100%);
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            color: var(--dark);
            margin: 0 0 5px 0;
            text-align: center;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .subtitle {
            text-align: center;
            color: #4f535b;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-sizing: border-box;
            background-color: rgba(255, 255, 255, 0.9);
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            transition: all 0.2s;
            color: var(--dark);
        }

        input[type="text"]:focus, input[type="number"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: var(--primary);
            border: none;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 10px;
            font-weight: 600;
            transition: background 0.2s;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .result-container {
            margin-top: 25px;
        }

        .result-box {
            padding: 20px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .enkripsi-style { border-top: 4px solid var(--warning); }
        .dekripsi-style { border-top: 4px solid var(--success); }

        .result-title {
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: block;
        }

        .display-text {
            font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
            font-size: 18px;
            font-weight: 700;
            padding: 12px;
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            margin-top: 6px;
            word-break: break-all;
        }

        .text-muted {
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Kriptografi Kombinasi</h2>
    <div class="subtitle">Tugas UTS Keamanan Sistem Informasi - Reverse Text + Caesar Cipher</div>

    
    <form method="POST" action="">
        <div class="form-group">
            <label for="textInput">Masukkan Text:</label>
            <input type="text" id="textInput" name="textInput" placeholder="Ketik pesan di sini..." required value="<?php echo isset($_POST['textInput']) ? htmlspecialchars($_POST['textInput']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="keyInput">Nilai Pergeseran Caesar (Kunci Angka):</label>
            <input type="number" id="keyInput" name="keyInput" min="1" max="25" required value="<?php echo isset($_POST['keyInput']) ? htmlspecialchars($_POST['keyInput']) : '2'; ?>">
        </div>

        <button type="submit" name="proses" class="btn-submit">
             Proses Enkripsi & Dekripsi
        </button>
    </form>

   <?php
// Core 1: Fungsi Caesar Substitusi (Hanya menggeser huruf)
function Caesar($text, $shift) {
    $result = "";
    $shift = $shift % 26; 
    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        if (ctype_upper($char)) {
            $result .= chr((ord($char) - 65 + $shift + 26) % 26 + 65);
        } elseif (ctype_lower($char)) {
            $result .= chr((ord($char) - 97 + $shift + 26) % 26 + 97);
        } else {
            $result .= $char; // Spasi dan simbol dilewatkan apa adanya
        }
    }
    return $result;
}

// Prosedur Utama Enkripsi (MURNI REVERSE + CAESAR)
function enkripsi($plaintext, $key) {
    $step1 = strrev($plaintext);        // 1. Teks dibalik
    $ciphertext = Caesar($step1, $key); // 2. Digeser maju sebanyak key
    return $ciphertext;
}

// Prosedur Utama Dekripsi (MURNI CAESAR MUNDUR + REVERSE)
function dekripsi($ciphertext, $key) {
    $step1 = Caesar($ciphertext, -$key); // 1. Digeser mundur sebanyak key
    $plaintext = strrev($step1);                 // 2. Dibalik kembali ke normal
    return $plaintext;
}

if (isset($_POST['proses'])) {
    $originalText = $_POST['textInput'];
    $key = (int)$_POST['keyInput'];
    
    // Eksekusi Berantai Otomatis
    $cipherResult = enkripsi($originalText, $key);
    $plainResult  = dekripsi($cipherResult, $key);
    
    echo '<div class="result-container">';
        // Box Ciphertext
        echo '<div class="result-box enkripsi-style">';
        echo '  <span class="result-title" ">HASIL ENKRIPSI</span>';
        echo '  <span class="text-muted">Hasil Akhir (Reverse -> Caesar):</span>';
        echo '  <div class="display-text">' . htmlspecialchars($cipherResult) . '</div>';
        echo '</div>';

        // Box Plaintext Kembali
        echo '<div class="result-box dekripsi-style">';
        echo '  <span class="result-title" >HASIL DEKRIPSI</span>';
        echo '  <span class="text-muted">Hasil Pengembalian (Caesar Mundur -> Reverse):</span>';
        echo '  <div class="display-text" >' . htmlspecialchars($plainResult) . '</div>';
        echo '</div>';
    echo '</div>';
}
?>
</div>

</body>
</html>