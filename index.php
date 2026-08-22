<?php
/**
 * ============================================================
 *  Thakor Gopi — Frontend Developer | Resume Landing Page
 * ============================================================
 *  Single-file PHP page: content lives in PHP arrays below,
 *  small helper functions render the repeating markup blocks,
 *  and a tiny contact-form handler processes POST submissions.
 * ============================================================
 */

/* ---------- 1. DATA (edit these to update the page) ---------- */

$profile = [
    'name'        => 'Thakor Gopi',
    'first'       => 'Thakor',
    'last'        => 'Gopi',
    'role'        => 'Frontend Developer',
    'tagline'     => 'React & PHP',
    'location'    => 'Ghatlodia, Ahmedabad',
    'email'       => 'thakorgopi1411@gmail.com',
    'linkedin'    => 'https://www.linkedin.com/in/gopi-thakor-79a2b5343',
    'status'      => 'Available for new work',
    'summary'     => 'Motivated, detail-oriented frontend developer with a background in digital marketing. I like turning messy requirements into clean, responsive interfaces — and I read the market as closely as I read the console.',
    'initials'    => 'TG',
];

$stats = [
    ['value' => '3+',  'label' => 'Shipped projects'],
    ['value' => '7.76', 'label' => 'MCA CGPI'],
    ['value' => '6',   'label' => 'Core technologies'],
    ['value' => '3',   'label' => 'Languages spoken'],
];

$skills = [
    ['name' => 'HTML5',       'tag' => 'markup'],
    ['name' => 'CSS3',        'tag' => 'styling'],
    ['name' => 'JavaScript',  'tag' => 'language'],
    ['name' => 'React JS',    'tag' => 'library'],
    ['name' => 'PHP',         'tag' => 'backend'],
    ['name' => 'Laravel',     'tag' => 'framework'],
    ['name' => 'UI / UX',     'tag' => 'design'],
];

$projects = [
    [
        'name'      => 'Online Event Booking System',
        'objective' => 'A dynamic web application that lets users search, view and book event tickets online.',
        'impact'    => 'Improved booking accuracy and convenience for users, and gave organizers an easy admin panel for event management.',
        'stack'     => ['PHP', 'MySQL', 'HTML', 'CSS', 'JavaScript', 'Bootstrap'],
    ],
    [
        'name'      => 'Online Cake Shop',
        'objective' => 'A food-ordering system for a niche market — cakes, donuts and chocolates — with admin order tracking.',
        'impact'    => 'Automated the ordering process, improving customer convenience and cutting manual overhead for bakery owners.',
        'stack'     => ['ASP.NET', 'C#', 'SQL Server', 'HTML', 'CSS'],
    ],
    [
        'name'      => 'Player Finder Platform',
        'objective' => 'A community-driven platform connecting players of various sports and activities within their local area.',
        'impact'    => 'Helped users find teammates for games, tournaments and training — encouraging activity through tech.',
        'stack'     => ['React JS', 'Firebase Firestore', 'JavaScript', 'HTML', 'CSS'],
    ],
];

$education = [
    [
        'degree' => 'Master in Computer Application',
        'school' => 'Ganpat University, Ahmedabad',
        'period' => 'Aug 2023 — Apr 2025',
        'detail' => 'CGPI: 7.76',
    ],
    [
        'degree' => 'Bachelor of Commerce',
        'school' => 'Shree Sahajanand Vanijya Mahavidyalaya, Ahmedabad',
        'period' => 'Jun 2020 — Jun 2023',
        'detail' => 'CGPI: 6.37',
    ],
];

$certifications = [
    'Digital Productivity — Word, Excel, PowerPoint (Aug 2024)',
    'JavaScript — Lets Upgrade (Jan 2025)',
    'Cyber Security — SANS (Jan 2025)',
];

$languages = ['English', 'Gujarati', 'Hindi'];

/* ---------- 2. HELPER FUNCTIONS ---------- */

