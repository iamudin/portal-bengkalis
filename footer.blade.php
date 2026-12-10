</main>
@php
  $pbFileOpt = fn($k) => (($v = trim((string) get_option($k))) !== '' && preg_match('~^(https?:)?/~', $v)) ? $v : null;
  $pbFooterLogo = $pbFileOpt('logo_footer') ?: ($pbFileOpt('logo') ?: $pbFileOpt('icon'));
  $pbFooterBg = $pbFileOpt('footer_bg');
  $pbMap = get_option('peta_lokasi') ?: 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4892.1443045519745!2d102.10824718449982!3d1.4730379946793128!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d15fcbe48d0a8f%3A0xc996b17198015a2b!2sKantor%20Bupati%20Bengkalis!5e1!3m2!1sid!2sid!4v1756976675887!5m2!1sid!2sid';
  $pbFooterMenus = collect(get_menu('footer'))->take(2);
  $pbRelated = collect(get_module('link-terkait') ? query()->index_sort('link-terkait', 'asc', 6) : [])->take(6);
  $pbFooterSocials = array_filter([
    ['facebook', 'fa-brands fa-facebook-f', 'Facebook'],
    ['instagram', 'fa-brands fa-instagram', 'Instagram'],
    ['youtube', 'fa-brands fa-youtube', 'YouTube'],
    ['tiktok', 'fa-brands fa-tiktok', 'TikTok'],
    ['twitter', 'fa-brands fa-x-twitter', 'X'],
  ], fn($s) => !empty(get_option($s[0])));
@endphp
{{-- Ornamen khas Bengkalis: Ikan Terubuk, Kapal RoRo, dermaga terapung, Masjid Istiqomah, Gedung Tanjak, Tari Zapin.
Pita rebung di dasar SVG transparan dan ditumpangkan ke tepi atas footer (.pb-ornamen-footer di input.css),
jadi latar + motif footer menyambung tanpa celah. Kelas no-lazy: lewati penggantian shimmer.gif dari middleware. --}}
<div class="pb-ornamen-footer" aria-hidden="true">
  <img
    src="{{ template_asset('assets/img/ornamen-footer.svg') }}?v={{ @filemtime(public_path('template/' . template() . '/assets/img/ornamen-footer.svg')) ?: '1' }}"
    alt="" width="2400" height="360" loading="lazy" decoding="async" class="no-lazy">
