<?php
require_once 'includes/config.php';
$page_title = 'SmartCard TZ - Kadi za Matukio Yako';
include 'includes/header.php';

// Get template stats
$cats = db()->query("SELECT category, COUNT(*) as cnt FROM card_templates WHERE is_active=1 GROUP BY category")->fetchAll();
$total_cards = db()->query("SELECT COUNT(*) FROM cards WHERE status='approved'")->fetchColumn();
?>

<!-- Style za ndani zinazofanana na login -->
<style>
  /* Fonti za kuchora (cursive) */
  @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap');

  body {
    background-color: #f3f4f6;
  }

  .hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #7c3aed 100%);
    color: #fff;
    padding: 5rem 0;
    border-radius: 0 0 3rem 3rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  }

  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    font-size: 3rem;
    color: #fff;
  }
  .hero h1 .text-accent {
    font-family: 'Dancing Script', cursive;
    color: #fcd34d;
    font-weight: 700;
  }
  .hero .lead {
    font-family: 'Dancing Script', cursive;
    font-size: 1.5rem;
    opacity: 0.9;
    color: #e0e7ff;
  }

  .hero-badges span {
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(4px);
    border: 1px solid rgba(255,255,255,0.2);
    padding: 0.4rem 1rem;
    border-radius: 50px;
    font-weight: 500;
    font-size: 0.9rem;
    margin-right: 0.5rem;
    display: inline-block;
    margin-bottom: 0.5rem;
    color: #f1f5f9;
  }

  .btn-accent {
    background: linear-gradient(135deg, #1e3a8a, #7c3aed);
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 50px;
    padding: 0.75rem 2.5rem;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
    transition: all 0.3s ease;
  }
  .btn-accent:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(124, 58, 237, 0.5);
    color: #fff;
    background: linear-gradient(135deg, #1e40af, #8b5cf6);
  }
  .btn-outline-light {
    border: 2px solid rgba(255,255,255,0.6);
    color: #fff;
    border-radius: 50px;
    padding: 0.75rem 2.5rem;
    background: transparent;
    transition: all 0.3s ease;
  }
  .btn-outline-light:hover {
    background: rgba(255,255,255,0.15);
    border-color: #fff;
    color: #fff;
  }

  .template-card {
    border-radius: 1.5rem;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.02);
  }
  .template-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    border-color: #7c3aed;
  }
  .template-card h6 {
    font-family: 'Dancing Script', cursive;
    font-weight: 700;
    font-size: 1.2rem;
    color: #1e3a8a;
  }

  section h2 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    color: #1e3a8a;
  }

  .step-icon {
    background: linear-gradient(135deg, #1e3a8a, #7c3aed);
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
  }

  .cta-section {
    background: linear-gradient(135deg, #0f172a, #1e3a8a, #7c3aed);
    color: #fff;
    border-radius: 3rem 3rem 0 0;
    padding: 4rem 0;
  }
  .cta-section h2 {
    font-family: 'Playfair Display', serif;
    font-weight: 700;
    color: #fff;
  }
  .cta-section .btn-accent {
    background: #fcd34d;
    color: #0f172a;
    box-shadow: 0 8px 25px rgba(252, 211, 77, 0.3);
  }
  .cta-section .btn-accent:hover {
    background: #fbbf24;
    color: #0f172a;
  }

  /* Cursor ya typewriter */
  .typewriter-cursor {
    display: inline-block;
    width: 3px;
    height: 1.2em;
    background-color: #fcd34d;
    margin-left: 4px;
    vertical-align: text-bottom;
    animation: blink 0.8s step-end infinite;
  }
  @keyframes blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0; }
  }

  /* Kwa vichwa vya sehemu */
  .section-title {
    display: inline-block;
  }
  .section-title .typewriter-cursor {
    background-color: #1e3a8a;
  }

  /* Kwa CTA */
  .cta-title .typewriter-cursor {
    background-color: #fcd34d;
  }