/** Escape + echo shorthand */
function e($string) {
    echo htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/** Renders one skill pill */
function renderSkill($skill) {
    echo '<li class="skill-pill">';
    echo '<span class="skill-dot"></span>';
    echo '<span class="skill-name">' . htmlspecialchars($skill['name']) . '</span>';
    echo '<span class="skill-tag">' . htmlspecialchars($skill['tag']) . '</span>';
    echo '</li>';
}

/** Renders one project card */
function renderProject($project, $index) {
    $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
    echo '<article class="project-card">';
    echo   '<div class="project-head">';
    echo     '<span class="project-num">' . $num . '</span>';
    echo     '<h3>' . htmlspecialchars($project['name']) . '</h3>';
    echo   '</div>';
    echo   '<p class="project-line"><strong>Objective</strong> — ' . htmlspecialchars($project['objective']) . '</p>';
    echo   '<p class="project-line"><strong>Impact</strong> — ' . htmlspecialchars($project['impact']) . '</p>';
    echo   '<ul class="tech-stack">';
    foreach ($project['stack'] as $tech) {
        echo '<li>' . htmlspecialchars($tech) . '</li>';
    }
    echo   '</ul>';
    echo '</article>';
}

/** Renders one education row */
function renderEducation($edu) {
    echo '<div class="edu-row">';
    echo   '<div class="edu-period">' . htmlspecialchars($edu['period']) . '</div>';
    echo   '<div class="edu-body">';
    echo     '<h4>' . htmlspecialchars($edu['degree']) . '</h4>';
    echo     '<p>' . htmlspecialchars($edu['school']) . '</p>';
    echo     '<span class="edu-detail">' . htmlspecialchars($edu['detail']) . '</span>';
    echo   '</div>';
    echo '</div>';
}

/* ---------- 3. CONTACT FORM HANDLER ---------- */

$formStatus  = null;   // 'success' | 'error' | null
$formErrors  = [];
$formValues  = ['name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {

    $formValues['name']    = trim($_POST['name'] ?? '');
    $formValues['email']   = trim($_POST['email'] ?? '');
    $formValues['message'] = trim($_POST['message'] ?? '');

    if ($formValues['name'] === '') {
        $formErrors[] = 'Please enter your name.';
    }
    if (!filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors[] = 'Please enter a valid email address.';
    }
    if ($formValues['message'] === '') {
        $formErrors[] = 'Please write a short message.';
    }

    if (empty($formErrors)) {
        // In production this would send mail() or hit an API.
        // Kept as a stub here since this environment has no mail server.
        // mail($profile['email'], 'New portfolio message from ' . $formValues['name'], $formValues['message']);
        $formStatus = 'success';
        $formValues = ['name' => '', 'email' => '', 'message' => '']; // reset on success
    } else {
        $formStatus = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php e($profile['name']); ?> — <?php e($profile['role']); ?></title>
<meta name="description" content="<?php e($profile['summary']); ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,600;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --ink:#241f2e;
    --muted:#6b6478;
    --cream:#f7f5fb;
    --panel:#ffffff;
    --purple-deep:#4b2e92;
    --purple-mid:#5b3fa6;
    --purple-bright:#7c5cfa;
    --lavender:#eae5fb;
    --line:#e6e1f2;
    --success:#1f9d55;
    --display:'Fraunces', serif;
    --body:'Plus Jakarta Sans', sans-serif;
    --mono:'JetBrains Mono', monospace;
    --radius-lg:28px;
    --radius-md:18px;
    --radius-sm:10px;
  }

  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    font-family:var(--body);
    color:var(--ink);
    background:var(--cream);
    -webkit-font-smoothing:antialiased;
  }
  img,svg{display:block;max-width:100%;}
  a{color:inherit;text-decoration:none;}
  ul{list-style:none;margin:0;padding:0;}
  h1,h2,h3,h4{margin:0;font-family:var(--display);font-weight:600;}
  p{margin:0;}

  .wrap{max-width:1180px;margin:0 auto;padding:0 32px;}

  /* ---------- ambient background ---------- */
  .bg-decor{
    position:fixed;inset:0;z-index:-1;
    background:
      radial-gradient(680px 480px at 8% -6%, rgba(124,92,250,.35), transparent 60%),
      radial-gradient(520px 420px at 100% 0%, rgba(75,46,146,.22), transparent 55%),
      var(--cream);
  }

  /* ---------- nav ---------- */
  .navbar{
    position:sticky;top:16px;z-index:50;
    max-width:1180px;margin:16px auto 0;padding:10px 14px 10px 22px;
    display:flex;align-items:center;justify-content:space-between;gap:16px;
    background:rgba(255,255,255,.75);
    backdrop-filter:blur(14px);
    border:1px solid var(--line);
    border-radius:999px;
    box-shadow:0 8px 30px rgba(75,46,146,.08);
  }
  .brand{font-family:var(--display);font-size:19px;letter-spacing:.2px;}
  .brand em{font-style:italic;color:var(--purple-mid);}
  .nav-links{display:flex;gap:26px;font-size:14.5px;font-weight:500;color:var(--muted);}
  .nav-links a:hover{color:var(--ink);}
  .btn{
    display:inline-flex;align-items:center;gap:8px;
    padding:11px 20px;border-radius:999px;
    font-weight:600;font-size:14px;white-space:nowrap;
    border:none;cursor:pointer;font-family:var(--body);
  }
  .btn-primary{background:linear-gradient(135deg,var(--purple-mid),var(--purple-deep));color:#fff;box-shadow:0 10px 22px rgba(91,63,166,.32);}
  .btn-primary:hover{filter:brightness(1.06);}
  .btn-ghost{background:transparent;color:var(--purple-mid);border:1px solid var(--line);}
  @media (max-width:860px){ .nav-links{display:none;} }

  /* ---------- eyebrow / terminal-style labels (signature element) ---------- */
  .eyebrow{
    display:inline-flex;align-items:center;gap:10px;
    font-family:var(--mono);font-size:13px;color:var(--purple-mid);
    background:var(--lavender);
    padding:6px 14px 6px 10px;border-radius:8px;
    margin-bottom:18px;
  }
  .eyebrow::before{content:"❯";color:var(--purple-bright);font-weight:700;}

  /* ---------- hero ---------- */
  .hero{padding:96px 0 60px;}
  .hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:56px;align-items:center;}
  .hero h1{font-size:clamp(46px,6.2vw,74px);line-height:1.02;letter-spacing:-.5px;}
  .hero h1 .last{font-style:italic;font-weight:500;color:var(--purple-deep);}
  .role-pill{
    display:inline-flex;align-items:center;gap:12px;
    margin-top:26px;padding:10px 10px 10px 18px;
    background:linear-gradient(135deg,var(--purple-mid),var(--purple-deep));
    color:#fff;border-radius:999px;font-weight:600;font-size:14.5px;
  }
  .role-pill .divider{width:1px;height:16px;background:rgba(255,255,255,.4);}
  .role-pill .sub{font-style:italic;font-weight:400;font-family:var(--display);opacity:.9;}
  .hero-summary{margin-top:26px;font-size:17px;line-height:1.65;color:var(--muted);max-width:520px;}
  .hero-summary strong{color:var(--ink);}
  .hero-links{display:flex;gap:12px;margin-top:28px;flex-wrap:wrap;}
  .pill-link{
    display:inline-flex;align-items:center;gap:8px;
    padding:10px 18px;border-radius:999px;
    background:var(--purple-deep);color:#fff;font-size:14px;font-weight:600;
  }
  .pill-link.outline{background:#fff;color:var(--purple-deep);border:1px solid var(--line);}

  /* ---------- hero card (avatar, no stock photo — monogram identity) ---------- */
  .id-card{
    position:relative;border-radius:var(--radius-lg);
    background:linear-gradient(155deg,var(--purple-mid) 0%,var(--purple-deep) 70%,#2f1c63 100%);
    padding:26px;min-height:420px;
    display:flex;flex-direction:column;justify-content:flex-end;
    overflow:hidden;
    box-shadow:0 24px 60px rgba(75,46,146,.28);
  }
  .id-card::before{
    content:"";position:absolute;inset:0;
    background-image:radial-gradient(rgba(255,255,255,.16) 1.4px, transparent 1.4px);
    background-size:16px 16px;
    -webkit-mask-image:radial-gradient(circle at 75% 25%, black, transparent 60%);
            mask-image:radial-gradient(circle at 75% 25%, black, transparent 60%);
  }
  .status-chip{
    position:absolute;top:20px;left:20px;
    display:inline-flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.92);color:var(--ink);
    padding:9px 16px;border-radius:999px;font-size:13.5px;font-weight:600;
  }
  .status-dot{width:8px;height:8px;border-radius:50%;background:var(--success);box-shadow:0 0 0 4px rgba(31,157,85,.18);}
  .monogram{
    position:relative;z-index:1;
    font-family:var(--display);font-style:italic;font-weight:500;
    font-size:120px;line-height:1;color:rgba(255,255,255,.94);
    margin-bottom:8px;
  }
  .id-card .meta{position:relative;z-index:1;color:rgba(255,255,255,.85);font-size:14px;font-family:var(--mono);}
  .id-card .meta strong{color:#fff;display:block;font-family:var(--body);font-size:16px;margin-bottom:4px;}

  /* ---------- stats ---------- */
  .stats{padding:36px 0 70px;border-top:1px solid var(--line);margin-top:20px;}
  .stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;}
  .stat-value{font-family:var(--display);font-size:40px;color:var(--purple-deep);}
  .stat-label{margin-top:6px;font-size:14px;color:var(--muted);}
  @media (max-width:760px){ .stats-grid{grid-template-columns:repeat(2,1fr);} .hero-grid{grid-template-columns:1fr;} }

  /* ---------- section shell ---------- */
  section{padding:70px 0;}
  .section-head{margin-bottom:44px;max-width:640px;}
  .section-head h2{font-size:clamp(30px,4vw,42px);letter-spacing:-.3px;}
  .section-head h2 em{font-style:italic;color:var(--purple-mid);font-weight:500;}
  .section-head p{margin-top:12px;color:var(--muted);font-size:15.5px;}

  /* ---------- projects ---------- */
  .project-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;}
  .project-card{
    background:var(--panel);border:1px solid var(--line);border-radius:var(--radius-md);
    padding:26px;display:flex;flex-direction:column;gap:14px;
    transition:transform .25s ease, box-shadow .25s ease;
  }
  .project-card:hover{transform:translateY(-4px);box-shadow:0 18px 40px rgba(75,46,146,.12);}
  .project-head{display:flex;align-items:baseline;gap:12px;}
  .project-num{font-family:var(--mono);color:var(--purple-bright);font-size:13px;}
  .project-head h3{font-size:19px;line-height:1.3;}
  .project-line{font-size:14px;line-height:1.55;color:var(--muted);}
  .project-line strong{color:var(--ink);font-weight:700;}
  .tech-stack{display:flex;flex-wrap:wrap;gap:8px;margin-top:auto;padding-top:10px;}
  .tech-stack li{
    font-family:var(--mono);font-size:11.5px;color:var(--purple-deep);
    background:var(--lavender);padding:5px 10px;border-radius:6px;
  }
  @media (max-width:900px){ .project-grid{grid-template-columns:1fr;} }

  /* ---------- skills ---------- */
  .skills-panel{
    background:var(--panel);border:1px solid var(--line);border-radius:var(--radius-lg);
    padding:36px;
  }
  .skill-list{display:grid;grid-template-columns:repeat(2,1fr);gap:14px;}
  .skill-pill{
    display:flex;align-items:center;gap:12px;
    padding:14px 18px;border:1px solid var(--line);border-radius:var(--radius-sm);
    background:var(--cream);
  }
  .skill-dot{width:9px;height:9px;border-radius:50%;background:var(--purple-bright);flex:none;}
  .skill-name{font-weight:600;font-size:15px;flex:1;}
  .skill-tag{font-family:var(--mono);font-size:11px;color:var(--muted);}
  @media (max-width:640px){ .skill-list{grid-template-columns:1fr;} }

  /* ---------- education / certs ---------- */
  .edu-cert-grid{display:grid;grid-template-columns:1.4fr 1fr;gap:40px;}
  .edu-row{display:grid;grid-template-columns:150px 1fr;gap:20px;padding:22px 0;border-top:1px solid var(--line);}
  .edu-row:last-child{border-bottom:1px solid var(--line);}
  .edu-period{font-family:var(--mono);font-size:12.5px;color:var(--purple-mid);padding-top:3px;}
  .edu-body h4{font-size:17px;margin-bottom:4px;}
  .edu-body p{color:var(--muted);font-size:14px;}
  .edu-detail{display:inline-block;margin-top:8px;font-size:12px;font-weight:700;color:var(--purple-deep);background:var(--lavender);padding:4px 10px;border-radius:6px;}

  .side-card{background:var(--panel);border:1px solid var(--line);border-radius:var(--radius-md);padding:26px;}
  .side-card h4{font-size:15px;margin-bottom:16px;font-family:var(--mono);color:var(--purple-mid);}
  .cert-item{font-size:13.5px;color:var(--muted);padding:10px 0;border-top:1px dashed var(--line);}
  .cert-item:first-of-type{border-top:none;}
  .lang-row{display:flex;gap:8px;flex-wrap:wrap;margin-top:16px;}
  .lang-row span{font-size:12.5px;background:var(--lavender);color:var(--purple-deep);padding:6px 12px;border-radius:999px;font-weight:600;}
  @media (max-width:900px){ .edu-cert-grid{grid-template-columns:1fr;} }

  /* ---------- contact ---------- */
  .contact-panel{
    background:linear-gradient(155deg,var(--purple-mid),var(--purple-deep));
    border-radius:var(--radius-lg);padding:48px;color:#fff;
    display:grid;grid-template-columns:1fr 1fr;gap:48px;align-items:start;
  }
  .contact-panel h2{color:#fff;font-size:clamp(28px,3.6vw,36px);}
  .contact-panel .contact-info{color:rgba(255,255,255,.82);margin-top:14px;font-size:15px;line-height:1.7;}
  .contact-info a{text-decoration:underline;text-underline-offset:3px;}
  form{display:flex;flex-direction:column;gap:12px;}
  form input, form textarea{
    width:100%;padding:13px 16px;border-radius:12px;border:1px solid rgba(255,255,255,.25);
    background:rgba(255,255,255,.1);color:#fff;font-family:var(--body);font-size:14.5px;
  }
  form input::placeholder, form textarea::placeholder{color:rgba(255,255,255,.6);}
  form textarea{resize:vertical;min-height:110px;}
  .form-msg{font-size:13.5px;padding:10px 14px;border-radius:10px;margin-bottom:2px;}
  .form-msg.success{background:rgba(255,255,255,.16);}
  .form-msg.error{background:rgba(255,255,255,.16);}
  .form-msg ul{margin:4px 0 0 16px;list-style:disc;}
  .btn-submit{
    margin-top:4px;align-self:flex-start;
    background:#fff;color:var(--purple-deep);font-weight:700;
    padding:12px 24px;border-radius:999px;border:none;cursor:pointer;font-size:14.5px;
  }
  @media (max-width:820px){ .contact-panel{grid-template-columns:1fr;padding:32px;} }

  footer{padding:36px 0 60px;text-align:center;color:var(--muted);font-size:13.5px;}
  footer span{font-family:var(--mono);color:var(--purple-mid);}
</style>
</head>
<body>

<div class="bg-decor"></div>

<nav class="navbar">
  <div class="brand">Thakor <em>Gopi</em></div>
  <div class="nav-links">
    <a href="#home">Home</a>
    <a href="#experience">Experience</a>
    <a href="#skills">Skills</a>
    <a href="#education">Education</a>
    <a href="#contact">Contact</a>
  </div>
  <a class="btn btn-primary" href="Resume.pdf" download>⭳ Download CV</a>
</nav>

<!-- ================= HERO ================= -->
<header class="hero" id="home">
  <div class="wrap hero-grid">
    <div>
      <span class="eyebrow">whoami</span>
      <h1><?php e($profile['first']); ?><br><span class="last"><?php e($profile['last']); ?></span></h1>

      <div class="role-pill">
        <span>● <?php e($profile['role']); ?></span>
        <span class="divider"></span>
        <span class="sub"><?php e($profile['tagline']); ?></span>
      </div>

      <p class="hero-summary"><?php e($profile['summary']); ?></p>

      <div class="hero-links">
        <a class="pill-link" href="mailto:<?php e($profile['email']); ?>">✉ Email me</a>
        <a class="pill-link outline" href="<?php e($profile['linkedin']); ?>" target="_blank" rel="noopener">in LinkedIn</a>
        <a class="pill-link outline" href="#contact">Ghatlodia, Ahmedabad</a>
      </div>
    </div>

    <div class="id-card">
      <span class="status-chip"><span class="status-dot"></span> <?php e($profile['status']); ?></span>
      <div class="monogram"><?php e($profile['initials']); ?></div>
      <div class="meta">
        <strong><?php e($profile['role']); ?></strong>
        react.js · php · laravel
      </div>
    </div>
  </div>
</header>

<!-- ================= STATS ================= -->
<section class="stats">
  <div class="wrap stats-grid">
    <?php foreach ($stats as $stat): ?>
      <div>
        <div class="stat-value"><?php e($stat['value']); ?></div>
        <div class="stat-label"><?php e($stat['label']); ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- ================= EXPERIENCE / PROJECTS ================= -->
<section id="experience">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">ls ./projects</span>
      <h2>Things I've <em>built</em></h2>
      <p>Three projects that took me from coursework to shipped, working software.</p>
    </div>
    <div class="project-grid">
      <?php foreach ($projects as $i => $project) { renderProject($project, $i); } ?>
    </div>
  </div>
</section>

<!-- ================= SKILLS ================= -->
<section id="skills">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">cat skills.json</span>
      <h2>What I <em>work</em> with</h2>
      <p>Comfortable across the stack — from markup and motion to the server that ships it.</p>
    </div>
    <div class="skills-panel">
      <ul class="skill-list">
        <?php foreach ($skills as $skill) { renderSkill($skill); } ?>
      </ul>
    </div>
  </div>
</section>

<!-- ================= EDUCATION + CERTS ================= -->
<section id="education">
  <div class="wrap">
    <div class="section-head">
      <span class="eyebrow">cat education.log</span>
      <h2>Background & <em>credentials</em></h2>
    </div>
    <div class="edu-cert-grid">
      <div>
        <?php foreach ($education as $edu) { renderEducation($edu); } ?>
      </div>
      <div class="side-card">
        <h4># certifications</h4>
        <?php foreach ($certifications as $cert): ?>
          <div class="cert-item"><?php e($cert); ?></div>
        <?php endforeach; ?>
        <h4 style="margin-top:22px;"># languages</h4>
        <div class="lang-row">
          <?php foreach ($languages as $lang): ?>
            <span><?php e($lang); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact">
  <div class="wrap">
    <div class="contact-panel">
      <div>
        <span class="eyebrow" style="background:rgba(255,255,255,.14);color:#fff;">send --message</span>
        <h2>Let's build<br>something together.</h2>
        <div class="contact-info">
          <?php e($profile['email']); ?><br>
          <?php e($profile['location']); ?><br>
          <a href="<?php e($profile['linkedin']); ?>" target="_blank" rel="noopener">linkedin.com/in/gopi-thakor</a>
        </div>
      </div>

      <form method="POST" action="#contact">
        <?php if ($formStatus === 'success'): ?>
          <div class="form-msg success">Thanks — your message has been received. I'll get back to you soon.</div>
        <?php elseif ($formStatus === 'error'): ?>
          <div class="form-msg error">
            Please fix the following:
            <ul>
              <?php foreach ($formErrors as $err) { echo '<li>' . htmlspecialchars($err) . '</li>'; } ?>
            </ul>
          </div>
        <?php endif; ?>

        <input type="text" name="name" placeholder="Your name" value="<?php e($formValues['name']); ?>">
        <input type="email" name="email" placeholder="Your email" value="<?php e($formValues['email']); ?>">
        <textarea name="message" placeholder="What are you building?"><?php e($formValues['message']); ?></textarea>
        <button class="btn-submit" type="submit" name="contact_submit">Send message</button>
      </form>
    </div>
  </div>
</section>

<footer>
  <span>© <?php echo date('Y'); ?> Thakor Gopi</span> — built with PHP, HTML & CSS.
</footer>

</body>
</html>