</div>
<footer class="relative overflow-hidden bg-selasih-900 text-selasih-100">
  @if($pbFooterBg)
    <img src="{{ $pbFooterBg }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-[0.12]">
  @endif
  <div class="motif-melayu-terang absolute inset-0 opacity-15" aria-hidden="true"></div>

  <div class="relative mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-12 lg:px-8">
    <div class="lg:col-span-4">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
        @if($pbFooterLogo)<img src="{{ $pbFooterLogo }}" alt="" class="h-14 w-auto">@endif
        <span class="leading-tight">
          <span class="block text-[11px] font-semibold uppercase tracking-[0.18em] text-diraja-300">Pemerintah</span>
          <span class="block font-display text-xl font-bold text-white">Kabupaten Bengkalis</span>
        </span>
      </a>
      <p class="mt-4 max-w-sm text-[15px] text-selasih-100/80">
        {{ get_option('site_description') ?: 'Portal resmi informasi, layanan publik, dan berita Pemerintah Kabupaten Bengkalis, Provinsi Riau.' }}
      </p>
      <ul class="mt-5 space-y-2.5 text-[15px]">
        @if(get_option('alamat'))
          <li class="flex gap-3"><i class="fa-solid fa-location-dot mt-1 w-4 text-diraja-300"
              aria-hidden="true"></i><span>{{ get_option('alamat') }}</span></li>
        @endif
        @if(get_option('telepon'))
          <li class="flex gap-3"><i class="fa-solid fa-phone mt-1 w-4 text-diraja-300" aria-hidden="true"></i><a
              href="tel:{{ preg_replace('/[^0-9+]/', '', get_option('telepon')) }}"
              class="hover:text-white">{{ get_option('telepon') }}</a></li>
        @endif
        @if(get_option('email'))
          <li class="flex gap-3"><i class="fa-regular fa-envelope mt-1 w-4 text-diraja-300" aria-hidden="true"></i><a
              href="mailto:{{ get_option('email') }}" class="break-all hover:text-white">{{ get_option('email') }}</a>
          </li>
        @endif
      </ul>
    </div>

    @foreach($pbFooterMenus as $col)
      <div class="lg:col-span-2">
        <h2 class="font-display text-lg font-semibold text-diraja-200">{{ $col->name }}</h2>
        <ul class="mt-4 space-y-2 text-[15px]">
          @forelse(($col->sub ?? []) as $sub)
            <li><a href="{{ $sub->url }}" class="inline-flex items-center gap-2 text-selasih-100/85 hover:text-white"><i
                  class="fa-solid fa-angle-right text-[10px] text-diraja-300" aria-hidden="true"></i>{{ $sub->name }}</a>
            </li>
          @empty
            <li><a href="{{ $col->url }}" class="text-selasih-100/85 hover:text-white">{{ $col->name }}</a></li>
          @endforelse
        </ul>
      </div>
    @endforeach

    @if($pbRelated->count())
      <div class="lg:col-span-2">
        <h2 class="font-display text-lg font-semibold text-diraja-200">Tautan Terkait</h2>
        <ul class="mt-4 space-y-2 text-[15px]">
          @foreach($pbRelated as $row)
            <li><a href="{{ $row->redirect_to ?: $row->link }}" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 text-selasih-100/85 hover:text-white"><i
                  class="fa-solid fa-arrow-up-right-from-square text-[10px] text-diraja-300"
                  aria-hidden="true"></i>{{ $row->title }}</a></li>
          @endforeach
        </ul>
      </div>
    @endif

    <div
      class="{{ $pbFooterMenus->count() + ($pbRelated->count() ? 1 : 0) >= 3 ? 'lg:col-span-2' : 'lg:col-span-4' }} md:col-span-2 lg:col-auto">
      <h2 class="font-display text-lg font-semibold text-diraja-200">Lokasi Kantor</h2>
      <div class="mt-4 overflow-hidden rounded-2xl ring-1 ring-white/10">
        <iframe src="{{ $pbMap }}" title="Peta lokasi Kantor Bupati Bengkalis" class="h-48 w-full" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      </div>
    </div>
  </div>

  <div class="relative border-t border-white/10">
    <div
      class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 text-sm text-selasih-100/70 sm:px-6 md:flex-row lg:px-8">
      <p>&copy; {{ date('Y') }} Pemerintah Kabupaten Bengkalis. Hak cipta dilindungi.</p>
      @if($pbFooterSocials)
        <div class="flex gap-2">
          @foreach($pbFooterSocials as $s)
            <a href="{{ get_option($s[0]) }}" target="_blank" rel="noopener"
              class="flex h-10 w-10 items-center justify-center rounded-full bg-white/5 text-selasih-50 ring-1 ring-white/10 transition hover:bg-diraja-400 hover:text-tinta"
              aria-label="{{ $s[2] }}"><i class="{{ $s[1] }}" aria-hidden="true"></i></a>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</footer>

