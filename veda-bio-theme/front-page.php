<?php
/**
 * Front Page — Full Landing Page
 */
get_header();
$badge    = veda_front_field('hero_badge', 'Precision Longevity Protocol — Now Enrolling');
$headline = veda_front_field('hero_headline', 'Stop guessing your <span class="gradient-text">biochemistry.</span> Quantify your longevity.');
$sub      = veda_front_field('hero_sub', 'Veda Bio replaces generic supplementation with continuous biomarker tracking. Access at-home blood telemetry paired with custom synthesized daily nutrient and peptide regimens adjusted monthly to your exact cellular data.');
$btn1     = veda_front_field('hero_btn1', 'Initiate Your Baseline Assessment');
$btn2     = veda_front_field('hero_btn2', 'Review the Clinical Telemetry');
$m1v      = veda_front_field('metric_1_val', '30');
$m1l      = veda_front_field('metric_1_label', 'Biomarkers tracked');
$m2v      = veda_front_field('metric_2_val', '48h');
$m2l      = veda_front_field('metric_2_label', 'Lab processing time');
$m3v      = veda_front_field('metric_3_val', '99.4%');
$m3l      = veda_front_field('metric_3_label', 'Bioavailability rate');
$prob_lbl = veda_front_field('problem_label', 'The Core Problem');
$prob_h   = veda_front_field('problem_heading', 'Most people are supplementing <span class="gradient-text">without any data.</span>');
$soln_t   = veda_front_field('solution_title', 'Algorithmic optimization.');
$how_lbl  = veda_front_field('how_label', 'The Monthly Optimization Cycle');
$how_h    = veda_front_field('how_heading', 'From your bloodstream to your <span class="gradient-text">morning regimen.</span>');
$feat_lbl = veda_front_field('features_label', 'Biomarker Intelligence');
$feat_h   = veda_front_field('features_heading', 'Thirty data points. <span class="gradient-text">One precise protocol.</span>');
$quiz_lbl = veda_front_field('quiz_label', 'Personalized Protocol Finder');
$quiz_h   = veda_front_field('quiz_heading', 'Discover your <span class="gradient-text">optimal protocol</span> in 5 questions.');
$stat_h   = veda_front_field('stats_header', 'Verified clinical outcomes');
$sci_lbl  = veda_front_field('science_label', 'Laboratory Standards');
$sci_h    = veda_front_field('science_heading', 'The biological markers of <span class="gradient-text">human performance.</span>');
$pill_lbl = veda_front_field('pillars_label', 'Brand Philosophy');
$pill_h   = veda_front_field('pillars_heading', 'The four pillars of the <span class="gradient-text">Veda Bio standard.</span>');
$price_lbl= veda_front_field('pricing_label', 'Subscription Tiers');
$price_h  = veda_front_field('pricing_heading', 'Select your <span class="gradient-text">optimization level.</span>');
$test_lbl = veda_front_field('testimonials_label', 'Verified Outcomes');
$test_h   = veda_front_field('testimonials_heading', 'Measurable results. <span class="gradient-text">Documented in data.</span>');
$cont_lbl = veda_front_field('contact_label', 'Clinical Intake');
$cont_h   = veda_front_field('contact_heading', 'Begin your <span class="gradient-text">precision protocol.</span>');
$cont_sub = veda_front_field('contact_sub', 'Complete the intake form below to initiate your biomarker assessment. A Veda Bio intake specialist will reach out within one business day.');
?>

