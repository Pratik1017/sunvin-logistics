/* ═══════════════════════════════════════════════════════════════════════
   AGC XPRESS — Premium Enterprise Logistics Platform JS
   ═══════════════════════════════════════════════════════════════════════ */

document.addEventListener('alpine:init', () => {
  // Placeholder for Alpine component registration.
});

window.addEventListener('DOMContentLoaded', () => {

  /* ─── Scroll Progress Bar ─── */
  const progressBar = document.createElement('div');
  progressBar.classList.add('scroll-progress');
  progressBar.style.width = '0%';
  document.body.prepend(progressBar);
  window.addEventListener('scroll', () => {
    const scrollTop = document.documentElement.scrollTop || document.body.scrollTop;
    const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
    const progress = scrollHeight > 0 ? (scrollTop / scrollHeight) * 100 : 0;
    progressBar.style.width = progress + '%';
  }, { passive: true });

  /* ─── Reveal on Scroll ─── */
  const revealElements = document.querySelectorAll('.reveal');
  if (revealElements.length) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
        }
      });
    }, {
      threshold: 0.12,
      rootMargin: '0px 0px -40px 0px',
    });

    revealElements.forEach((el, i) => {
      el.style.setProperty('--delay', String(i % 8));
      el.classList.add('stagger');
      observer.observe(el);
    });
  }

  /* ─── Tilt Effect ─── */
  const tiltElements = document.querySelectorAll('[data-tilt]');
  tiltElements.forEach((el) => {
    el.addEventListener('mousemove', (event) => {
      const rect = el.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width;
      const y = (event.clientY - rect.top) / rect.height;
      const rotateX = (0.5 - y) * 6;
      const rotateY = (x - 0.5) * 8;
      el.style.transform = `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
    });

    el.addEventListener('mouseleave', () => {
      el.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg)';
    });
  });

  /* ─── Animated Number Counters ─── */
  const counters = document.querySelectorAll('[data-animate-number]');
  if (counters.length) {
    const animateNumber = (el) => {
      const original = (el.getAttribute('data-original') || el.textContent || '').trim();
      const numberMatch = original.match(/[\d.]+/);
      if (!numberMatch) return;

      const endValue = parseFloat(numberMatch[0]);
      const prefix = original.slice(0, numberMatch.index || 0);
      const suffix = original.slice((numberMatch.index || 0) + numberMatch[0].length);
      const hasDecimal = numberMatch[0].includes('.');
      const duration = 2000;
      const start = performance.now();

      const step = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const current = endValue * eased;
        const value = hasDecimal ? current.toFixed(1) : Math.round(current).toString();
        el.textContent = `${prefix}${value}${suffix}`;
        if (progress < 1) requestAnimationFrame(step);
      };

      requestAnimationFrame(step);
    };

    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !entry.target.dataset.animated) {
          entry.target.dataset.animated = '1';
          animateNumber(entry.target);
        }
      });
    }, { threshold: 0.5 });

    counters.forEach((el) => {
      el.setAttribute('data-original', (el.textContent || '').trim());
      counterObserver.observe(el);
    });
  }

  /* ─── Hero Image Rotator ─── */
  const rotators = document.querySelectorAll('[data-hero-rotator]');
  rotators.forEach((rotator) => {
    const slides = rotator.querySelectorAll('img');
    if (slides.length < 2) return;

    let index = 0;
    slides[index].classList.add('is-active');

    setInterval(() => {
      slides[index].classList.remove('is-active');
      index = (index + 1) % slides.length;
      slides[index].classList.add('is-active');
    }, 4000);
  });

  /* ─── FAQ Accordion ─── */
  const faqItems = document.querySelectorAll('[data-faq-item]');
  faqItems.forEach((item) => {
    const trigger = item.querySelector('[data-faq-trigger]');
    if (!trigger) return;
    trigger.addEventListener('click', () => {
      item.classList.toggle('is-open');
    });
  });

  /* ─── Progress Bar Animation ─── */
  const progressBars = document.querySelectorAll('[data-progress]');
  if (progressBars.length) {
    const progressObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting && !entry.target.dataset.animated) {
          entry.target.dataset.animated = '1';
          const target = entry.target.getAttribute('data-progress') || '0';
          entry.target.style.width = target + '%';
        }
      });
    }, { threshold: 0.3 });

    progressBars.forEach((bar) => {
      bar.style.width = '0%';
      progressObserver.observe(bar);
    });
  }

  /* ─── Hero Particles ─── */
  const particlesContainer = document.querySelector('.hero-particles');
  if (particlesContainer) {
    const count = 30;
    for (let i = 0; i < count; i++) {
      const dot = document.createElement('span');
      const size = Math.random() * 3 + 1;
      dot.style.cssText = `
        position: absolute;
        width: ${size}px;
        height: ${size}px;
        border-radius: 50%;
        background: rgba(255, 255, 255, ${Math.random() * 0.3 + 0.1});
        left: ${Math.random() * 100}%;
        top: ${Math.random() * 100}%;
        animation: particleFloat ${Math.random() * 8 + 6}s ease-in-out infinite;
        animation-delay: ${Math.random() * 4}s;
      `;
      particlesContainer.appendChild(dot);
    }

    if (!document.querySelector('#particle-keyframes')) {
      const style = document.createElement('style');
      style.id = 'particle-keyframes';
      style.textContent = `
        @keyframes particleFloat {
          0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.3; }
          25% { transform: translate(${Math.random() > 0.5 ? '' : '-'}${15 + Math.random() * 20}px, -${10 + Math.random() * 25}px) scale(1.2); opacity: 0.6; }
          50% { transform: translate(${Math.random() > 0.5 ? '' : '-'}${10 + Math.random() * 15}px, ${5 + Math.random() * 15}px) scale(0.8); opacity: 0.4; }
          75% { transform: translate(${Math.random() > 0.5 ? '-' : ''}${5 + Math.random() * 10}px, -${5 + Math.random() * 10}px) scale(1.1); opacity: 0.5; }
        }
      `;
      document.head.appendChild(style);
    }
  }

  /* ─── Smooth Scroll for Anchor Links ─── */
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (!href || href === '#') return;
      const target = document.querySelector(href);
      if (target) {
        e.preventDefault();
        const headerOffset = 80;
        const elementPosition = target.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
        window.scrollTo({
          top: offsetPosition,
          behavior: 'smooth'
        });
      }
    });
  });

  /* ─── Parallax on Scroll ─── */
  const parallaxBg = document.querySelector('.parallax-banner');
  if (parallaxBg) {
    let ticking = false;
    window.addEventListener('scroll', () => {
      if (!ticking) {
        requestAnimationFrame(() => {
          const rect = parallaxBg.getBoundingClientRect();
          const speed = 0.3;
          if (rect.bottom > 0 && rect.top < window.innerHeight) {
            const offset = (rect.top * speed);
            parallaxBg.style.backgroundPositionY = offset + 'px';
          }
          ticking = false;
        });
        ticking = true;
      }
    });
  }

  /* ─── Magnetic Button Effect ─── */
  const magneticBtns = document.querySelectorAll('.hero-btn-primary, .track-btn-header, .cta-btn-primary');
  magneticBtns.forEach((btn) => {
    btn.addEventListener('mousemove', (e) => {
      const rect = btn.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      btn.style.transform = `translate(${x * 0.15}px, ${y * 0.15}px)`;
    });
    btn.addEventListener('mouseleave', () => {
      btn.style.transform = '';
    });
  });

  /* ─── Section Fade-In Animation via IntersectionObserver ─── */
  const sections = document.querySelectorAll('section');
  if (sections.length) {
    const sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
        }
      });
    }, { threshold: 0.05, rootMargin: '0px 0px -50px 0px' });

    sections.forEach((section) => {
      if (!section.classList.contains('hero-section')) {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        section.style.transition = 'opacity 0.8s cubic-bezier(0.25, 0.1, 0.25, 1), transform 0.8s cubic-bezier(0.25, 0.1, 0.25, 1)';
        sectionObserver.observe(section);
      }
    });
  }

}); // end DOMContentLoaded

/* ─── Revenue Chart (Dashboard) ─── */
window.renderRevenueChart = function (canvasId, labels, data) {
  const el = document.getElementById(canvasId);
  if (!el || typeof Chart === 'undefined') return;

  new Chart(el, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Revenue',
        data,
        borderColor: '#FF6B00',
        backgroundColor: 'rgba(255, 107, 0, 0.08)',
        tension: 0.4,
        fill: true,
        pointBackgroundColor: '#FF6B00',
        pointBorderColor: '#fff',
        pointBorderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6,
      }],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { color: '#94a3b8', font: { size: 11, weight: 600 } },
        },
        y: {
          grid: { color: '#f1f5f9' },
          ticks: { color: '#94a3b8', font: { size: 11, weight: 600 } },
        },
      },
    },
  });
};
