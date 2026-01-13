<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Portofolio | indria nurputri pratiwi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #faf2f8ff, #f8acddff, #f373beff);
            color: #ffffffff;
        }

        header {
            padding: 30px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 24px;
            color: #ffffffff;
        }

        nav a {
            color: rgba(253, 249, 252, 1);
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffffffff;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 80px 60px;
        }

        .hero-text {
            max-width: 600px;
        }

        .hero-text h2 {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .hero-text span {
            color: #ffffffff;
        }

        .hero-text p {
            margin-top: 15px;
            line-height: 1.7;
            color: #ffffffff;
        }

        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: rgba(247, 145, 214, 1);
            color: #f1eff1ff;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background: #f093dcff;
        }

        .hero-img {
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: #f093dcff;
            overflow: hidden;
        }

        .hero-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        section {
            padding: 60px;
        }

        section h3 {
            font-size: 28px;
            margin-bottom: 20px;
            color: #f2eef3ff;
        }

        .card {
            background: rgba(248, 90, 201, 0.99);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 15px;
        }

        footer {
            text-align: center;
            padding: 20px;
            background: rgba(255, 9, 173, 1);
            margin-top: 40px;
            font-size: 14px;
            color: #ece7ecb2;
        }

        @media (max-width: 768px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-img {
                margin-top: 30px;
            }
            
        }
    </style>
</head>
<body>

<header>
    <h1>indria</h1>
    <nav>
        <a href="#about">Tentang</a>
        <a href="#experience">Pengalaman</a>
        <a href="#contact">Kontak</a>
    </nav>
</header>

<div class="hero">
    <div class="hero-text">
        <h2>Halo, Saya <span>indria nurputri pratiwi</span></h2>
        <p>
            Mahasiswa S1 Universitas Djuanda, lulusan SMA pgri cicurug.
            Memiliki minat di bidang teknologi, web design, dan pengolahan data.
        </p>
        <a href="#contact" class="btn">Hubungi Saya</a>
    </div>

    <div class="hero-img">
        <!-- Ganti foto.jpg dengan foto kamu -->
        <img src="img/indri.jpg.jpeg" alt="Foto indria">
    </div>
</div>

<section id="about">
    <h3>Tentang Saya</h3>
    <div class="card">
        Saya adalah pribadi yang bertanggung jawab, mudah belajar hal baru,
        dan terbiasa bekerja secara tim dan saya memiliki pemaham kuat tentang stuktur data , algoritma, dan siklus hidup perkembangan perangkat lunak . saya siap berkontribusi dalam teknis untuk menciptakan produk digital yang inovatif dan efisien.
    </div>
</section>

<section id="experience">
    <h3>Pengalaman</h3>
    <div class="card">📌 Memasukan Data</div>
    <div class="card">📌 Manggung Di Acara Resmi</div>
    <div class="card">📌 Waiters</div>
</section>

<section id="skills">
    <h3>Technical Skills</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
        
        <div class="card">
            <h4>🎨 Frontend</h4>
            <p>Fokus pada antarmuka pengguna (UI) dan responsivitas.</p>
            <ul style="margin-top: 10px; padding-left: 20px;">
                <li>HTML5 & CSS3 Development</li>
                <li>Responsive Design (Mobile Friendly)</li>
                <li>Basic JavaScript Interactivity</li>
            </ul>
        </div>

        <div class="card">
            <h4>⚙️ Backend</h4>
            <p>Fokus pada logika server, keamanan, dan pengolahan data.</p>
            <ul style="margin-top: 10px; padding-left: 20px;">
                <li>Struktur Data & Algoritma</li>
                <li>Siklus Hidup Perangkat Lunak (SDLC)</li>
                <li>Database Management (Conceptual)</li>
            </ul>
        </div>
    </div>
</section>

<section id="contact-form">
    <h3>Kirim Pesan (Backend Integration)</h3>
    <div class="card">
        <form action="https://formspree.io/f/indrianurputrip@gmail.com" method="POST">
            <div style="margin-bottom: 15px;">
                <label>Nama Anda:</label><br>
                <input type="text" name="name" style="width: 100%; padding: 10px; border-radius: 8px; border: none; margin-top: 5px;" required>
            </div>
            <div style="margin-bottom: 15px;">
                <label>Email Anda:</label><br>
                <input type="email" name="email" style="width: 100%; padding: 10px; border-radius: 8px; border: none; margin-top: 5px;" required>
            </div>
            <div style="margin-bottom: 15px;">
                <label>Pesan:</label><br>
                <textarea name="message" style="width: 100%; padding: 10px; border-radius: 8px; border: none; margin-top: 5px; height: 100px;" required></textarea>
            </div>
            <button type="submit" class="btn" style="border: none; cursor: pointer; width: 100%;">Kirim Pesan ke Server</button>
        </form>
    </div>
</section>

</body>
</html>