<!-- ═══════════════ HERO ═══════════════ -->
<div class="scan-zone">
<section id="hero" class="hero-section">
  <div class="scan-line" aria-hidden="true"></div>
  <div class="hero-canvas" aria-hidden="true">
    <div class="hero-mesh"></div>
    <canvas id="hero-canvas"></canvas>
  </div>
  <div class="hero-content">
    <div class="hero-text-column">
      <div class="hero-badge"><div class="hero-badge-dot"></div><?php echo esc_html($badge); ?></div>
      <h1 class="hero-headline"><?php echo $headline; ?></h1>
      <p class="hero-subheadline"><?php echo esc_html($sub); ?></p>
      <div class="hero-actions">
        <a href="#pricing" class="btn-primary"><?php echo esc_html($btn1); ?> <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></a>
        <a href="#how-it-works" class="btn-secondary"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg> <?php echo esc_html($btn2); ?></a>
      </div>
      <div class="hero-metrics">
        <div class="hero-metric-item"><span class="hero-metric-value gradient-text"><?php echo esc_html($m1v); ?></span><span class="hero-metric-label"><?php echo esc_html($m1l); ?></span></div>
        <div class="hero-metric-item"><span class="hero-metric-value gradient-text"><?php echo esc_html($m2v); ?></span><span class="hero-metric-label"><?php echo esc_html($m2l); ?></span></div>
        <div class="hero-metric-item"><span class="hero-metric-value gradient-text"><?php echo esc_html($m3v); ?></span><span class="hero-metric-label"><?php echo esc_html($m3l); ?></span></div>
      </div>
    </div>
    <div class="hero-visual-column" aria-hidden="true">
      <div class="biomarker-sphere"></div>
      <div class="orbit-ring orbit-1"></div>
      <div class="orbit-ring orbit-2"></div>
      <div class="orbit-ring orbit-3"></div>
      <div class="float-card float-card-1"><div class="float-card-label">Cortisol Level</div><div class="float-card-value">14.2 &micro;g/dL</div><div class="float-card-sub">Optimal range confirmed</div></div>
      <div class="float-card float-card-2"><div class="float-card-label">Biological Age</div><div class="float-card-value"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#00C896" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>&minus;7.3 Years</div><div class="float-card-sub">vs. chronological age</div></div>
      <div class="float-card float-card-3"><div class="float-card-label">hs-CRP Inflammation</div><div class="float-card-value"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>0.4 mg/L</div><div class="float-card-sub">Low risk threshold</div></div>
      <?php for ($i = 0; $i < 8; $i++) {
        $particles = array(
          array(5, 12, 8, 6, 3.5, 1.2, 25, -18),
          array(4, 22, 20, 8, 0.4, -20, 15),
          array(6, 32, 32, 7, 0.8, 30, -22),
          array(3, 42, 5, 9, 1.2, -15, 20),
          array(5, 60, 18, 5.5, 1.6, 20, -12),
          array(4, 72, 30, 8.5, 2, -25, 10),
          array(6, 15, 44, 6.5, 0.6, 18, 25),
          array(3, 80, 10, 7.5, 1, -10, -20),
        );
        $p = $particles[$i];
        echo '<div class="particle" style="width:' . $p[0] . 'px;height:' . $p[0] . 'px;top:' . $p[1] . '%;left:' . $p[2] . '%;--duration:' . $p[3] . 's;--delay:' . $p[4] . 's;--dx:' . $p[5] . 'px;--dy:' . $p[6] . 'px;"></div>';
      } ?>
    </div>
  </div>
  <div class="scroll-indicator" aria-hidden="true">
    <span class="scroll-indicator-text">Scroll</span>
    <div class="scroll-mouse"><div class="scroll-dot"></div></div>
  </div>
</section>

<!-- ═══════════════ PROBLEM / SOLUTION ═══════════════ -->
<section id="about" class="section-wrapper problem-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:56px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg><?php echo esc_html($prob_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;max-width:640px;margin:0 auto;line-height:1.2;"><?php echo $prob_h; ?></h2>
    </div>
    <div class="ps-grid">
      <div class="ps-card ps-card-problem reveal-left">
        <div class="ps-icon ps-icon-problem"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
        <h3 class="ps-title" style="color:#EF4444;">The flaw of linear nutrition.</h3>
        <p>Traditional vitamin protocols rely on population averages and static recommendations. Taking generic supplements without real-time blood data is inefficient and potentially toxic. Your cellular environment shifts constantly based on stress, sleep cycles, and metabolic demands, meaning your nutritional intake must adapt accordingly.</p>
        <ul class="ps-list"><li><span class="ps-x">&#215;</span> Generic one-size-fits-all formulations</li><li><span class="ps-x">&#215;</span> No biomarker verification of efficacy</li><li><span class="ps-x">&#215;</span> Static dosing despite dynamic biology</li><li><span class="ps-x">&#215;</span> Low bioavailability synthetic compounds</li></ul>
      </div>
      <div class="ps-card ps-card-solution reveal-right">
        <div class="ps-icon ps-icon-solution"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00AEEF" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg></div>
        <h3 class="ps-title" style="color:#00AEEF;"><?php echo esc_html($soln_t); ?></h3>
        <p>Veda Bio views human biology as a dynamic engineering system. By measuring thirty distinct biomarkers every thirty days, our platform maps your internal trajectory. We continuously adjust your exact dosages of high-availability nutrients and specific peptides, eliminating deficiencies before they manifest as physical decline.</p>
        <ul class="ps-list"><li><span class="ps-check">&#10003;</span> Thirty biomarkers measured monthly</li><li><span class="ps-check">&#10003;</span> Custom-synthesized nutrient and peptide packs</li><li><span class="ps-check">&#10003;</span> Medical-grade liposomal bioavailability</li><li><span class="ps-check">&#10003;</span> Continuous recalibration every 30 days</li></ul>
      </div>
    </div>
  </div>
