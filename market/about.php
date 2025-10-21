<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&display=swap');

body {
    font-family: 'Montserrat', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(to right, #e2e2e2, #c9d6ff);
    transition: background 0.3s, color 0.3s;
}

body.dark-mode {
    background: #1e1e1e;
    color: #f1f1f1;
}

header, footer{
    background-color: #00c6ff;
    color: #fff;
    text-align: center;
    padding: 20px 10px;
}
nav{
    background-color: #00c6ff;
    color: #fff;
    text-align: center;
    padding: 20px 10px;
}
.dark-mode nav{
    background-color: #121212;
    color: #fff;
    text-align: center;
    padding: 20px 10px;
}
.dark-mode header, footer {
    background: #121212;
    color: #fff;
    text-align: center;
    padding: 20px 10px;
}

nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
    gap: 30px;
    flex-wrap: wrap;
}

nav a {
    color: white;
    text-decoration: none;
    font-weight: 600;
    padding: 12px 20px;
    border-radius: 8px;
    font-size: 16px;
    transition: color 0.3s;
}
nav a:hover{
    background-color:rgb(1, 164, 209);
    transition: all 0.3s ease;
}
.dark-mode nav a:hover {
    background-color: #666;
    transition: all 0.3s ease;
}

section {
    max-width: 900px;
    margin: 30px auto;
    padding: 20px;
    background-color: white;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: background-color 0.3s, color 0.3s;
}

body.dark-mode section {
    background-color: #2c2c2c;
    color: #f1f1f1;
}

h2 {
    color: #512da8;
}

body.dark-mode h2 {
    color: #a68eff;
}

.services li {
    background-color: #f4f4f4;
    margin: 8px 0;
    padding: 12px;
    border-left: 5px solid #6c63ff;
    transition: background 0.3s;
}

body.dark-mode .services li {
    background-color: #3a3a3a;
    border-left-color: #a68eff;
}

footer {
    font-size: 14px;
    margin-top: 50px;
}

    </style>
</head>
<body>

    <nav>
        <div class="container">
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php?page=about">About</a></li>
            </ul>
        </div>
    </nav>

    <section class="company-description">
        <h2>Tentang Toko Kami</h2>
        <p>Chilla Food Market adalah toko makanan online yang menghadirkan berbagai pilihan makanan lezat, berkualitas, dan terjamin kebersihannya. Kami berdedikasi untuk menyediakan produk makanan yang tidak hanya menggugah selera, tetapi juga aman dan sehat untuk dikonsumsi oleh seluruh keluarga.
            <br>
        Dengan proses produksi yang higienis dan pengemasan yang rapi, setiap makanan yang kami jual telah melalui standar kebersihan yang tinggi demi menjaga kualitas rasa dan keamanan konsumsi. Mulai dari camilan ringan hingga makanan berat, semua tersedia dengan cita rasa istimewa yang akan memanjakan lidah Anda.
        Chilla Food Market hadir untuk memenuhi kebutuhan kuliner Anda dengan mudah dan praktis melalui sistem pemesanan online yang cepat dan terpercaya. Kami percaya bahwa makanan yang enak tidak hanya berasal dari bahan berkualitas, tetapi juga dari pelayanan yang tulus dan profesional.
        Nikmati pengalaman belanja makanan yang menyenangkan, aman, dan memuaskan hanya di Chilla Food Market — karena kepuasan dan kesehatan pelanggan adalah prioritas utama kami.</p>
    </section>
    <section class="services">
        <h2>Layanan Kami</h2>
        <ul>
            <li>✔️ Pemesanan Makanan Online: Nikmati kemudahan memesan berbagai makanan lezat langsung dari website kami, cepat dan praktis.</li>
            <li>✔️ Pengiriman Cepat & Aman: Makanan dikemas rapi dan dikirim dengan cepat agar tetap segar sampai di tangan Anda.</li>
            <li>Kualitas & Kebersihan Terjamin: Setiap produk diproses secara higienis dan menggunakan bahan-bahan pilihan berkualitas tinggi.</li>
            <li>✔️ Customer Service Ramah: Siap membantu Anda setiap hari dengan pelayanan yang ramah dan responsif.</li>
        <li>✔️ Pre-Order Menu Spesial: Tersedia layanan pre-order untuk menu tertentu atau pesanan dalam jumlah besar.</li>
        </ul>
    </section>
    <section class="contact-info">
        <h2>Kontak Kami</h2>
        <p>Email: fazrihafidz120@gmail.com</p>
        <p>Phone: +62 895326679840</p>
        <p>Address: Villa Laskar Indah 2 Citayam</p>
    </section>
    <footer>
        <p>&copy; Chilla Market Food.</p>
    </footer>
    <script>
    const toggle = document.getElementById('darkToggle');
    const body = document.body;

    if (localStorage.getItem('theme') === 'dark') {
        body.classList.add('dark-mode');
        toggle.checked = true;
    }

    toggle.addEventListener('change', () => {
        if (toggle.checked) {
            body.classList.add('dark-mode');
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.remove('dark-mode');
            localStorage.setItem('theme', 'light');
        }
    });
</script>
</body>
</html>