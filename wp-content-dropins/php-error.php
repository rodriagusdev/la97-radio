<?php
/**
 * WordPress Fatal Error Drop-In (wp-content/php-error.php)
 *
 * Upload this file directly to: wp-content/php-error.php via cPanel File Manager.
 * (Optional: you can also upload a copy as wp-content/maintenance.php for updates.)
 *
 * Completely standalone — does not rely on WordPress core or theme functions,
 * so it still renders cleanly even if a plugin or theme causes a fatal error.
 */

if ( ! headers_sent() ) {
	header( 'HTTP/1.1 500 Internal Server Error', true, 500 );
	header( 'Content-Type: text/html; charset=utf-8' );
	header( 'Retry-After: 300' );
}
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>La 97! FM 97.3 — Escuchanos en Vivo</title>
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    html, body {
      margin: 0;
      padding: 0;
      min-height: 100%;
      overflow-x: hidden;
      background: #030b1c;
      color: #ffffff;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    .la97-renovacion-screen {
      position: relative;
      width: 100%;
      min-height: 100vh;
      overflow-y: auto;
      overflow-x: hidden;
      background: linear-gradient(145deg, #030b1c 0%, #072152 38%, #0a427d 72%, #0c63a8 100%);
      padding: 40px 20px 60px 20px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    @keyframes la97p {
      0%, 100% { transform: scale(0.9); opacity: 0.8; }
      50% { transform: scale(1.35); opacity: 1; }
    }
    .la97-bg-ripples {
      position: fixed;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .la97-bg-ripples span {
      position: absolute;
      border: 1.5px solid rgba(56, 189, 248, 0.22);
      border-radius: 50%;
      width: 260px;
      height: 260px;
      animation: la97ripple 6s infinite linear;
      opacity: 0;
    }
    .la97-bg-ripples span:nth-child(2) { animation-delay: 1.5s; }
    .la97-bg-ripples span:nth-child(3) { animation-delay: 3s; }
    .la97-bg-ripples span:nth-child(4) { animation-delay: 4.5s; }
    @keyframes la97ripple {
      0% { width: 180px; height: 180px; opacity: 0.65; border-color: rgba(56, 189, 248, 0.45); }
      100% { width: 1250px; height: 1250px; opacity: 0; border-color: rgba(56, 189, 248, 0); }
    }
    .la97-bg-eq {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      height: 42vh;
      display: flex;
      align-items: flex-end;
      justify-content: space-between;
      gap: 8px;
      padding: 0 2vw;
      pointer-events: none;
      z-index: 1;
      opacity: 0.18;
      transition: opacity 0.3s ease;
    }
    .la97-renovacion-screen.is-playing .la97-bg-eq { opacity: 0.34; }
    .la97-bg-eq i {
      flex: 1;
      background: linear-gradient(to top, #38bdf8, rgba(248, 179, 25, 0.7), transparent);
      border-radius: 8px 8px 0 0;
      height: var(--h);
      animation: la97bgeq var(--s) infinite ease-in-out alternate;
    }
    @keyframes la97bgeq {
      0% { height: 8%; }
      100% { height: var(--h); }
    }
    .la97-fm-dial {
      position: relative;
      background: rgba(3, 11, 28, 0.65);
      border: 1px solid rgba(56, 189, 248, 0.35);
      border-radius: 999px;
      padding: 10px 26px;
      margin-bottom: 22px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: inset 0 2px 10px rgba(0, 0, 0, 0.5), 0 6px 20px rgba(0, 0, 0, 0.25);
      overflow: hidden;
    }
    .la97-dial-track {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 11px;
      font-weight: 800;
      color: rgba(255, 255, 255, 0.45);
      letter-spacing: 0.5px;
      animation: la97dialLock 2.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .la97-tick {
      width: 1.5px;
      height: 8px;
      background: rgba(255, 255, 255, 0.25);
      display: inline-block;
    }
    .la97-freq.active {
      color: #f8b319;
      font-size: 13.5px;
      font-weight: 900;
      background: rgba(229, 27, 36, 0.22);
      border: 1px solid #e51b24;
      padding: 3px 12px;
      border-radius: 999px;
      box-shadow: 0 0 15px rgba(229, 27, 36, 0.5);
      text-shadow: 0 0 8px rgba(248, 179, 25, 0.6);
    }
    .la97-dial-needle {
      position: absolute;
      top: 0;
      bottom: 0;
      left: 50%;
      width: 2px;
      background: #e51b24;
      box-shadow: 0 0 10px #e51b24;
      pointer-events: none;
      opacity: 0.45;
    }
    @keyframes la97dialLock {
      0% { transform: translateX(-45px); }
      60% { transform: translateX(12px); }
      80% { transform: translateX(-4px); }
      100% { transform: translateX(0); }
    }
    .la97-waves span {
      width: 4px;
      height: 12px;
      background-color: #38bdf8;
      border-radius: 4px;
      display: inline-block;
      animation: la97w 0.9s infinite ease-in-out alternate;
    }
    .la97-waves span:nth-child(2n) { animation-duration: 0.65s; animation-delay: 0.15s; }
    .la97-waves span:nth-child(3n) { animation-duration: 0.8s; animation-delay: 0.3s; }
    .la97-waves span:nth-child(4n) { animation-duration: 0.55s; animation-delay: 0.2s; }
    .la97-waves.active span { background-color: #f8b319; animation-duration: 0.45s; }
    @keyframes la97w {
      0% { height: 6px; opacity: 0.6; }
      100% { height: 30px; opacity: 1; }
    }
  </style>
</head>
<body>
  <div id="la97Screen" class="la97-renovacion-screen">
    <div class="la97-bg-ripples" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
    <div class="la97-bg-eq" aria-hidden="true">
      <i style="--s:1.2s;--h:35%"></i><i style="--s:0.9s;--h:65%"></i><i style="--s:1.5s;--h:45%"></i><i style="--s:1.1s;--h:85%"></i>
      <i style="--s:0.8s;--h:55%"></i><i style="--s:1.4s;--h:95%"></i><i style="--s:1.0s;--h:60%"></i><i style="--s:1.3s;--h:40%"></i>
      <i style="--s:0.85s;--h:75%"></i><i style="--s:1.6s;--h:50%"></i><i style="--s:1.15s;--h:90%"></i><i style="--s:0.95s;--h:65%"></i>
      <i style="--s:1.25s;--h:45%"></i><i style="--s:0.75s;--h:80%"></i><i style="--s:1.45s;--h:55%"></i><i style="--s:1.05s;--h:95%"></i>
      <i style="--s:1.35s;--h:60%"></i><i style="--s:0.9s;--h:40%"></i><i style="--s:1.2s;--h:70%"></i><i style="--s:1.5s;--h:35%"></i>
    </div>

    <div style="max-width:960px;width:100%;margin:auto;position:relative;z-index:5;text-align:center;display:flex;flex-direction:column;align-items:center;">
      <div style="background:#ffffff;border-radius:22px;padding:10px 18px;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 14px 40px rgba(0,0,0,0.45), 0 0 0 5px rgba(56,189,248,0.22);margin-bottom:22px;position:relative;">
        <img src="/wp-content/themes/tema-la97/assets/img/radiologo.webp" alt="La 97 FM 97.3 MHz" style="height:80px;width:auto;max-width:220px;object-fit:contain;display:block;margin:0;border:none;" onerror="this.style.display='none';document.getElementById('la97LogoFallback').style.display='block';">
        <span id="la97LogoFallback" style="display:none;font-size:28px;font-weight:900;color:#072152;letter-spacing:-0.03em;padding:6px 14px;">LA 97! <span style="color:#e51b24;">97.3</span></span>
      </div>

      <div class="la97-fm-dial" aria-hidden="true">
        <div class="la97-dial-track">
          <span class="la97-freq">88</span><span class="la97-tick"></span><span class="la97-tick"></span>
          <span class="la97-freq">92</span><span class="la97-tick"></span><span class="la97-tick"></span>
          <span class="la97-freq">95</span><span class="la97-tick"></span>
          <span class="la97-freq active">97.3 FM</span><span class="la97-tick"></span>
          <span class="la97-freq">101</span><span class="la97-tick"></span><span class="la97-tick"></span>
          <span class="la97-freq">105</span><span class="la97-tick"></span>
          <span class="la97-freq">108</span>
        </div>
        <div class="la97-dial-needle"></div>
      </div>

      <h1 style="font-size:clamp(2rem, 5vw, 3.6rem);font-weight:900;line-height:1.08;letter-spacing:-0.03em;color:#ffffff;margin:0 0 14px 0;text-shadow:0 4px 24px rgba(0,0,0,0.4);">
        PARECE QUE HUBO UN PROBLEMA!
      </h1>
      <p style="font-size:clamp(1.1rem, 2.5vw, 1.75rem);font-weight:800;color:#38bdf8;letter-spacing:-0.01em;margin:0 0 26px 0;text-shadow:0 2px 12px rgba(0,0,0,0.25);">
        MIENTRAS SEGUINOS ESCUCHANDO EN VIVO POR ACA!
      </p>

      <div style="display:flex;align-items:center;justify-content:center;gap:18px;flex-wrap:wrap;margin-bottom:38px;">
        <button type="button" id="la97LiveBtn" onclick="window.la97ToggleLiveStream()" style="background:#e51b24;color:#ffffff;border:none;font-size:16px;font-weight:900;letter-spacing:0.5px;padding:16px 34px;border-radius:999px;display:inline-flex;align-items:center;gap:12px;cursor:pointer;box-shadow:0 10px 30px rgba(229,27,36,0.5);transition:all 0.2s ease;">
          <span style="width:10px;height:10px;background:#ffffff;border-radius:50%;box-shadow:0 0 10px #ffffff;display:inline-block;animation:la97p 1.2s infinite;"></span>
          <span id="la97Icon" style="font-size:16px;">&#9654;</span>
          <span id="la97Label">ESCUCHAR EN VIVO</span>
        </button>

        <div id="la97Waves" class="la97-waves" style="display:inline-flex;align-items:center;gap:4px;height:42px;background:rgba(4,16,41,0.55);padding:0 18px;border-radius:999px;border:1px solid rgba(56,189,248,0.3);box-shadow:0 4px 16px rgba(0,0,0,0.2);">
          <span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span><span></span>
        </div>
      </div>

      <audio id="la97AudioStream" src="https://streaming01.shockmedia.com.ar:10586/stream" preload="none"></audio>

      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(230px, 1fr));gap:16px;width:100%;max-width:860px;margin-bottom:24px;">
        <a href="https://wa.me/5492236150000" target="_blank" rel="noopener" style="background:rgba(7,19,48,0.55);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.22);border-radius:14px;padding:15px 18px;display:flex;align-items:center;gap:14px;color:#ffffff;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,0.2);">
          <div style="width:42px;height:42px;border-radius:10px;background:rgba(37,211,102,0.22);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#25D366;font-weight:900;font-size:15px;">WA</div>
          <div style="display:flex;flex-direction:column;text-align:left;">
            <span style="font-size:10.5px;font-weight:800;color:#93c5fd;letter-spacing:0.5px;">WHATSAPP OYENTES</span>
            <strong style="font-size:15px;font-weight:900;color:#ffffff;">223 615-0000</strong>
          </div>
        </a>

        <a href="tel:02234932502" style="background:rgba(7,19,48,0.55);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.22);border-radius:14px;padding:15px 18px;display:flex;align-items:center;gap:14px;color:#ffffff;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,0.2);">
          <div style="width:42px;height:42px;border-radius:10px;background:rgba(56,189,248,0.22);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#38bdf8;font-weight:900;font-size:14px;">TEL</div>
          <div style="display:flex;flex-direction:column;text-align:left;">
            <span style="font-size:10.5px;font-weight:800;color:#93c5fd;letter-spacing:0.5px;">L&Iacute;NEA DE OYENTES</span>
            <strong style="font-size:15px;font-weight:900;color:#ffffff;">0223 493-2502</strong>
          </div>
        </a>

        <a href="https://wa.me/5492235211023" target="_blank" rel="noopener" style="background:rgba(7,19,48,0.55);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,0.22);border-radius:14px;padding:15px 18px;display:flex;align-items:center;gap:14px;color:#ffffff;text-decoration:none;box-shadow:0 8px 24px rgba(0,0,0,0.2);">
          <div style="width:42px;height:42px;border-radius:10px;background:rgba(248,179,25,0.22);display:flex;align-items:center;justify-content:center;flex-shrink:0;color:#f8b319;font-weight:900;font-size:14px;">COM</div>
          <div style="display:flex;flex-direction:column;text-align:left;">
            <span style="font-size:10.5px;font-weight:800;color:#93c5fd;letter-spacing:0.5px;">DEPTO. COMERCIAL</span>
            <strong style="font-size:15px;font-weight:900;color:#ffffff;">223 521-1023</strong>
          </div>
        </a>
      </div>

      <div style="font-size:13.5px;color:#cbd5e1;margin-top:4px;">
        Estudios y Planta Transmisora: <strong style="color:#ffffff;">Moreno 2976</strong>, Mar del Plata, Argentina.
      </div>
    </div>
  </div>

  <script>
    (function () {
      window.la97ToggleLiveStream = function () {
        var a = document.getElementById('la97AudioStream');
        var b = document.getElementById('la97LiveBtn');
        var i = document.getElementById('la97Icon');
        var l = document.getElementById('la97Label');
        var w = document.getElementById('la97Waves');
        var sc = document.getElementById('la97Screen');
        if (!a) return;
        if (a.paused) {
          var s = a.src;
          a.src = '';
          a.src = s;
          a.play().then(function () {
            b.style.background = '#16a34a';
            b.style.boxShadow = '0 10px 30px rgba(22,163,74,0.55)';
            i.innerHTML = '&#10074;&#10074;';
            l.textContent = 'PAUSAR EN VIVO';
            if (w) w.classList.add('active');
            if (sc) sc.classList.add('is-playing');
          }).catch(function (e) { console.warn(e); });
        } else {
          a.pause();
          b.style.background = '#e51b24';
          b.style.boxShadow = '0 10px 30px rgba(229,27,36,0.5)';
          i.innerHTML = '&#9654;';
          l.textContent = 'ESCUCHAR EN VIVO';
          if (w) w.classList.remove('active');
          if (sc) sc.classList.remove('is-playing');
        }
      };
    })();
  </script>
</body>
</html>