</section>
</div><!-- /scan-zone -->

<!-- ═══════════════ HOW IT WORKS ═══════════════ -->
<section id="how-it-works" class="section-wrapper process-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg><?php echo esc_html($how_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $how_h; ?></h2>
      <p style="max-width:560px;margin:0 auto;color:var(--color-text-secondary);font-size:1rem;line-height:1.7;">A closed-loop system that continuously reads your biology and responds with clinically formulated precision. Every month. Without guesswork.</p>
    </div>
    <div style="position:relative;">
      <div class="process-connector" aria-hidden="true"></div>
      <div class="process-grid">
        <div class="process-card reveal delay-100">
          <div class="process-number">01</div>
          <div class="process-icon"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
          <h3 class="process-title">Cellular Telemetry</h3>
          <p class="process-body">Complete a simple, pain-free capillary blood collection from home using our specialized vacuum-extraction device. Secure the sample in our cold-chain transport sleeve and return it to our federally certified laboratory.</p>
          <div class="process-detail"><div class="process-detail-dot"></div>Results in 48 hours</div>
        </div>
        <div class="process-card reveal delay-200">
          <div class="process-number">02</div>
          <div class="process-icon"><svg viewBox="0 0 24 24"><path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/></svg></div>
          <h3 class="process-title">Dosage Formulation</h3>
          <p class="process-body">Our analytical engine processes your metabolic, hormonal, and lipid panels. We cross-reference your raw data against optimal healthspan metrics to synthesize your custom daily sachet pack.</p>
          <div class="process-detail"><div class="process-detail-dot"></div>30 biomarkers analyzed</div>
        </div>
        <div class="process-card reveal delay-300">
          <div class="process-number">03</div>
          <div class="process-icon"><svg viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg></div>
          <h3 class="process-title">Systemic Calibration</h3>
          <p class="process-body">Receive your personalized monthly nutrient and peptide array within forty-eight hours of lab processing. Your previous month's deficiencies are directly corrected, bringing your body back into perfect physiological balance.</p>
          <div class="process-detail"><div class="process-detail-dot"></div>Delivered to your door</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════ BIOMARKERS ═══════════════ -->