</style>

<!-- Hero -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-7">
        <h1 class="mb-3" id="hero-title">
          <span id="hero-text"></span>
          <span class="typewriter-cursor" id="hero-cursor"></span>
        </h1>
        <p class="lead mb-4">Graduation, Harusi, Siku za Kuzaliwa, Anniversary — tengeneza kadi nzuri, wahimu wageni, na ufuatilie majibu yao yote mahali pamoja.</p>
        <div class="hero-badges mb-4">
          <span>🎓 Graduation</span><span>💍 Harusi</span><span>🎂 Birthday</span><span>💫 Anniversary</span><span>🍼 Baby Shower</span>
        </div>
        <?php if (!isLoggedIn()): ?>
          <div class="d-flex gap-3 flex-wrap">
            <a href="register.php" class="btn btn-accent btn-lg px-5">Anza Sasa — Bure</a>
            <a href="login.php" class="btn btn-outline-light btn-lg">Ingia</a>
          </div>
        <?php else: ?>
          <a href="user/create-card.php" class="btn btn-accent btn-lg px-5">+ Tengeneza Kadi Mpya</a>
        <?php endif; ?>
      </div>
      <div class="col-lg-5 d-none d-lg-block text-center mt-4 mt-lg-0">
        <div style="font-size:8rem; line-height:1;">🎴</div>
        <p class="text-accent mt-2 fw-bold" style="font-family:'Dancing Script',cursive; font-size:1.8rem; color:#fcd34d;"><?= number_format($total_cards) ?>+ kadi zimepelekwa</p>
      </div>
    </div>
  </div>
</section>

<!-- Categories -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-2">
      <span class="section-title" id="categories-title">
        <span id="categories-text"></span>
        <span class="typewriter-cursor" id="categories-cursor"></span>
      </span>
    </h2>
    <p class="text-center text-muted mb-5" style="font-family:'Dancing Script',cursive; font-size:1.2rem;">Chagua aina ya tukio lako, tuna templates nzuri kwa kila moja</p>
    <div class="row g-4 justify-content-center">
      <?php
      $all_cats = [
        ['graduation','🎓','Graduation','Siku ya kuhitimu elimu'],
        ['wedding','💍','Harusi','Karibuni sherehe ya ndoa'],
        ['birthday','🎂','Siku ya Kuzaliwa','Sherehekea siku maalum'],
        ['anniversary','💫','Anniversary','Miaka ya upendo'],
        ['baby_shower','🍼','Baby Shower','Karibisha mtoto mpya'],
        ['other','🎴','Nyingine','Matukio mengine'],
      ];
      foreach($all_cats as [$cat, $icon, $label, $desc]):
        $found = array_filter($cats, fn($c) => $c['category'] === $cat);
        $cnt = $found ? array_values($found)[0]['cnt'] : 0;
      ?>
      <div class="col-6 col-md-4 col-lg-2">
        <a href="templates.php?cat=<?= $cat ?>" class="text-decoration-none">
          <div class="card h-100 text-center p-3 template-card">
            <div style="font-size:2.5rem; margin-bottom:8px;"><?= $icon ?></div>
            <h6 class="fw-bold mb-1"><?= $label ?></h6>
            <small class="text-muted"><?= $cnt ?> template<?= $cnt!=1?'s':'' ?></small>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- How it works -->
