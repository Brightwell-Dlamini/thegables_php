<style>
.gables-marquee-wrap:hover .gables-marquee { animation-play-state: paused; }
.gables-marquee--left { animation: gables-scroll-left 45s linear infinite; }
.gables-marquee--right { animation: gables-scroll-right 55s linear infinite; }
@keyframes gables-scroll-left {
  0% { transform: translateX(0); }
  100% { transform: translateX(-50%); }
}
@keyframes gables-scroll-right {
  0% { transform: translateX(-50%); }
  100% { transform: translateX(0); }
}
@media (prefers-reduced-motion: reduce) {
  .gables-marquee--left, .gables-marquee--right { animation: none; }
}
.gables-faq-item.is-open {
  border-color: rgb(134 239 172 / 0.6);
  box-shadow: 0 12px 40px -12px rgba(36, 92, 69, 0.15);
}
.gables-faq-item.is-open .gables-faq-icon {
  transform: rotate(45deg);
  background: rgb(220 252 231);
  color: rgb(21 128 61);
}
.dark .gables-faq-item.is-open .gables-faq-icon {
  background: rgb(20 83 45 / 0.5);
  color: rgb(134 239 172);
}
</style>
<script>
(function () {
  function initGablesFaq() {
    document.querySelectorAll('[data-gables-faq]').forEach(function (list) {
      list.querySelectorAll('.gables-faq-trigger').forEach(function (btn) {
        if (btn.dataset.bound === '1') return;
        btn.dataset.bound = '1';
        btn.addEventListener('click', function () {
          var item = btn.closest('.gables-faq-item');
          var panel = item.querySelector('.gables-faq-panel');
          var isOpen = item.classList.contains('is-open');
          list.querySelectorAll('.gables-faq-item.is-open').forEach(function (other) {
            if (other === item) return;
            other.classList.remove('is-open');
            other.querySelector('.gables-faq-trigger').setAttribute('aria-expanded', 'false');
            other.querySelector('.gables-faq-panel').style.maxHeight = '0';
          });
          if (isOpen) {
            item.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            panel.style.maxHeight = '0';
          } else {
            item.classList.add('is-open');
            btn.setAttribute('aria-expanded', 'true');
            panel.style.maxHeight = panel.scrollHeight + 'px';
          }
        });
      });
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGablesFaq);
  } else {
    initGablesFaq();
  }
})();
</script>