<section id="features" class="section-wrapper features-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg><?php echo esc_html($feat_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $feat_h; ?></h2>
      <p style="max-width:560px;margin:0 auto;color:var(--color-text-secondary);line-height:1.7;">We do not look for disease. We look for optimization. Every biomarker we track is selected for its direct relationship to biological aging and physical performance, not standard clinical thresholds.</p>
    </div>
    <div class="features-grid">
      <?php $features = array(
        array('Cardiovascular Panel', 'Complete lipid fractionation including LDL particle size, ApoB, Lp(a), and hsCRP to map your arterial health trajectory.', '<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>'),
        array('Cognitive & Neurological', 'BDNF, homocysteine, and B-vitamin status tracking to preserve neural plasticity and protect long-term cognitive function.', '<circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/>'),
        array('Metabolic Efficiency', 'Fasting insulin, HbA1c, and HOMA-IR analysis revealing your glucose regulation and metabolic flexibility before symptoms appear.', '<path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/>'),
        array('Immune Optimization', 'Vitamin D (25-OH), zinc, selenium, and ferritin profiling to maintain a calibrated immune defense without overactivation.', '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>'),
        array('Hormonal Architecture', 'Full panel including testosterone, DHEA-S, cortisol rhythm, and thyroid function to maintain peak endocrine balance.', '<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>'),
        array('Cellular Aging Markers', 'Telomere status proxies and methylation markers to quantify your rate of biological aging and intervene at the cellular level.', '<path d="M2 16.1A5 5 0 0 1 5.9 20M2 12.05A9 9 0 0 1 9.95 20M2 8V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-6"/><line x1="2" y1="20" x2="2.01" y2="20"/>'),
        array('Mitochondrial Function', 'Coenzyme Q10, NAD+ precursors, and oxidative stress markers to assess and enhance your cellular energy production systems.', '<rect x="1" y="6" width="22" height="13" rx="2" ry="2"/><line x1="23" y1="13" x2="1" y2="13"/>'),
        array('Recovery Optimization', 'Magnesium, melatonin precursors, and cortisol-to-DHEA ratios indexed to improve sleep architecture and physiological restoration.', '<path d="M17 18a5 5 0 0 0-10 0"/><line x1="12" y1="9" x2="12" y2="2"/><line x1="4.22" y1="10.22" x2="5.64" y2="11.64"/><line x1="1" y1="18" x2="3" y2="18"/><line x1="21" y1="18" x2="23" y2="18"/><line x1="18.36" y1="11.64" x2="19.78" y2="10.22"/>'),
        array('Inflammation Mapping', 'IL-6, TNF-alpha, and oxidized LDL tracking to detect and suppress subclinical inflammatory cascades before they accelerate aging.', '<circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>'),
      );
      $delays = array('delay-100', 'delay-200', 'delay-300', 'delay-100', 'delay-200', 'delay-300', 'delay-100', 'delay-200', 'delay-300');
      foreach ($features as $i => $f) { ?>
        <div class="feature-card reveal <?php echo $delays[$i]; ?>">
          <div class="feature-icon-wrap"><svg viewBox="0 0 24 24"><?php echo $f[2]; ?></svg></div>
          <h3 class="feature-title"><?php echo esc_html($f[0]); ?></h3>
          <p class="feature-body"><?php echo esc_html($f[1]); ?></p>
        </div>
      <?php } ?>
    </div>
    <div class="reveal" style="text-align:center;margin-top:48px;">
      <a href="#pricing" class="btn-secondary">View full biomarker list in each protocol</a>
    </div>
  </div>
</section>

<!-- ═══════════════ QUIZ ═══════════════ -->
<section id="quiz" class="section-wrapper quiz-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:48px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><?php echo esc_html($quiz_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $quiz_h; ?></h2>
      <p style="max-width:520px;margin:0 auto;color:var(--color-text-secondary);font-size:1rem;line-height:1.7;">Answer five targeted questions about your health profile. Our algorithm maps your responses to the Veda Bio protocol calibrated for your biology.</p>
    </div>
    <div class="quiz-container reveal">
      <div class="quiz-card" id="quiz-card">
        <div class="quiz-progress-bar"><div class="quiz-progress-fill" id="quiz-progress-fill"></div></div>
        <div id="quiz-body">
          <div class="quiz-step-label" id="quiz-step-label">Question 1 of 5</div>
          <h3 class="quiz-question" id="quiz-question"></h3>
          <p class="quiz-sub" id="quiz-sub"></p>
          <div class="quiz-options" id="quiz-options"></div>
          <div class="quiz-nav">
            <button id="quiz-back" class="btn-secondary" type="button" style="opacity:0.4;" disabled><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg> Back</button>
            <button id="quiz-next" class="btn-primary" type="button" style="opacity:0.5;" disabled><span>Next</span> <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg></button>
          </div>
        </div>
        <div class="quiz-result" id="quiz-result"></div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════ STATS ═══════════════ -->
<section id="stats" class="stats-section">
  <div class="stats-ripple" aria-hidden="true"></div>
  <div class="container">
    <div class="stats-header reveal"><p><?php echo esc_html($stat_h); ?></p></div>
    <div class="stats-grid">
      <div class="stat-item reveal delay-100"><span class="stat-number" data-count="30" data-suffix="+">30+</span><span class="stat-label">Biomarkers tracked monthly</span></div>
      <div class="stat-item reveal delay-200"><span class="stat-number" data-count="4800" data-suffix="+">4800+</span><span class="stat-label">Active subscribers optimized</span></div>
      <div class="stat-item reveal delay-300"><span class="stat-number" data-count="99.4" data-decimals="1" data-suffix="%">99.4%</span><span class="stat-label">Lab accuracy certification</span></div>
      <div class="stat-item reveal delay-400"><span class="stat-number" data-count="7.3" data-decimals="1" data-suffix=" yrs">7.3 yrs</span><span class="stat-label">Average biological age reduction</span></div>
    </div>
  </div>
</section>

