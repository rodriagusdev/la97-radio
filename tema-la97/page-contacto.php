<?php
/**
 * Template Name: Contacto Comercial
 * @package tema-la97
 */
get_header(); ?>

  <main id="main-content" class="flex-1 w-full">
    <section id="sumate-contacto" class="relative overflow-hidden w-full px-6 lg:px-12 xl:px-16 py-12 lg:py-16 text-white">
      <!-- Subtle Diagonal Brand Stripes Backdrop (Media Kit Visual Identity) -->
      <div aria-hidden="true" class="pointer-events-none select-none absolute inset-0 overflow-hidden opacity-[0.14]">
        <svg viewBox="0 0 1440 900" preserveAspectRatio="xMaxYMid slice" class="w-full h-full">
          <g transform="rotate(-42 1080 420)">
            <rect x="860" y="-320" width="24" height="1100" rx="12" fill="#273547"/>
            <rect x="908" y="-220" width="24" height="1050" rx="12" fill="#0366A2"/>
            <rect x="956" y="-140" width="24" height="1000" rx="12" fill="#0366A2"/>
            <rect x="1004" y="-260" width="24" height="1080" rx="12" fill="#F4B70D"/>
            <rect x="1052" y="-160" width="24" height="1020" rx="12" fill="#F4B70D"/>
            <rect x="1100" y="-80" width="24" height="960" rx="12" fill="#E2051D"/>
            <rect x="1148" y="-200" width="24" height="1040" rx="12" fill="#E2051D"/>
            <rect x="1196" y="-280" width="24" height="1100" rx="12" fill="#0366A2"/>
          </g>
        </svg>
        <div class="absolute inset-0 bg-gradient-to-r from-[#1b2636] via-[#1b2636]/75 to-transparent"></div>
      </div>

      <div class="max-w-5xl mx-auto relative z-10">
        <div class="text-center mb-12">
          <span class="text-xs font-black uppercase tracking-widest text-sky-300">UNIMOS MARCAS CON LA MAYOR
            AUDIENCIA DE MAR DEL PLATA</span>
          <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight mt-2">
            La radio más efectiva para hacer publicidad.
          </h1>
          <p class="text-sm sm:text-base font-bold text-la97-gray mt-2">
            Trayectoria, posicionamiento, cercanía y creatividad. <strong
              class="text-sky-300 font-black">¡Sumate!</strong>
          </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Mar del Plata Card -->
          <div
            class="mk-glass text-white rounded-3xl p-8 border-t-4 border-t-la97-blue shadow-xl flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-6">
                <span class="bg-la97-blue text-white text-xs font-black px-3 py-1 rounded uppercase">SEDE
                  CENTRAL LA 97</span>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/radiologo_min.webp" alt="La 97! FM 97.3" width="56" height="56"
                  class="w-14 h-14 rounded-full object-cover shadow-md shrink-0">
              </div>
              <h2 class="text-2xl font-black text-white uppercase">MAR DEL PLATA</h2>
              <p class="text-lg font-extrabold text-sky-300 mt-1">Moreno 2976 . Centro</p>

              <div class="mt-4 space-y-2 text-sm text-la97-gray">
                <div class="flex items-center gap-2"><i class="ph-bold ph-phone text-sky-300"></i> Comercial fijo:
                  <a href="tel:02234916607" class="text-white font-black hover:underline">223 491-6607</a>
                </div>
                <div class="flex items-center gap-2"><i class="ph-bold ph-whatsapp-logo text-sky-300"></i> WhatsApp Comercial:
                  <a href="https://wa.me/5492235211023" target="_blank" rel="noopener" class="text-white font-black hover:underline">+54 9 223 521-1023</a>
                </div>
              </div>

              <div class="mt-5 pt-4 border-t border-white/10 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                  <div class="text-xs font-mono uppercase text-la97-gray">Comercial</div>
                  <a href="mailto:comercial@la97.com.ar" class="text-sky-300 font-black hover:underline break-all">comercial@la97.com.ar</a>
                </div>
                <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                  <div class="text-xs font-mono uppercase text-la97-gray">Gacetillas / prensa</div>
                  <a href="mailto:produccioncomercial@la97.com.ar" class="text-sky-300 font-black hover:underline break-all">produccioncomercial@la97.com.ar</a>
                </div>
                <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                  <div class="text-xs font-mono uppercase text-la97-gray">Facturación y cuentas</div>
                  <a href="mailto:administracion@la97.com.ar" class="text-white font-black hover:underline break-all">administracion@la97.com.ar</a>
                </div>
                <div class="bg-white/5 rounded-xl p-3 border border-white/10">
                  <div class="text-xs font-mono uppercase text-la97-gray">Órdenes / certificaciones</div>
                  <a href="mailto:red@la97.com.ar" class="text-white font-black hover:underline break-all">red@la97.com.ar</a>
                </div>
              </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
              <a href="https://wa.me/5492235211023" target="_blank" rel="noopener"
                class="inline-flex items-center gap-2 bg-la97-blue hover:bg-white hover:text-la97-navy text-white text-xs font-black px-4 py-2.5 rounded-xl transition-colors">
                <i class="ph-bold ph-whatsapp-logo text-base"></i><span>Escribir por WhatsApp Comercial</span>
              </a>
            </div>
          </div>

          <!-- Buenos Aires Representative Card (VOCACION S.R.L.) -->
          <div
            class="mk-glass text-white rounded-3xl p-8 border-t-4 border-t-la97-blue shadow-xl flex flex-col justify-between">
            <div>
              <div class="flex items-center justify-between gap-3 mb-6">
                <span class="bg-la97-blue text-white text-xs font-black px-3 py-1 rounded uppercase">VOCACIÓN S.R.L.</span>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/vocacionsrl.webp" alt="Vocación S.R.L." width="56" height="56"
                  class="w-14 h-14 rounded-full object-contain shadow-md shrink-0">
              </div>
              <h2 class="text-2xl font-black text-white uppercase">Representantes en <span class="text-sky-300">CABA</span></h2>

              <div class="mt-6 space-y-4 text-sm">
                <details class="group bg-white/5 p-4 rounded-2xl border border-white/10">
                  <summary class="flex items-center justify-between gap-3 cursor-pointer list-none">
                    <a href="mailto:elizabeth@vocacion.net"
                      class="inline-flex items-center gap-2 text-sm font-black text-sky-300 hover:underline"><i
                        class="ph-bold ph-envelope-simple"></i> elizabeth@vocacion.net</a>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-la97-gray group-hover:text-white shrink-0">
                      <span>Teléfonos</span>
                      <i class="ph-bold ph-caret-down transition-transform group-open:rotate-180"></i>
                    </span>
                  </summary>
                  <div class="mt-3 pt-3 border-t border-white/10">
                    <a href="https://wa.me/5491144222641" target="_blank" rel="noopener"
                      class="inline-flex items-center gap-1.5 bg-la97-blue hover:bg-white hover:text-la97-navy text-white text-xs font-black px-3.5 py-2 rounded-xl transition-colors">
                      <i class="ph-bold ph-whatsapp-logo text-base"></i><span>+54 9 11 4422-2641</span>
                    </a>
                  </div>
                </details>

                <details class="group bg-white/5 p-4 rounded-2xl border border-white/10">
                  <summary class="flex items-center justify-between gap-3 cursor-pointer list-none">
                    <a href="mailto:claudia@vocacion.net"
                      class="inline-flex items-center gap-2 text-sm font-black text-sky-300 hover:underline"><i
                        class="ph-bold ph-envelope-simple"></i> claudia@vocacion.net</a>
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-la97-gray group-hover:text-white shrink-0">
                      <span>Teléfonos</span>
                      <i class="ph-bold ph-caret-down transition-transform group-open:rotate-180"></i>
                    </span>
                  </summary>
                  <div class="mt-3 pt-3 border-t border-white/10">
                    <a href="https://wa.me/5491144222787" target="_blank" rel="noopener"
                      class="inline-flex items-center gap-1.5 bg-la97-blue hover:bg-white hover:text-la97-navy text-white text-xs font-black px-3.5 py-2 rounded-xl transition-colors">
                      <i class="ph-bold ph-whatsapp-logo text-base"></i><span>+54 9 11 4422-2787</span>
                    </a>
                  </div>
                </details>
              </div>
            </div>
          </div>
        </div>

        <!-- Direct Listener & Studio Line Banner -->
        <div
          class="mt-8 mk-glass rounded-3xl p-8 border-t-4 border-t-la97-red flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div>
            <span class="bg-la97-red text-white text-xs font-black px-3 py-1 rounded uppercase">LÍNEA DE OYENTES EN
              VIVO</span>
            <h2 class="text-2xl font-black text-white mt-3">¿Querés comunicarte con el estudio?</h2>
            <p class="text-sm text-la97-gray mt-1">Mandanos tu mensaje, pedí tu tema o participá en los sorteos diarios.
            </p>
          </div>
          <div class="flex flex-wrap gap-3">
            <a href="https://wa.me/5492236150000" target="_blank" rel="noopener"
              class="inline-flex items-center gap-2 bg-white text-la97-navy hover:bg-sky-300 font-black text-xs uppercase tracking-wider px-5 py-3 rounded-xl transition-colors">
              <span>💬 Aire Oyentes: 223 615-0000</span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
      (function () {
        const audio = document.getElementById('la97Audio');
        const topPlayMirrorBtn = document.getElementById('topPlayMirrorBtn');
        const topPlayMirrorText = document.getElementById('topPlayMirrorText');

        if (topPlayMirrorBtn && audio) {
          topPlayMirrorBtn.addEventListener('click', () => {
            if (audio.paused) {
              const s = audio.src;
              audio.src = '';
              audio.src = s;
              audio.play().catch(console.warn);
            } else {
              audio.pause();
            }
          });
        }
        if (audio && topPlayMirrorText) {
          audio.addEventListener('play', () => { topPlayMirrorText.textContent = 'PAUSAR 97.3'; });
          audio.addEventListener('pause', () => { topPlayMirrorText.textContent = 'EN VIVO 97.3'; });
        }
      })();
  </script>

<?php get_footer(); ?>
