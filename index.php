<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Beranda';

// Ambil beberapa produk unggulan
$produk = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON p.kategori_id = k.id ORDER BY p.created_at DESC LIMIT 6")->fetchAll();
$kategori = $pdo->query("SELECT * FROM kategori")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<style>
/* =========================================================
   Tema "Frozen Ice" (Modern 3D) — khusus halaman Beranda
   Konsep: kartu produk seperti bongkahan es-kristal mengkilap,
   warna biru es & kuning cerah senada logo A&Y Frozen Food.
   ========================================================= */
@import url('https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

:root {
    --frost-950: #04263d;
    --frost-800: #0a3a5c;
    --frost-700: #0f4d78;
    --frost-600: #1976c2;
    --ice-300: #a9e4ff;
    --ice-100: #dff4ff;
    --ice-50: #f2fbff;
    --yellow-500: #ffd400;
    --yellow-300: #ffe469;
    --red-500: #e6483d;
    --ink-900: #0b1f2b;

    --shadow-card:
        0 1px 0 rgba(255,255,255,.7) inset,
        0 -14px 24px -18px rgba(4,38,61,.3) inset,
        0 10px 20px -8px rgba(4,38,61,.22),
        0 24px 40px -20px rgba(4,38,61,.28);
    --shadow-card-hover:
        0 1px 0 rgba(255,255,255,.7) inset,
        0 -14px 24px -18px rgba(4,38,61,.3) inset,
        0 18px 30px -10px rgba(4,38,61,.3),
        0 34px 60px -18px rgba(4,38,61,.38);
}

body {
    background:
        radial-gradient(circle at 15% 0%, #ffffff 0%, transparent 45%),
        var(--ice-50);
    font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
    color: var(--ink-900);
}
h1, h2, h3, h4, h5, h6 { font-family: 'Baloo 2', 'Segoe UI', sans-serif; letter-spacing: -.01em; }

/* Navbar sedikit dipertegas */
.navbar {
    background: linear-gradient(180deg, var(--frost-800), var(--frost-700)) !important;
    box-shadow: 0 6px 18px -8px rgba(0,0,0,.4), 0 1px 0 rgba(255,255,255,.08) inset;
}
.navbar-brand { font-family: 'Baloo 2', sans-serif; font-weight: 700; letter-spacing: -.02em; }
.nav-link:hover { color: var(--yellow-300) !important; }

/* Tombol tactile 3D */
.btn-brand {
    background: linear-gradient(180deg, var(--frost-600), var(--frost-700));
    color: #fff; border: none; font-weight: 600;
    box-shadow: 0 1px 0 rgba(255,255,255,.25) inset, 0 3px 0 var(--frost-950), 0 8px 16px -6px rgba(4,38,61,.5);
    transform: translateY(0);
    transition: transform .12s ease, box-shadow .12s ease, background .2s ease;
}
.btn-brand:hover {
    background: linear-gradient(180deg, var(--frost-700), var(--frost-800));
    color: #fff; transform: translateY(-2px);
    box-shadow: 0 1px 0 rgba(255,255,255,.25) inset, 0 5px 0 var(--frost-950), 0 14px 22px -8px rgba(4,38,61,.55);
}
.btn-brand:active {
    transform: translateY(1px);
    box-shadow: 0 1px 0 rgba(255,255,255,.2) inset, 0 1px 0 var(--frost-950), 0 4px 10px -6px rgba(4,38,61,.45);
}

/* Hero banner bertekstur & bergradasi dalam */
.hero-banner {
    position: relative; overflow: hidden;
    background-color: var(--frost-800);
    background-image:
        radial-gradient(ellipse at 80% -10%, rgba(255,212,0,.3), rgba(255,212,0,0) 55%),
        repeating-linear-gradient(115deg, rgba(255,255,255,.06) 0px, rgba(255,255,255,.06) 2px, rgba(255,255,255,0) 2px, rgba(255,255,255,0) 22px),
        linear-gradient(160deg, var(--frost-950) 0%, var(--frost-700) 70%);
    color: #fff; border-radius: 20px; padding: 72px 30px;
    margin-bottom: 40px;
    box-shadow: 0 30px 60px -25px rgba(4,38,61,.5), 0 1px 0 rgba(255,255,255,.08) inset;
}
.hero-banner h1 {
    font-family: 'Baloo 2', sans-serif; font-weight: 700; font-size: 3rem;
    text-shadow: 0 2px 0 rgba(0,0,0,.2), 0 12px 30px rgba(0,0,0,.3);
}
.hero-banner .lead { color: var(--ice-100); opacity: .95; }
.hero-banner .btn-light {
    background: linear-gradient(180deg, #fff, var(--yellow-300));
    color: var(--frost-800); border: none; font-weight: 700;
    box-shadow: 0 1px 0 rgba(255,255,255,.8) inset, 0 3px 0 #d1a900, 0 10px 18px -6px rgba(0,0,0,.35);
    transition: transform .12s ease, box-shadow .12s ease;
}
.hero-banner .btn-light:hover {
    transform: translateY(-2px);
    box-shadow: 0 1px 0 rgba(255,255,255,.8) inset, 0 5px 0 #d1a900, 0 16px 24px -8px rgba(0,0,0,.4);
}

/* Label seksi */
.section-label {
    font-family: 'Plus Jakarta Sans', sans-serif; font-size: .78rem; font-weight: 700;
    letter-spacing: .12em; text-transform: uppercase; color: var(--frost-600);
    display: flex; align-items: center; gap: 10px; margin-bottom: 6px;
}
.section-label::after { content: ""; flex: 1; height: 1px; background: linear-gradient(90deg, var(--yellow-500), transparent); }

/* Chip kategori model keping es kuning timbul */
.category-badge {
    background: linear-gradient(180deg, var(--yellow-300), var(--yellow-500));
    color: var(--frost-950) !important; font-weight: 700; font-size: .82rem;
    border-radius: 999px; padding: .5rem 1rem !important;
    box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 3px 0 #c9a600, 0 8px 14px -6px rgba(4,38,61,.35);
    transition: transform .15s ease, box-shadow .15s ease;
    display: inline-block;
}
.category-badge:hover {
    transform: translateY(-3px) rotate(-1deg); color: var(--frost-950) !important;
    box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 5px 0 #c9a600, 0 14px 20px -8px rgba(4,38,61,.4);
}

/* Kartu produk 3D — signature: tilt mengikuti kursor */
.tilt-wrap { perspective: 1000px; height: 100%; }
.product-card {
    position: relative; border: none; border-radius: 16px; overflow: hidden; height: 100%;
    background: #fff;
    box-shadow: var(--shadow-card);
    transform: translateZ(0) rotateX(0) rotateY(0);
    transition: transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s ease;
    transform-style: preserve-3d;
    will-change: transform;
}
.product-card::before {
    content: ""; position: absolute; inset: 0; border-radius: 16px; padding: 1px;
    background: linear-gradient(135deg, var(--ice-300), transparent 30%, transparent 70%, var(--yellow-500));
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor; mask-composite: exclude;
    opacity: 0; transition: opacity .3s ease; pointer-events: none;
}
.product-card:hover { box-shadow: var(--shadow-card-hover); }
.product-card:hover::before { opacity: 1; }
.product-card img { height: 220px; object-fit: cover; width: 100%; background: #eee; transition: transform .5s ease; }
.product-card:hover img { transform: scale(1.06); }
.product-card .card-body { position: relative; z-index: 1; }

.price-tag {
    display: inline-flex; align-items: center; gap: 4px;
    color: var(--frost-800); font-weight: 800; font-family: 'Baloo 2', sans-serif;
    background: linear-gradient(180deg, var(--yellow-300), var(--yellow-500));
    padding: .2rem .6rem; border-radius: 8px;
    box-shadow: 0 1px 0 rgba(255,255,255,.7) inset, 0 2px 0 rgba(201,166,0,.5), 0 6px 10px -4px rgba(4,38,61,.25);
}

.footer-custom {
    background: linear-gradient(180deg, var(--frost-700), var(--frost-950));
    color: #eaf6ff;
}

@media (prefers-reduced-motion: reduce) {
    .product-card, .product-card img, .btn-brand, .category-badge { transition: none !important; }
}
</style>

<div class="hero-banner text-center">
    <img src="<?php echo base_url('assets/img/logo.png'); ?>" alt="A&Y Frozen Food" height="90" class="mb-3" style="border-radius:50%;">
    <h1 class="fw-bold">A&amp;Y Frozen Food</h1>
    <p class="lead mb-0">Aneka Frozen Food Berkualitas — Sosis, Nugget, Seafood Olahan &amp; Kudapan Beku Siap Antar</p>
    <a href="<?php echo base_url('pages/produk_list.php'); ?>" class="btn btn-light mt-4 fw-bold px-4 py-2">Belanja Sekarang</a>
</div>

<div class="section-label">Kategori</div>
<div class="d-flex flex-wrap gap-2 mb-5">
    <?php foreach ($kategori as $kat): ?>
        <a href="<?php echo base_url('pages/produk_list.php?kategori=' . $kat['id']); ?>" class="badge category-badge text-decoration-none">
            <?php echo sanitize($kat['nama_kategori']); ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="section-label">Produk Terbaru</div>
<div class="row g-4 mb-4">
    <?php foreach ($produk as $p): ?>
        <div class="col-md-4 col-lg-2">
            <div class="tilt-wrap">
                <div class="card product-card">
                    <img src="<?php echo base_url('assets/img/' . sanitize($p['gambar'])); ?>" onerror="this.src='https://placehold.co/300x220?text=Produk'" alt="<?php echo sanitize($p['nama_produk']); ?>">
                    <div class="card-body">
                        <h6 class="card-title"><?php echo sanitize($p['nama_produk']); ?></h6>
                        <p class="mb-2"><span class="price-tag"><?php echo formatRupiah($p['harga']); ?></span></p>
                        <a href="<?php echo base_url('pages/produk_detail.php?id=' . $p['id']); ?>" class="btn btn-brand btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<script>
// Efek tilt 3D pada kartu produk — mengikuti posisi kursor, halus & ringan.
(function () {
    var cards = document.querySelectorAll('.product-card');
    var isTouch = window.matchMedia('(hover: none)').matches;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (isTouch || reduceMotion) return;

    cards.forEach(function (card) {
        card.addEventListener('mousemove', function (e) {
            var r = card.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            var rotateY = x * 10;
            var rotateX = y * -10;
            card.style.transform = 'translateY(-6px) rotateX(' + rotateX + 'deg) rotateY(' + rotateY + 'deg)';
        });
        card.addEventListener('mouseleave', function () {
            card.style.transform = '';
        });
    });
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>