<!-- ═══════════════ SCIENCE ═══════════════ -->
<section id="science" class="section-wrapper science-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><path d="M4.5 3h15M6 3v16a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V3"/><path d="M9 9h1m3 0h1"/><path d="M9 13h1m3 0h1"/></svg><?php echo esc_html($sci_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $sci_h; ?></h2>
      <p style="max-width:600px;margin:0 auto;color:var(--color-text-secondary);line-height:1.7;">We do not look for disease; we look for optimization. Our laboratory isolation protocols evaluate the exact drivers of cellular aging, mitochondrial function, and systemic inflammation.</p>
    </div>
    <div class="science-grid">
      <div class="science-visual reveal-left">
        <div class="biomarker-panel">
          <div class="panel-header"><div class="panel-dots"><div class="panel-dot"></div><div class="panel-dot"></div><div class="panel-dot"></div></div><div class="panel-title">VEDA BIO &mdash; MONTHLY TELEMETRY REPORT</div><div class="panel-live">LIVE</div></div>
          <?php $biomarkers = array(
            array('hsCRP (Inflammation)', 'optimal', 88, '0.4 mg/L'),
            array('Fasting Insulin', 'good', 82, '5.2 &micro;IU/mL'),
            array('ApoB Particles', 'good', 68, '68 mg/dL'),
            array('Free Testosterone', 'good', 62, '18.4 pg/mL'),
            array('Oxidized LDL', 'warning', 44, '51 U/L'),
            array('Vitamin D (25-OH)', 'good', 58, '38 ng/mL'),
            array('CoQ10 (Energy)', 'optimal', 78, '0.72 &micro;g/mL'),
            array('DHEA-Sulfate', 'good', 65, '224 &micro;g/dL'),
          );
          $statuses = array('optimal' => 'status-optimal', 'good' => 'status-optimize', 'warning' => 'status-elevated');
          foreach ($biomarkers as $b) { ?>
            <div class="biomarker-row">
              <span class="biomarker-name"><?php echo $b[0]; ?></span>
              <div class="biomarker-bar-wrap"><div class="biomarker-bar-fill <?php echo $b[1]; ?>" data-width="<?php echo $b[2]; ?>"></div></div>
              <span class="biomarker-status <?php echo $statuses[$b[1]]; ?>"><?php echo $b[1]; ?></span>
              <span class="biomarker-value"><?php echo $b[3]; ?></span>
            </div>
          <?php } ?>
          <div class="panel-footer"><span class="panel-footer-text">Next recalibration: 22 days</span><span class="panel-footer-action">Formula updated &rarr;</span></div>
        </div>
      </div>
      <div class="science-content reveal-right">
        <?php $pillars = array(
          array('Objective verification, not subjective marketing.', 'We never formulate based on how you feel. We formulate exclusively based on what your blood data proves, every single month.'),
          array('Dynamic adaptation over static dosing.', 'A single supplement protocol cannot serve your body for a year. We rewrite your formula every thirty days as your biology shifts.'),
          array('Pharmaceutical-grade synthesis.', 'Our manufacturing facilities operate under strict medical production regulations, ensuring absolute freedom from contamination and dosing error.'),
          array('Complete telemetry privacy.', 'Your genetic and biomarker profiles are fully anonymized and protected using medical-grade data security protocols. Your data never leaves your control.'),
        );
        foreach ($pillars as $i => $p) { ?>
          <div class="science-pillar"><span class="pillar-number">0<?php echo $i + 1; ?></span><div class="pillar-content"><h4><?php echo esc_html($p[0]); ?></h4><p><?php echo esc_html($p[1]); ?></p></div></div>
        <?php } ?>
        <div style="margin-top:8px;"><a href="#contact" class="btn-secondary"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg> View Clinical Whitepapers</a></div>
      </div>
    </div>
    <div class="reveal bioavail-callout">
      <h3>Clinical purity without stabilization compromises.</h3>
      <p>Standard retail supplements utilize cheap synthetic binders and chemical fillers that degrade inside the digestive tract, resulting in a microscopic absorption rate. Veda Bio utilizes medical-grade, highly bio-available raw compounds enclosed in specialized lipid membranes.</p>
      <div class="bioavail-stats"><div><div class="bioavail-stat-val">99.4%</div><div class="bioavail-stat-label">Bioavailability rate</div></div><div><div class="bioavail-stat-val">USP</div><div class="bioavail-stat-label">Pharmaceutical grade</div></div><div><div class="bioavail-stat-val">CLIA</div><div class="bioavail-stat-label">Certified laboratory</div></div></div>
    </div>
  </div>
