/* =========================================================
   VEDA BIO — WordPress Theme JS
   ========================================================= */
'use strict';

(function() {
  // ---- FOOTER YEAR ----
  var fy = document.getElementById('footer-year');
  if (fy) fy.textContent = new Date().getFullYear();

  // ---- THEME TOGGLE ----
  var currentTheme = 'dark';
  var themeBtn = document.getElementById('theme-toggle');
  var navLogo = document.getElementById('nav-logo');
  var footerLogo = document.getElementById('footer-logo');

  function setThemeIcon() {
    if (navLogo) {
      navLogo.style.filter = currentTheme === 'dark' ? 'brightness(0) invert(1)' : 'none';
    }
    if (footerLogo) {
      footerLogo.src = currentTheme === 'dark'
        ? footerLogo.getAttribute('data-dark-src')
        : footerLogo.getAttribute('data-light-src');
    }
  }
  setThemeIcon();

  if (themeBtn) {
    themeBtn.addEventListener('click', function() {
      currentTheme = currentTheme === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', currentTheme);
      setThemeIcon();
    });
  }

  // ---- HEADER SCROLL ----
  var header = document.getElementById('main-header');
  if (header) {
    window.addEventListener('scroll', function() {
      header.classList.toggle('scrolled', window.scrollY > 60);
    }, { passive: true });
  }

  // ---- MOBILE NAV ----
  var hamburger  = document.getElementById('hamburger');
  var mobileNav  = document.getElementById('mobile-nav');
  var overlay    = document.getElementById('mobile-overlay');
  var mobileClose = document.getElementById('mobile-close');

  function openMobileNav() {
    if (hamburger) hamburger.classList.add('active');
    if (mobileNav) mobileNav.classList.add('open');
    if (overlay) overlay.classList.add('open');
    document.body.classList.add('mobile-open');
  }
  function closeMobileNav() {
    if (hamburger) hamburger.classList.remove('active');
    if (mobileNav) mobileNav.classList.remove('open');
    if (overlay) overlay.classList.remove('open');
    document.body.classList.remove('mobile-open');
  }

  if (hamburger)  hamburger.addEventListener('click', openMobileNav);
  if (mobileClose) mobileClose.addEventListener('click', closeMobileNav);
  if (overlay)    overlay.addEventListener('click', closeMobileNav);
  if (mobileNav) {
    mobileNav.querySelectorAll('a').forEach(function(a) {
      a.addEventListener('click', closeMobileNav);
    });
  }

  // ---- ACTIVE SECTION SPY ----
  var allNavLinks = [];
  document.querySelectorAll('.nav-links a[href^="#"], .mobile-nav a[href^="#"]').forEach(function(a) {
    allNavLinks.push(a);
  });

  var sections = document.querySelectorAll('section[id]');
  if (sections.length && allNavLinks.length) {
    sections.forEach(function(s) {
      new IntersectionObserver(function(entries) {
        entries.forEach(function(e) {
          if (e.isIntersecting) {
            allNavLinks.forEach(function(a) {
              a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id);
            });
          }
        });
      }, { threshold: 0.3 }).observe(s);
    });
  }

  // ---- SCROLL REVEAL ----
  var revealObserver = new IntersectionObserver(function(entries) {
    entries.forEach(function(e) {
      if (e.isIntersecting) e.target.classList.add('revealed');
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

  document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale')
    .forEach(function(el) { revealObserver.observe(el); });

  // ---- HERO PARTICLE CANVAS ----
  (function() {
    var canvas = document.getElementById('hero-canvas');
    if (!canvas) return;
    var ctx = canvas.getContext('2d');
    var particles = [];
    var COLORS = ['rgba(0,174,239,', 'rgba(28,117,188,', 'rgba(43,57,144,'];
    var raf;

    function resize() {
      canvas.width  = canvas.offsetWidth;
      canvas.height = canvas.offsetHeight;
    }

    function init() {
      resize();
      particles.length = 0;
      for (var i = 0; i < 80; i++) {
        particles.push({
          x: Math.random() * canvas.width,
          y: Math.random() * canvas.height,
          vx: (Math.random() - 0.5) * 0.3,
          vy: (Math.random() - 0.5) * 0.3,
          r: Math.random() * 2.5 + 0.5,
          a: Math.random() * 0.5 + 0.1,
          c: COLORS[Math.floor(Math.random() * COLORS.length)],
        });
      }
    }

    function draw() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      for (var i = 0; i < particles.length; i++) {
        for (var j = i + 1; j < particles.length; j++) {
          var dx = particles[i].x - particles[j].x;
          var dy = particles[i].y - particles[j].y;
          var d = Math.sqrt(dx * dx + dy * dy);
          if (d < 120) {
            ctx.beginPath();
            ctx.strokeStyle = 'rgba(0,174,239,' + (0.06 * (1 - d / 120)) + ')';
            ctx.lineWidth = 0.5;
            ctx.moveTo(particles[i].x, particles[i].y);
            ctx.lineTo(particles[j].x, particles[j].y);
            ctx.stroke();
          }
        }
      }
      particles.forEach(function(p) {
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = p.c + p.a + ')';
        ctx.fill();
        p.x += p.vx; p.y += p.vy;
        if (p.x < 0) p.x = canvas.width;
        if (p.x > canvas.width) p.x = 0;
        if (p.y < 0) p.y = canvas.height;
        if (p.y > canvas.height) p.y = 0;
      });
      raf = requestAnimationFrame(draw);
    }

    init(); draw();
    window.addEventListener('resize', init, { passive: true });
  })();

  // ---- BIOMARKER BAR ANIMATIONS ----
  var barObs = new IntersectionObserver(function(entries) {
    entries.forEach(function(e) {
      if (e.isIntersecting) {
        e.target.style.width = (e.target.dataset.width || 70) + '%';
        barObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.4 });
  document.querySelectorAll('.biomarker-bar-fill').forEach(function(b) { barObs.observe(b); });

  // ---- STAT COUNTERS ----
  function easeOut(t) { return 1 - Math.pow(1 - t, 3); }

  function runCounter(el) {
    var target   = parseFloat(el.dataset.count);
    var decimals = el.dataset.decimals ? parseInt(el.dataset.decimals) : 0;
    var suffix   = el.dataset.suffix || '';
    var dur = 2000;
    var start = performance.now();
    (function step(now) {
      var p = Math.min((now - start) / dur, 1);
      var v = easeOut(p) * target;
      el.textContent = (decimals ? v.toFixed(decimals) : Math.round(v).toLocaleString()) + suffix;
      if (p < 1) requestAnimationFrame(step);
    })(start);
  }

  var statsSection = document.querySelector('.stats-section');
  var statsDone = false;
  if (statsSection) {
    new IntersectionObserver(function(e) {
      if (e[0].isIntersecting && !statsDone) {
        statsDone = true;
        document.querySelectorAll('[data-count]').forEach(runCounter);
      }
    }, { threshold: 0.4 }).observe(statsSection);
  }

  // ---- BACK TO TOP + PROGRESS RING ----
  var btt   = document.getElementById('back-to-top');
  var ring  = document.querySelector('.progress-ring-circle');
  var CIRCUM = 144.51;

  window.addEventListener('scroll', function() {
    var y    = window.scrollY;
    var docH = document.documentElement.scrollHeight - window.innerHeight;
    if (btt)  btt.classList.toggle('visible', y > 300);
    if (ring) ring.style.strokeDashoffset = CIRCUM - (Math.min(y / Math.max(docH, 1), 1) * CIRCUM);
  }, { passive: true });

  // ---- SMOOTH SCROLL for anchor links ----
  document.querySelectorAll('a[href^="#"]').forEach(function(a) {
    a.addEventListener('click', function(e) {
      var href = a.getAttribute('href');
      if (href === '#') return;
      var t = document.querySelector(href);
      if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
    });
  });

  /* ====================================================
     BIOMARKER QUIZ
     ==================================================== */
  var QUESTIONS = [
    { q: 'What best describes your primary health objective right now?', sub: 'Choose the option that resonates most strongly.', opts: [
      { label: 'Improving energy and eliminating afternoon fatigue', score: 1 },
      { label: 'Optimizing athletic performance and recovery metrics', score: 2 },
      { label: 'Actively reversing biological age and extending healthspan', score: 3 },
      { label: 'Comprehensive longevity protocol with genetic analysis', score: 3 },
    ]},
    { q: 'Have you had a blood panel done in the last 12 months?', sub: 'Understanding your baseline helps us calibrate your starting tier.', opts: [
      { label: 'No — I have never had a biomarker panel', score: 1 },
      { label: 'Standard CBC and metabolic panel only', score: 1 },
      { label: 'Comprehensive panel including hormones and lipid fractionation', score: 2 },
      { label: 'Advanced panel with telomere testing or epigenetic analysis', score: 3 },
    ]},
    { q: 'How would you describe your current supplementation approach?', sub: 'Honesty here sharpens your protocol recommendation.', opts: [
      { label: 'Minimal — basic multivitamin or nothing at all', score: 1 },
      { label: 'Standard — vitamin D, omega-3, magnesium protocol', score: 1 },
      { label: 'Targeted — adaptogens, nootropics, and performance compounds', score: 2 },
      { label: 'Advanced — peptides, NAD+ precursors, and longevity compounds', score: 3 },
    ]},
    { q: 'Which physical performance metric concerns you most?', sub: 'This determines which biomarker panels receive priority weighting.', opts: [
      { label: 'Sleep quality and cognitive clarity', score: 1 },
      { label: 'Muscle recovery and body composition', score: 2 },
      { label: 'Cardiovascular resilience and VO2 max trajectory', score: 2 },
      { label: 'Biological age reversal and cellular longevity metrics', score: 3 },
    ]},
    { q: 'How important is direct clinician oversight in your protocol?', sub: 'This influences which tier provides the appropriate level of expert guidance.', opts: [
      { label: 'I prefer self-directed data access with clear dashboards', score: 1 },
      { label: 'Periodic algorithmic recommendations are sufficient', score: 2 },
      { label: 'I want monthly consultations with a cellular health technician', score: 3 },
      { label: 'Full concierge clinical partnership with dedicated expert access', score: 3 },
    ]},
  ];

  var TIERS = {
    baseline: { label: 'The Baseline Protocol', cls: 'result-tier-baseline', desc: 'Your biology indicates a strong foundation with targeted gaps. The Baseline Protocol initiates your biomarker tracking with 12 core micronutrient calibrations and full telemetry dashboard access.', markers: ['Essential micronutrient array', 'Monthly capillary collection kit', 'Telemetry dashboard access'], metrics: [{ v: '12', l: 'Biomarkers' }, { v: '$160', l: 'Per Month' }, { v: '48h', l: 'Turnaround' }], ctaLabel: 'Initialize Baseline Plan' },
    vanguard: { label: 'The Vanguard Protocol', cls: 'result-tier-vanguard', desc: 'Your data profile aligns with an advanced optimization candidate. The Vanguard Protocol adds hormonal tracking, longevity peptides, and priority lab processing to your full metabolic and lipid analysis.', markers: ['Full metabolic and hormonal panels', 'Cellular longevity peptides', 'Priority lab processing'], metrics: [{ v: '22', l: 'Biomarkers' }, { v: '$290', l: 'Per Month' }, { v: '24h', l: 'Turnaround' }], ctaLabel: 'Initialize Vanguard Plan' },
    sovereign: { label: 'The Sovereign Protocol', cls: 'result-tier-sovereign', desc: 'Your indicators match our elite longevity candidate profile. The Sovereign Protocol delivers total system telemetry, genetic healthspan analysis, premium peptide sequences, and dedicated clinician consultations.', markers: ['Complete cellular aging + genetic analysis', 'Elite peptide and liposomal delivery', 'Dedicated clinician consultations'], metrics: [{ v: '30+', l: 'Biomarkers' }, { v: '$550', l: 'Per Month' }, { v: '12h', l: 'Turnaround' }], ctaLabel: 'Request Sovereign Access' },
  };

  function getTier(score) {
    if (score <= 6)  return TIERS.baseline;
    if (score <= 11) return TIERS.vanguard;
    return TIERS.sovereign;
  }

  (function initQuiz() {
    var progressFill = document.getElementById('quiz-progress-fill');
    var stepLabel    = document.getElementById('quiz-step-label');
    var questionEl   = document.getElementById('quiz-question');
    var subEl        = document.getElementById('quiz-sub');
    var optionsEl    = document.getElementById('quiz-options');
    var backBtn      = document.getElementById('quiz-back');
    var nextBtn      = document.getElementById('quiz-next');
    var quizBody     = document.getElementById('quiz-body');
    var resultEl     = document.getElementById('quiz-result');

    if (!progressFill) return;

    var step = 0, answers = [], selIdx = null;
    var LETTERS = ['A','B','C','D'];

    function renderStep() {
      var q = QUESTIONS[step];
      progressFill.style.width = ((step / QUESTIONS.length) * 100) + '%';
      stepLabel.textContent = 'Question ' + (step + 1) + ' of ' + QUESTIONS.length;
      questionEl.textContent = q.q;
      subEl.textContent = q.sub;

      optionsEl.innerHTML = q.opts.map(function(o, i) {
        return '<button class="quiz-option' + (selIdx === i ? ' selected' : '') + '" data-i="' + i + '" type="button">' +
          '<span class="quiz-option-letter' + (selIdx === i ? ' selected' : '') + '">' + LETTERS[i] + '</span> ' +
          o.label + '</button>';
      }).join('');

      optionsEl.querySelectorAll('.quiz-option').forEach(function(btn) {
        btn.addEventListener('click', function() {
          selIdx = parseInt(btn.dataset.i);
          optionsEl.querySelectorAll('.quiz-option').forEach(function(b, bi) {
            b.classList.toggle('selected', bi === selIdx);
            b.querySelector('.quiz-option-letter').classList.toggle('selected', bi === selIdx);
          });
          nextBtn.disabled = false;
          nextBtn.style.opacity = '1';
        });
      });

      backBtn.disabled = step === 0;
      backBtn.style.opacity = step === 0 ? '0.4' : '1';
      nextBtn.querySelector('span').textContent = step + 1 === QUESTIONS.length ? 'See My Protocol' : 'Next';
      nextBtn.disabled = selIdx === null;
      nextBtn.style.opacity = selIdx === null ? '0.5' : '1';
    }

    function showResult() {
      var total = answers.reduce(function(a, b) { return a + b; }, 0);
      var tier  = getTier(total);
      progressFill.style.width = '100%';
      quizBody.style.display = 'none';
      resultEl.classList.add('show');
      resultEl.innerHTML =
        '<div class="result-tier-badge ' + tier.cls + '">Recommended Protocol</div>' +
        '<h3 class="result-title">' + tier.label + '</h3>' +
        '<p class="result-desc">' + tier.desc + '</p>' +
        '<div class="result-metrics-grid">' +
        tier.metrics.map(function(m) { return '<div class="result-metric"><div class="result-metric-value">' + m.v + '</div><div class="result-metric-label">' + m.l + '</div></div>'; }).join('') +
        '</div>' +
        '<ul class="result-features">' +
        tier.markers.map(function(m) { return '<li><span style="color:#00C896;font-weight:700">&#10003;</span> ' + m + '</li>'; }).join('') +
        '</ul>' +
        '<div class="result-actions">' +
        '<a href="#pricing" class="btn-primary">' + tier.ctaLabel + ' &#8250;</a>' +
        '<button id="quiz-retake" class="btn-secondary" type="button">&#8635; Retake Assessment</button></div>';
      document.getElementById('quiz-retake').addEventListener('click', resetQuiz);
    }

    function resetQuiz() {
      step = 0; answers = []; selIdx = null;
      quizBody.style.display = '';
      resultEl.classList.remove('show');
      resultEl.innerHTML = '';
      renderStep();
    }

    backBtn.addEventListener('click', function() {
      if (step === 0) return;
      answers.pop(); step--; selIdx = null; renderStep();
    });

    nextBtn.addEventListener('click', function() {
      if (selIdx === null) return;
      answers.push(QUESTIONS[step].opts[selIdx].score);
      selIdx = null;
      if (step + 1 >= QUESTIONS.length) {
        showResult();
      } else {
        step++;
        renderStep();
      }
    });

    renderStep();
  })();

  /* ====================================================
     CONTACT FORM AJAX
     ==================================================== */
  (function initForm() {
    var form        = document.getElementById('contact-form');
    var captchaQ    = document.getElementById('captcha-question');
    var captchaAns  = document.getElementById('captcha-answer');
    var captchaRef  = document.getElementById('captcha-refresh');
    var modalOverlay = document.getElementById('modal-overlay');
    var modalIcon    = document.getElementById('modal-icon');
    var modalTitle   = document.getElementById('modal-title');
    var modalBody    = document.getElementById('modal-body');
    var modalClose   = document.getElementById('modal-close');
    var modalBtn     = document.getElementById('modal-btn');
    var submitLabel  = document.getElementById('submit-label');
    var fCap1        = document.getElementById('f-cap1');
    var fCap2        = document.getElementById('f-cap2');

    if (!form) return;

    var cA = 0, cB = 0;

    function newCaptcha() {
      cA = Math.floor(Math.random() * 12) + 1;
      cB = Math.floor(Math.random() * 12) + 1;
      if (captchaQ) captchaQ.textContent = 'Verify: ' + cA + ' + ' + cB + ' = ?';
      if (fCap1) fCap1.value = cA;
      if (fCap2) fCap2.value = cB;
    }
    newCaptcha();

    // AJAX captcha refresh
    if (captchaRef && typeof veda_ajax !== 'undefined') {
      captchaRef.addEventListener('click', function() {
        fetch(veda_ajax.ajax_url + '?action=veda_captcha&nonce=' + veda_ajax.nonce)
          .then(function(r) { return r.json(); })
          .then(function(d) {
            if (d.success) {
              cA = d.data.a; cB = d.data.b;
              if (captchaQ) captchaQ.textContent = 'Verify: ' + cA + ' + ' + cB + ' = ?';
              if (fCap1) fCap1.value = cA;
              if (fCap2) fCap2.value = cB;
            }
          });
      });
    }

    function showModal(type) {
      if (type === 'success') {
        if (modalIcon) { modalIcon.className = 'modal-icon modal-icon-success'; modalIcon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'; }
        if (modalTitle) modalTitle.textContent = 'Intake Form Received';
        if (modalBody) modalBody.textContent = 'Your clinical intake form has been submitted. A Veda Bio intake specialist will review your profile and contact you within one business day to finalize your first collection kit shipment.';
        if (modalBtn) modalBtn.textContent = 'Close';
      } else {
        if (modalIcon) { modalIcon.className = 'modal-icon modal-icon-error'; modalIcon.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'; }
        if (modalTitle) modalTitle.textContent = 'Submission Error';
        if (modalBody) modalBody.textContent = 'An error occurred. Please try again or contact us directly at intake@vedabio.com.';
        if (modalBtn) modalBtn.textContent = 'Try Again';
      }
      if (modalOverlay) modalOverlay.classList.add('show');
    }

    function closeModal() { if (modalOverlay) modalOverlay.classList.remove('show'); }
    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modalBtn)   modalBtn.addEventListener('click', closeModal);
    if (modalOverlay) modalOverlay.addEventListener('click', function(e) { if (e.target === modalOverlay) closeModal(); });

    function setErr(id, msg) {
      var el = document.getElementById(id + '-error');
      if (el) el.textContent = msg;
    }
    function clearErrs() {
      ['name','email','message','captcha'].forEach(function(id) { setErr(id, ''); });
    }

    form.addEventListener('submit', function(e) {
      e.preventDefault();
      clearErrs();

      var name    = form.querySelector('[name="name"]').value.trim();
      var email   = form.querySelector('[name="email"]').value.trim();
      var phone   = form.querySelector('[name="phone"]').value.trim();
      var plan    = form.querySelector('[name="plan"]').value;
      var message = form.querySelector('[name="message"]').value.trim();
      var cap     = parseInt(captchaAns ? captchaAns.value : -1);
      var ok = true;

      if (!name)                                        { setErr('name', 'Name is required'); ok = false; }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email))   { setErr('email', 'Valid email required'); ok = false; }
      if (!message)                                     { setErr('message', 'Message is required'); ok = false; }
      if (isNaN(cap) || cap !== cA + cB)                { setErr('captcha', 'Incorrect answer — try again'); ok = false; }

      if (!ok) return;

      var submitBtn = form.querySelector('[type="submit"]');
      submitBtn.disabled = true;
      if (submitLabel) submitLabel.innerHTML = '<span class="submit-spinner"></span>&nbsp;Submitting...';

      var fd = new FormData();
      fd.append('action', 'veda_submit_contact');
      fd.append('nonce', typeof veda_ajax !== 'undefined' ? veda_ajax.nonce : '');
      fd.append('name', name);
      fd.append('email', email);
      fd.append('phone', phone);
      fd.append('plan', plan);
      fd.append('message', message);
      fd.append('captcha', cap);
      fd.append('cap1', cA);
      fd.append('cap2', cB);

      fetch(typeof veda_ajax !== 'undefined' ? veda_ajax.ajax_url : '', {
        method: 'POST',
        body: fd,
      })
      .then(function(r) { return r.json(); })
      .then(function(d) {
        submitBtn.disabled = false;
        if (submitLabel) submitLabel.textContent = 'Submit Clinical Intake Form';
        if (d.success) {
          form.reset();
          newCaptcha();
          showModal('success');
        } else {
          showModal('error');
        }
      })
      .catch(function() {
        submitBtn.disabled = false;
        if (submitLabel) submitLabel.textContent = 'Submit Clinical Intake Form';
        showModal('error');
      });
    });
  })();

  /* ---- PRICING CTA PROTOCOL SELECTOR ---- */
  document.querySelectorAll('.pricing-cta[data-protocol]').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var proto = this.dataset.protocol;
      var select = document.getElementById('f-protocol');
      if (select && proto) {
        select.value = proto;
      }
    });
  });
})();