<script>
  (function () {
    var d = document;
    var root = d.documentElement;
    var lastFocus = null;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function qs(sel, ctx) { return (ctx || d).querySelector(sel); }
    function qsa(sel, ctx) { return Array.prototype.slice.call((ctx || d).querySelectorAll(sel)); }

    root.style.overflow = '';

    function setExpanded(id, value) {
      qsa('[aria-controls="' + id + '"]').forEach(function (b) { b.setAttribute('aria-expanded', value); });
    }

    function openLayer(id, trigger) {
      var layer = d.getElementById(id);
      if (!layer || layer.getAttribute('data-state') === 'open') return;
      closeLayers(false);
      lastFocus = trigger || d.activeElement;
      layer.hidden = false;
      root.style.overflow = 'hidden';
      requestAnimationFrame(function () {
        requestAnimationFrame(function () { layer.setAttribute('data-state', 'open'); });
      });
      setExpanded(id, 'true');
      var target = qs('[data-pb-autofocus]', layer) || qs('a[href], button, input', layer);
      if (target) setTimeout(function () { target.focus(); }, 80);
    }

    function closeLayer(layer, restoreFocus) {
      if (!layer || layer.hidden) return;
      layer.setAttribute('data-state', 'closed');
      setExpanded(layer.id, 'false');
      root.style.overflow = '';
      setTimeout(function () {
        if (layer.getAttribute('data-state') === 'closed') layer.hidden = true;
      }, 300);
      if (restoreFocus !== false && lastFocus && lastFocus.focus) lastFocus.focus();
      lastFocus = null;
    }

    function closeLayers(restoreFocus) {
      qsa('[data-pb-layer]').forEach(function (l) { closeLayer(l, restoreFocus); });
    }

    function closeDropdowns(except) {
      qsa('[data-pb-dropdown][data-open="true"]').forEach(function (li) {
        if (li === except) return;
        li.setAttribute('data-open', 'false');
        var b = qs('[data-pb-dropdown-btn]', li);
        if (b) b.setAttribute('aria-expanded', 'false');
      });
    }

    // Daftar tab layanan mendatar di ponsel dan vertikal di desktop: tombol panah dan pembaca layar mengikuti arahnya.
    function isVertical(list) { return getComputedStyle(list).flexDirection === 'column'; }
    function syncTabOrientation() {
      qsa('[data-pb-tabs] [role="tablist"]').forEach(function (list) {
        list.setAttribute('aria-orientation', isVertical(list) ? 'vertical' : 'horizontal');
      });
    }
    syncTabOrientation();
    window.addEventListener('resize', syncTabOrientation, { passive: true });

    function selectTab(tab, focus) {
      var list = tab.closest('[role="tablist"]');
      var group = tab.closest('[data-pb-tabs]');
      if (!list || !group) return;
      qsa('[role="tab"]', list).forEach(function (t) {
        var on = t === tab;
        t.setAttribute('aria-selected', on ? 'true' : 'false');
        t.setAttribute('tabindex', on ? '0' : '-1');
        var panel = d.getElementById(t.getAttribute('aria-controls'));
        if (panel) panel.hidden = !on;
      });
      if (focus) tab.focus();
      tab.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduceMotion ? 'auto' : 'smooth' });
    }

    d.addEventListener('click', function (e) {
      var t = e.target;
      if (!t || !t.closest) return;

      var opener = t.closest('[data-pb-open]');
      if (opener) {
        e.preventDefault();
        openLayer(opener.getAttribute('data-pb-open'), opener);
        return;
      }

      if (t.closest('[data-pb-close]')) {
        closeLayer(t.closest('[data-pb-layer]'));
        return;
      }

      var layerLink = t.closest('[data-pb-layer] a[href]');
      if (layerLink) {
        var layer = layerLink.closest('[data-pb-layer]');
        layer.setAttribute('data-state', 'closed');
        layer.hidden = true;
        root.style.overflow = '';
      }

      var ddBtn = t.closest('[data-pb-dropdown-btn]');
      if (ddBtn) {
        var li = ddBtn.closest('[data-pb-dropdown]');
        var isOpen = li.getAttribute('data-open') === 'true';
        closeDropdowns();
        if (!isOpen) {
          li.setAttribute('data-open', 'true');
          ddBtn.setAttribute('aria-expanded', 'true');
        }
        return;
      }
      if (!t.closest('[data-pb-dropdown]')) closeDropdowns();

      var tab = t.closest('[data-pb-tabs] [role="tab"]');
      if (tab) {
        selectTab(tab, false);
      }
    });

    d.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeDropdowns();
        closeLayers();
        return;
      }

      var open = qs('[data-pb-layer][data-state="open"] [role="dialog"]');
      if (e.key === 'Tab' && open) {
        var items = qsa('a[href], button:not([disabled]), input, select, textarea', open).filter(function (el) { return el.offsetParent !== null; });
        if (items.length) {
          var first = items[0];
          var last = items[items.length - 1];
          if (e.shiftKey && d.activeElement === first) { e.preventDefault(); last.focus(); }
          else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
        }
      }

      var tab = e.target && e.target.closest ? e.target.closest('[data-pb-tabs] [role="tab"]') : null;
      var tabKeys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];
      if (tab && isVertical(tab.closest('[role="tablist"]'))) tabKeys.push('ArrowDown', 'ArrowUp');
      if (tab && tabKeys.indexOf(e.key) !== -1) {
        var tabs = qsa('[role="tab"]', tab.closest('[role="tablist"]'));
        var i = tabs.indexOf(tab);
        if (e.key === 'ArrowRight' || e.key === 'ArrowDown') i = (i + 1) % tabs.length;
        if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') i = (i - 1 + tabs.length) % tabs.length;
        if (e.key === 'Home') i = 0;
        if (e.key === 'End') i = tabs.length - 1;
        e.preventDefault();
        selectTab(tabs[i], true);
      }
    });

    // Beranda (data-overlay): navigasi transparan di atas hero; begitu di-scroll jadi pekat + garis emas.
    // Tanpa hero, mode overlay dimatikan agar teks putih tidak jatuh di latar terang.
    var pbHeader = d.getElementById('pb-header');
    if (pbHeader && pbHeader.hasAttribute('data-overlay') && !qs('[data-pb-hero]')) pbHeader.removeAttribute('data-overlay');
    function syncHeader() {
      var header = d.getElementById('pb-header');
      if (!header) return;
      var scrolled = (window.scrollY || 0) > 8;
      header.classList.toggle('shadow-lembut', scrolled);
      if (header.hasAttribute('data-overlay')) header.setAttribute('data-overlay', scrolled ? 'false' : 'true');
    }
    var ticking = false;
    window.addEventListener('scroll', function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () {
        syncHeader();
        ticking = false;
      });
    }, { passive: true });
    syncHeader();

    qsa('[data-pb-carousel]').forEach(function (box) {
      var track = qs('[data-pb-track]', box);
      if (!track) return;
      var slides = qsa('[data-pb-slide]', track);
      var dots = qsa('[data-pb-dot]', box);
      var pauseBtn = qs('[data-pb-pause]', box);
      var interval = parseInt(box.getAttribute('data-interval') || '6000', 10);
      var paused = reduceMotion || slides.length < 2;
      var hovering = false;

      // Samakan rasio semua slide dengan banner pertama (eager, tidak diganti shimmer oleh lazyload core).
      var firstImg = qs('[data-pb-first]', track);
      function applyRatio() {
        if (firstImg && firstImg.naturalWidth && firstImg.naturalHeight) {
          box.style.setProperty('--pb-ratio', firstImg.naturalWidth + ' / ' + firstImg.naturalHeight);
        }
      }
      if (firstImg) {
        if (firstImg.complete) applyRatio();
        else firstImg.addEventListener('load', applyRatio, { once: true });
      }

      function current() {
        var w = track.clientWidth || 1;
        return Math.round(track.scrollLeft / w);
      }
      function go(i) {
        if (!slides.length) return;
        i = (i + slides.length) % slides.length;
        track.scrollTo({ left: i * track.clientWidth, behavior: reduceMotion ? 'auto' : 'smooth' });
      }
      function syncDots() {
        var c = current();
        dots.forEach(function (dot, i) { dot.setAttribute('aria-current', i === c ? 'true' : 'false'); });
      }
      function syncPause() {
        if (!pauseBtn) return;
        pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
        pauseBtn.setAttribute('aria-label', paused ? 'Putar slide otomatis' : 'Jeda slide otomatis');
        var icon = qs('i', pauseBtn);
        if (icon) icon.className = paused ? 'fa-solid fa-play text-xs' : 'fa-solid fa-pause text-xs';
      }

      var prev = qs('[data-pb-prev]', box);
      var next = qs('[data-pb-next]', box);
      if (prev) prev.addEventListener('click', function () { go(current() - 1); });
      if (next) next.addEventListener('click', function () { go(current() + 1); });
      dots.forEach(function (dot, i) { dot.addEventListener('click', function () { go(i); }); });
      if (pauseBtn) pauseBtn.addEventListener('click', function () { paused = !paused; syncPause(); });
      track.addEventListener('scroll', function () { requestAnimationFrame(syncDots); }, { passive: true });
      box.addEventListener('mouseenter', function () { hovering = true; });
      box.addEventListener('mouseleave', function () { hovering = false; });
      box.addEventListener('focusin', function () { hovering = true; });
      box.addEventListener('focusout', function () { hovering = false; });

      if (slides.length > 1) {
        setInterval(function () {
          if (!paused && !hovering && !d.hidden) go(current() + 1);
        }, interval);
      }
      syncDots();
      syncPause();
    });

    var hero = qs('[data-pb-hero]');
    if (hero) {
      var video = qs('[data-pb-video]', hero);
      var yt = qs('[data-pb-yt]', hero);
      var toggle = qs('[data-pb-video-toggle]', hero);
      var small = window.matchMedia && window.matchMedia('(max-width: 767px)').matches;
      var saveData = navigator.connection && navigator.connection.saveData;
      var allowMobile = hero.getAttribute('data-video-mobile') === '1';
      var canPlay = (video || yt) && !reduceMotion && !saveData && (!small || allowMobile);

      if (canPlay) {
        if (video) {
          qsa('source[data-src]', video).forEach(function (s) { s.src = s.getAttribute('data-src'); });
          video.addEventListener('playing', function () { hero.setAttribute('data-video', 'on'); });
          video.load();
          var p = video.play();
          if (p && p.catch) p.catch(function () { hero.setAttribute('data-video', 'off'); });
          if ('IntersectionObserver' in window) {
            new IntersectionObserver(function (entries) {
              entries.forEach(function (en) {
                if (toggle && toggle.getAttribute('aria-pressed') === 'true') return;
                if (en.isIntersecting) { var pp = video.play(); if (pp && pp.catch) pp.catch(function () { }); }
                else video.pause();
              });
            }).observe(hero);
          }
        }
        if (yt) {
          var frame = d.createElement('iframe');
          frame.src = yt.getAttribute('data-src');
          frame.title = 'Video latar beranda';
          frame.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture');
          frame.setAttribute('tabindex', '-1');
          frame.setAttribute('aria-hidden', 'true');
          frame.className = 'hero-embed';
          yt.appendChild(frame);
          hero.setAttribute('data-video', 'on');
        }
        if (toggle) {
          toggle.hidden = false;
          toggle.addEventListener('click', function () {
            var nowPaused = toggle.getAttribute('aria-pressed') !== 'true';
            toggle.setAttribute('aria-pressed', nowPaused ? 'true' : 'false');
            toggle.setAttribute('aria-label', nowPaused ? 'Putar video latar' : 'Jeda video latar');
            var ic = qs('i', toggle);
            if (ic) ic.className = nowPaused ? 'fa-solid fa-play' : 'fa-solid fa-pause';
            if (video) { if (nowPaused) video.pause(); else { var q = video.play(); if (q && q.catch) q.catch(function () { }); } }
            if (yt) yt.hidden = nowPaused;
            hero.setAttribute('data-video', nowPaused ? 'off' : 'on');
          });
        }
      }
    }

    qsa('[data-pb-filter]').forEach(function (box) {
      var input = qs('[data-pb-filter-input]', box);
      var buttons = qsa('[data-pb-filter-btn]', box);
      var items = qsa('[data-pb-filter-item]', box);
      var groups = qsa('[data-pb-filter-group]', box);
      var empty = qs('[data-pb-filter-empty]', box);
      var count = qs('[data-pb-filter-count]', box);
      var active = 'all';

      function norm(s) { return (s || '').toString().toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); }

      function apply() {
        var q = norm(input ? input.value.trim() : '');
        var shown = 0;
        items.forEach(function (it) {
          var okGroup = active === 'all' || (' ' + (it.getAttribute('data-group') || '') + ' ').indexOf(' ' + active + ' ') !== -1;
          var okText = !q || norm(it.getAttribute('data-text') || it.textContent).indexOf(q) !== -1;
          it.hidden = !(okGroup && okText);
          if (!it.hidden) shown++;
        });
        groups.forEach(function (g) {
          g.hidden = !qs('[data-pb-filter-item]:not([hidden])', g);
        });
        if (empty) empty.hidden = shown !== 0;
        if (count) count.textContent = shown;
      }

      buttons.forEach(function (b) {
        b.addEventListener('click', function () {
          active = b.getAttribute('data-pb-filter-btn');
          buttons.forEach(function (x) { x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); });
          apply();
        });
      });
      if (input) input.addEventListener('input', apply);
      apply();
    });

    var clock = qs('[data-pb-clock]');
    var countdown = qs('[data-pb-countdown]');
    if (clock || countdown) {
      var hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      var bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
      var target = countdown ? new Date(countdown.getAttribute('data-target')) : null;
      var pad = function (n) { return (n < 10 ? '0' : '') + n; };
      var tick = function () {
        var now = new Date();
        if (clock) {
          var tEl = qs('[data-pb-time]', clock);
          var dEl = qs('[data-pb-date]', clock);
          if (tEl) tEl.textContent = pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
          if (dEl) dEl.textContent = hari[now.getDay()] + ', ' + now.getDate() + ' ' + bulan[now.getMonth()] + ' ' + now.getFullYear();
        }
        if (countdown && target && !isNaN(target)) {
          var left = target - now;
          var out = qs('[data-pb-countdown-text]', countdown) || countdown;
          if (left <= 0) { out.textContent = 'Sedang berlangsung'; return; }
          var days = Math.floor(left / 86400000);
          var hours = Math.floor(left % 86400000 / 3600000);
          var mins = Math.floor(left % 3600000 / 60000);
          var secs = Math.floor(left % 60000 / 1000);
          out.textContent = (days ? days + ' hari ' : '') + pad(hours) + ':' + pad(mins) + ':' + pad(secs);
        }
      };
      tick();
      setInterval(tick, 1000);
    }
  })();
</script>
</body>

</html>