</section>

<!-- ═══════════════ PILLARS ═══════════════ -->
<section id="mission" class="section-wrapper pillars-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg><?php echo esc_html($pill_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $pill_h; ?></h2>
      <p style="max-width:600px;margin:0 auto;color:var(--color-text-secondary);line-height:1.7;">These are not aspirational values. They are operational constraints built into every laboratory protocol, every formulation, and every customer interaction.</p>
    </div>
    <div class="pillars-grid">
      <?php $pillar_cards = array(
        array('01', 'Objective Verification', 'We never formulate based on how you feel. We formulate exclusively based on what your blood data proves. No placebo effect. No marketing claims. Measurable results only.', '<circle cx="12" cy="12" r="10"/><line x1="22" y1="12" x2="18" y2="12"/><line x1="6" y1="12" x2="2" y2="12"/><line x1="12" y1="6" x2="12" y2="2"/><line x1="12" y1="22" x2="12" y2="18"/>'),
        array('02', 'Dynamic Adaptation', 'A single supplement protocol cannot serve your body for a year. We rewrite your formula every thirty days as your biology shifts, eliminating deficiencies before they compound.', '<polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/>'),
        array('03', 'Pharmaceutical-Grade Synthesis', 'Our manufacturing facilities operate under strict medical production rules. Every compound is produced to pharmaceutical purity standards, ensuring absolute freedom from contamination.', '<circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/>'),
        array('04', 'Complete Telemetry Privacy', 'Your genetic and biomarker profiles are fully anonymized and protected using medical-grade data security protocols. Your molecular data belongs to you — not advertisers, not insurers.', '<rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>'),
      );
      $pdelays = array('delay-100', 'delay-200', 'delay-300', 'delay-400');
      foreach ($pillar_cards as $i => $pc) { ?>
        <div class="pillar-card reveal <?php echo $pdelays[$i]; ?>">
          <div class="pillar-num"><?php echo $pc[0]; ?></div>
          <div class="pillar-card-inner">
            <h3><div class="pillar-icon"><svg viewBox="0 0 24 24"><?php echo $pc[3]; ?></svg></div><?php echo esc_html($pc[1]); ?></h3>
            <p><?php echo esc_html($pc[2]); ?></p>
          </div>
        </div>
      <?php } ?>
    </div>
    <div class="mission-grid reveal">
      <div class="mission-card mission-card-dark"><span class="section-label label-light" style="color:rgba(0,174,239,0.8);"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>Our Mission</span><p>To transition humanity from reactive crisis-management healthcare to continuous molecular optimization. We believe that physical decline is a treatable condition that can be managed through data collection and personalized biochemical calibration.</p></div>
      <div class="mission-card mission-card-light"><span class="section-label"><svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>Our Vision</span><p>To build the world's most comprehensive infrastructure for healthspan extension. We envision a future where individuals possess absolute clarity regarding their cellular health, allowing them to eliminate aging blind spots and maintain peak performance across every decade of life.</p></div>
    </div>
  </div>
</section>

