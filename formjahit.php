<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Pembelian Jahit Baju</title>

<style>
/* ===== RESET & BACKGROUND ===== */
body {
    margin: 0;
    min-height: 100vh;
    font-family: Arial, sans-serif;
    background-image: url('backgroundjahit.jpg');
    background-size: cover;
    background-position: center;
}

body::before {
    content: "";
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: -1;
}

/* ===== CARD GLASS ===== */
.card {
    width: 400px;
    margin: 80px auto;
    padding: 25px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.35);
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    animation: fadeUp 0.8s ease;
}

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #111;
}

/* ===== FORM ===== */
label {
    display: block;
    margin-top: 10px;
    font-weight: 600;
}

input, select {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border-radius: 6px;
    border: none;
    outline: none;
}

button {
    width: 100%;
    margin-top: 20px;
    padding: 10px;
    background: #4f46e5;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}

button:hover {
    background: #4338ca;
}

/* ===== LOADING ===== */
.loading {
    display: none;
    margin-top: 12px;
    text-align: center;
    font-size: 14px;
    color: white;
}

.spinner {
    width: 18px;
    height: 18px;
    border: 3px solid rgba(255,255,255,0.4);
    border-top: 3px solid white;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    display: inline-block;
    margin-right: 6px;
}

@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>
</head>

<body>

<div class="card">
    <h2>Jahit Baju</h2>

    <form action="submitjahit.php" method="post">
        <label>Nama Pelanggan</label>
        <input type="text" name="namapelanggan" required>

        <label>Nama Baju</label>
        <input type="text" name="namabaju" required>

        <label>Jumlah</label>
        <input type="number" name="jumlah" required>

        <label>Jenis Bahan</label>
        <select name="jenisbahan" required>
            <option value="">-- Pilih Jenis Bahan --</option>
            <option value="Katun">Katun</option>
            <option value="Satin">Satin</option>
            <option value="Denim">Denim</option>
            <option value="Sutra">Sutra</option>
        </select>

        <label>Ukuran (Size)</label>
        <select name="size" required>
            <option value="">-- Pilih Ukuran --</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
            <option value="XXL">XXL</option>
        git config --global user.email "you@example.com"</select>


        <button type="submit" id="submitBtn">Proses Pesanan</button>

        <div class="loading" id="loading">
            <span class="spinner"></span> Memproses pesanan...
        </div>
    </form>
</div>

<script>
const form = document.querySelector("form");
const btn = document.getElementById("submitBtn");
const loading = document.getElementById("loading");

form.addEventListener("submit", function() {
    btn.disabled = true;
    btn.innerText = "Memproses...";
    loading.style.display = "block";
});
</script>

</body>
</html>