<section class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-5">
      <span class="section-title" id="how-title">
        <span id="how-text"></span>
        <span class="typewriter-cursor" id="how-cursor"></span>
      </span>
    </h2>
    <div class="row g-4">
      <?php $steps = [
        ['1','fas fa-palette','Chagua Template','Angalia templates zetu nzuri na chagua inayokufaa'],
        ['2','fas fa-edit','Andika Ujumbe','Jaza maelezo ya tukio lako na ujumbe wa moyoni'],
        ['3','fas fa-check-circle','Ipitiwe na Admin','Admin atakagua na kuidhinisha kadi yako haraka'],
        ['4','fas fa-paper-plane','Tuma kwa Wageni','Wageni wako watapata kadi moja kwa moja kwenye akaunti zao'],
      ]; foreach($steps as [$n,$icon,$title,$desc]): ?>
      <div class="col-md-3">
        <div class="text-center p-3">
          <div class="step-icon" style="width:60px; height:60px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:1.4rem; color:#fff;">
            <i class="<?= $icon ?>"></i>
          </div>
          <div class="fw-bold text-accent mb-1" style="color:#7c3aed;">Hatua <?= $n ?></div>
          <h5 class="fw-bold mb-2" style="font-family:'Dancing Script',cursive; font-size:1.3rem;"><?= $title ?></h5>
          <p class="text-muted small"><?= $desc ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<?php if (!isLoggedIn()): ?>
<section class="cta-section">
  <div class="container text-center">
    <h2 class="mb-3 cta-title">
      <span id="cta-text"></span>
      <span class="typewriter-cursor" id="cta-cursor"></span>
    </h2>
    <p class="opacity-75 mb-4" style="font-family:'Dancing Script',cursive; font-size:1.4rem;">Jiandikishe sasa na uanze kutengeneza kadi za kipekee kwa matukio yako</p>
    <a href="register.php" class="btn btn-accent btn-lg px-5">Jiandikishe Bure</a>
  </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

<!-- JavaScript ya Typewriter Effect -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function ya typewriter kwa neno moja moja
    function typeWriter(elementId, cursorId, text, speed = 300, delay = 500) {
        return new Promise((resolve) => {
            const element = document.getElementById(elementId);
            const cursor = document.getElementById(cursorId);
            if (!element) return resolve();
            
            // Gawanya maandishi katika maneno
            const words = text.split(' ');
            let wordIndex = 0;
            let currentText = '';
            
            // Hakikisha kursor iko wazi
            cursor.style.display = 'inline-block';
            
            function addWord() {
                if (wordIndex < words.length) {
                    // Ongeza neno moja
                    if (wordIndex > 0) {
                        currentText += ' ';
                    }
                    currentText += words[wordIndex];
                    element.textContent = currentText;
                    wordIndex++;
                    
                    // Muda wa kuandika neno (kadiri neno linavyokuwa refu)
                    const wordLength = words[wordIndex - 1].length;
                    const typingSpeed = Math.max(100, 400 - wordLength * 10);
                    
                    setTimeout(addWord, typingSpeed);
                } else {
                    // Maandishi yamekamilika - ficha cursor baada ya muda
                    setTimeout(() => {
                        cursor.style.display = 'none';
                        resolve();
                    }, 800);
                }
            }
            
            // Anza baada ya kuchelewa kidogo
            setTimeout(addWord, delay);
        });
    }
    
    // Anza typewriter kwa mlolongo
    async function startTypewriters() {
        // 1. Hero title
        await typeWriter(
            'hero-text', 
            'hero-cursor', 
            'Tengeneza Kadi za Matukio yako kwa Ubunifu',
            280, // speed ya maneno
            600  // delay kabla ya kuanza
        );
        
        // 2. Categories title (baada ya hero)
        await typeWriter(
            'categories-text',
            'categories-cursor',
            'Aina za Kadi',
            200,
            400
        );
        
        // 3. How it works title
        await typeWriter(
            'how-text',
            'how-cursor',
            'Jinsi Inavyofanya Kazi',
            200,
            400
        );
        
        // 4. CTA title (ikiwa ipo)
        const ctaText = document.getElementById('cta-text');
        if (ctaText) {
            await typeWriter(
                'cta-text',
                'cta-cursor',
                'Anza Leo Bila Malipo',
                220,
                500
            );
        }
    }
    
    // Anza mchakato
    startTypewriters();
});
</script>