<!-- ═══════════════ PRICING ═══════════════ -->
<section id="pricing" class="section-wrapper pricing-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg><?php echo esc_html($price_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $price_h; ?></h2>
      <p style="max-width:560px;margin:0 auto;color:var(--color-text-secondary);line-height:1.7;">Every tier includes the foundational Veda Bio closed-loop system. You choose the depth of biomarker coverage and the level of clinical support.</p>
    </div>
    <div class="pricing-grid">
      <div class="pricing-card reveal delay-100">
        <div class="pricing-plan-name">The Baseline Protocol</div>
        <div class="pricing-price"><span class="pricing-currency">$</span><span class="pricing-amount">160</span><span class="pricing-period">/ month</span></div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features"><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Monthly capillary biomarker collection kit</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Full laboratory processing (12 core markers)</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Base calibration array of twelve essential bio-available micronutrients</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Veda Bio telemetry tracking dashboard</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Email support within 48 hours</li></ul>
        <a href="#contact" class="btn-secondary pricing-cta" data-protocol="baseline">Initialize Baseline Plan</a>
        <p class="pricing-note">Cancel anytime. No long-term contracts.</p>
      </div>
      <div class="pricing-card pricing-card-featured reveal delay-200">
        <div class="pricing-featured-badge">Most Selected Protocol</div>
        <div style="padding-top:40px;">
          <div class="pricing-plan-name">The Vanguard Protocol</div>
          <div class="pricing-price"><span class="pricing-currency">$</span><span class="pricing-amount">290</span><span class="pricing-period">/ month</span></div>
          <div class="pricing-divider"></div>
          <ul class="pricing-features"><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Comprehensive biomarker isolation (22 markers)</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Full metabolic, hormonal, and lipid panel tracking</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Advanced calibration array with cellular longevity peptides</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Priority laboratory processing</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Telemetry dashboard with trend analysis</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Monthly formulation report</li></ul>
          <a href="#contact" class="btn-primary pricing-cta" data-protocol="vanguard"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> Initialize Vanguard Plan</a>
          <p class="pricing-note">Cancel anytime. No long-term contracts.</p>
        </div>
      </div>
      <div class="pricing-card reveal delay-300">
        <div class="pricing-plan-name">The Sovereign Protocol</div>
        <div class="pricing-price"><span class="pricing-currency">$</span><span class="pricing-amount">550</span><span class="pricing-period">/ month</span></div>
        <div class="pricing-divider"></div>
        <ul class="pricing-features"><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Total system telemetry (30+ markers)</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Cellular aging markers and genetic healthspan analysis</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Elite calibration array with premium peptide sequences</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Custom liposomal delivery modifiers</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Dedicated cellular health technician consultations</li><li class="pricing-feature"><span class="pricing-feature-check">&#10003;</span>Priority 12-hour lab processing</li></ul>
        <a href="#contact" class="btn-secondary pricing-cta" data-protocol="sovereign">Request Sovereign Access</a>
        <p class="pricing-note">Cancel anytime. No long-term contracts.</p>
      </div>
    </div>
    <div class="pricing-faq reveal">
      <div class="faq-item"><h4>Is there a setup fee?</h4><p>No. Your first collection kit is included in month one at no additional charge.</p></div>
      <div class="faq-item"><h4>Can I upgrade my plan?</h4><p>Yes. You can move between protocols at any time. Upgrades take effect the following monthly cycle.</p></div>
      <div class="faq-item"><h4>How is shipping handled?</h4><p>All kits ship via temperature-controlled courier. Return postage is pre-paid and included in every order.</p></div>
    </div>
  </div>
</section>

<!-- ═══════════════ TESTIMONIALS ═══════════════ -->
<section id="testimonials" class="section-wrapper testimonials-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:64px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg><?php echo esc_html($test_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $test_h; ?></h2>
      <p style="max-width:520px;margin:0 auto;color:var(--color-text-secondary);line-height:1.7;">These are not anecdotal wellness stories. These are outcome reports from subscribers who track their cellular changes monthly.</p>
    </div>
    <div class="testimonials-track">
      <?php $testimonials = array(
        array('Marcus T.', 'CTO, Series B Startup &dash; San Francisco', 'After three months on the Vanguard Protocol, my oxidized LDL dropped 38 percent and my biological age marker moved two full years younger. This is the only supplementation approach I have trusted with actual data. Mindblowing!', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face'),
        array('Dr. Sarah K.', 'Functional Medicine Physician &dash; New York', 'I had been supplementing for six years based on gut feeling. My first Veda Bio panel revealed I was chronically deficient in magnesium and had subclinical inflammation I never knew about. Six months later both are resolved.', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face'),
        array('James R.', 'Biological Age Coach &dash; London', 'My previous supplement regimen cost more than the Vanguard Protocol and delivered zero verifiable results. In my first quarter I corrected a borderline HbA1c and normalized my cortisol rhythm completely. Keep doing this good work.', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face'),
      );
      $tdelays = array('delay-100', 'delay-200', 'delay-300');
      foreach ($testimonials as $i => $t) { ?>
        <div class="testimonial-card reveal <?php echo $tdelays[$i]; ?>">
          <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
          <div class="testimonial-quote">&ldquo;</div>
          <p class="testimonial-text"><?php echo esc_html($t[2]); ?></p>
          <div class="testimonial-author">
            <img src="<?php echo esc_url($t[3]); ?>" alt="<?php echo esc_attr($t[0]); ?>" width="44" height="44" class="testimonial-avatar" loading="lazy" />
            <div><div class="testimonial-name"><?php echo $t[0]; ?></div><div class="testimonial-role"><?php echo $t[1]; ?></div></div>
          </div>
        </div>
      <?php } ?>
    </div>
    <div class="trust-strip reveal">
      <span class="trust-label">Regulatory &amp; Compliance Standards</span>
      <div class="trust-certs"><span class="trust-cert">CLIA-Certified Laboratory</span><span class="trust-cert">ISO 13485:2016</span><span class="trust-cert">HIPAA Compliant</span><span class="trust-cert">USP Pharmaceutical Grade</span><span class="trust-cert">GMP Certified Manufacturing</span></div>
    </div>
  </div>
</section>

<!-- ═══════════════ CONTACT ═══════════════ -->
<section id="contact" class="section-wrapper contact-section">
  <div class="container">
    <div class="reveal" style="text-align:center;margin-bottom:48px;">
      <span class="section-label"><svg viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><?php echo esc_html($cont_lbl); ?></span>
      <h2 style="font-size:clamp(1.75rem,3.5vw,2.75rem);font-weight:700;line-height:1.2;margin-bottom:16px;"><?php echo $cont_h; ?></h2>
      <p style="max-width:560px;margin:0 auto;color:var(--color-text-secondary);line-height:1.7;"><?php echo esc_html($cont_sub); ?></p>
    </div>
    <div class="contact-grid">
      <div class="contact-info reveal-left">
        <div class="contact-intro"><h3>Clinical intake team</h3><p>Ready to begin your Veda Bio protocol? Complete the intake form and a specialist will reach out within one business day to schedule your first collection kit shipment.</p></div>
        <div class="contact-quiz-cta"><h4>Not sure which tier fits?</h4><p>Take our 5-question Protocol Finder to see which optimization level aligns with your current biomarker needs and long-term healthspan goals.</p><a href="#quiz" class="btn-primary" style="font-size:.8rem;padding:10px 20px;">Take the Protocol Quiz</a></div>
        <div class="contact-info-item"><div class="contact-info-icon"><svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></div><div><div class="contact-info-label">Correspondence</div><div class="contact-info-value">Veda Bio</div></div></div>
      </div>
      <div class="contact-form reveal-right reveal" id="contact-form-wrap">
        <form class="contact-form" id="contact-form" method="post" action="#">
          <input type="hidden" id="f-cap1" name="cap1" value="" />
          <input type="hidden" id="f-cap2" name="cap2" value="" />
          <div class="form-row">
            <div class="form-group"><label class="form-label" for="f-name">Full Name *</label><input type="text" name="name" id="f-name" class="form-input" placeholder="Dr. Jane Smith" required /><div class="form-error" id="name-error"></div></div>
            <div class="form-group"><label class="form-label" for="f-email">Email Address *</label><input type="email" name="email" id="f-email" class="form-input" placeholder="jane@example.com" required /><div class="form-error" id="email-error"></div></div>
          </div>
          <div class="form-group"><label class="form-label" for="f-phone">Phone (optional)</label><input type="tel" name="phone" id="f-phone" class="form-input" placeholder="+1 (555) 123-4567" /></div>
          <div class="form-group"><label class="form-label" for="f-protocol">Interest Protocol</label><select name="plan" id="f-protocol" class="form-input"><option value="">Select a protocol</option><option value="NeedHelp">Need Help to Choose</option><option value="baseline">The Baseline Protocol ($160/mo)</option><option value="vanguard">The Vanguard Protocol ($290/mo)</option><option value="sovereign">The Sovereign Protocol ($550/mo)</option></select></div>
          <div class="form-group"><label class="form-label" for="f-message">Message *</label><textarea name="message" id="f-message" class="form-input" placeholder="Tell us about your health optimization goals and any relevant clinical history..." required></textarea><div class="form-error" id="message-error"></div></div>
          <div class="form-group">
            <div class="captcha-box">
              <span class="captcha-question" id="captcha-question"></span>
              <input type="text" name="captcha" id="captcha-answer" class="captcha-input" placeholder="?" autocomplete="off" />
              <button type="button" id="captcha-refresh" class="btn-secondary" style="padding:6px 12px;font-size:.75rem;" aria-label="New captcha question">&#8635;</button>
            </div>
            <div class="form-error" id="captcha-error"></div>
          </div>
          <button type="submit" class="btn-primary" style="width:100%;justify-content:center;"><span id="submit-label">Submit Clinical Intake Form</span></button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
