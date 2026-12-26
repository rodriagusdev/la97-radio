<?php
/**
 * Template Name: Programación Oficial
 * @package tema-la97
 */
get_header(); ?>

  <main id="main-content" class="flex-1 w-full">
    <style>
      .la97-prog-banner {
        background: linear-gradient(105deg, rgba(11, 22, 38, 0.96) 0%, rgba(17, 38, 66, 0.92) 55%, rgba(10, 20, 34, 0.97) 100%);
      }
      .la97-prog-photo-inner img {
        object-position: 50% 46%;
      }
      .la97-prog-row:not(.is-on-air) .la97-prog-actions {
        display: none !important;
      }
      @keyframes la97WaveFlow {
        0% { transform: translate3d(0, 0, 0); opacity: 0.28; }
        50% { transform: translate3d(110px, 0, 0); opacity: 0.46; }
        100% { transform: translate3d(220px, 0, 0); opacity: 0.28; }
      }
      .la97-prog-row.is-on-air::before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: -220px;
        right: 0;
        pointer-events: none;
        z-index: 0;
        will-change: transform, opacity;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 220 160'%3E%3Cg stroke='%2338bdf8' stroke-width='2.5' stroke-linecap='round'%3E%3Cline x1='10' y1='76' x2='10' y2='84'/%3E%3Cline x1='20' y1='70' x2='20' y2='90'/%3E%3Cline x1='30' y1='60' x2='30' y2='100'/%3E%3Cline x1='40' y1='46' x2='40' y2='114'/%3E%3Cline x1='50' y1='32' x2='50' y2='128'/%3E%3Cline x1='60' y1='48' x2='60' y2='112'/%3E%3Cline x1='70' y1='62' x2='70' y2='98'/%3E%3Cline x1='80' y1='72' x2='80' y2='88'/%3E%3Cline x1='90' y1='64' x2='90' y2='96'/%3E%3Cline x1='100' y1='52' x2='100' y2='108'/%3E%3Cline x1='110' y1='38' x2='110' y2='122'/%3E%3Cline x1='120' y1='54' x2='120' y2='106'/%3E%3Cline x1='130' y1='68' x2='130' y2='92'/%3E%3Cline x1='140' y1='74' x2='140' y2='86'/%3E%3Cline x1='150' y1='64' x2='150' y2='96'/%3E%3Cline x1='160' y1='48' x2='160' y2='112'/%3E%3Cline x1='170' y1='34' x2='170' y2='126'/%3E%3Cline x1='180' y1='50' x2='180' y2='110'/%3E%3Cline x1='190' y1='64' x2='190' y2='96'/%3E%3Cline x1='200' y1='72' x2='200' y2='88'/%3E%3Cline x1='210' y1='76' x2='210' y2='84'/%3E%3C/g%3E%3C/svg%3E");
        background-position: 0 center;
        background-size: 220px 100%;
        background-repeat: repeat-x;
        animation: la97WaveFlow 6s linear infinite;
      }
      @media (min-width: 640px) {
        .la97-prog-banner {
          height: 164px;
        }
        .la97-prog-photo-frame {
          clip-path: polygon(16% 0%, 100% 0%, 100% 100%, 0% 100%);
          background: linear-gradient(180deg, rgba(255, 255, 255, 0.45) 0%, rgba(56, 189, 248, 0.4) 50%, rgba(255, 255, 255, 0.15) 100%);
          padding: 0 0 0 2px;
          height: 100%;
        }
        .la97-prog-photo-inner {
          clip-path: polygon(16% 0%, 100% 0%, 100% 100%, 0% 100%);
        }
      }
    </style>
    <section id="programacion-oficial" class="w-full px-6 lg:px-12 xl:px-16 py-12 lg:py-16 text-white">

      <!-- Open Editorial Header (matching other pages) -->
      <div class="mb-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
        <div class="max-w-3xl">
          <span class="text-xs font-black uppercase tracking-widest text-sky-300">CONTENIDO Y REALIZACIÓN 100% LOCAL</span>
          <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight uppercase mt-1.5">
            PROGRAMACIÓN
          </h1>
          <p class="text-sm sm:text-base text-la97-gray mt-2 leading-relaxed">
            Una programación con identidad local, producida desde nuestros estudios en Mar del Plata y presente durante las 24 horas.
          </p>
        </div>

        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/radiologo_min.webp" alt="La 97! FM 97.3" width="96" height="96"
          class="hidden sm:block w-24 h-24 rounded-full object-cover shadow-xl shrink-0">
      </div>

      <!-- Day Filter Tabs -->
      <div class="flex flex-wrap items-center gap-2 mb-8" role="tablist" aria-label="Filtrar programación por día">
        <button type="button" data-sched-tab="all" class="sched-tab-btn bg-white/15 text-white border border-white/20 text-xs font-black uppercase tracking-wider px-4 py-2.5 rounded-xl transition-colors cursor-pointer">
          Toda la Semana
        </button>
        <button type="button" data-sched-tab="semana" class="sched-tab-btn bg-white/10 hover:bg-white/20 text-white text-xs font-black uppercase tracking-wider px-4 py-2.5 rounded-xl transition-colors cursor-pointer">
          Lunes a Viernes
        </button>
        <button type="button" data-sched-tab="sabado" class="sched-tab-btn bg-white/10 hover:bg-white/20 text-white text-xs font-black uppercase tracking-wider px-4 py-2.5 rounded-xl transition-colors cursor-pointer">
          Sábado
        </button>
        <button type="button" data-sched-tab="domingo" class="sched-tab-btn bg-white/10 hover:bg-white/20 text-white text-xs font-black uppercase tracking-wider px-4 py-2.5 rounded-xl transition-colors cursor-pointer">
          Domingo
        </button>
      </div>

      <!-- Schedule Table Grid -->
      <div class="space-y-10">

        <!-- LUNES A VIERNES -->
        <div data-sched-block="semana" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
          <div class="lg:col-span-3 mk-glass text-white rounded-2xl p-6 border-t-4 border-t-la97-blue lg:sticky lg:top-28">
            <h2 class="text-2xl sm:text-3xl font-black uppercase leading-tight">Lunes a Viernes</h2>
            <p class="text-xs font-bold text-sky-300 uppercase tracking-wider mt-1">24 HS EN VIVO • 97.3 MHz</p>
          </div>
          <div class="lg:col-span-9 space-y-3">
            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="1,2,3,4,5" data-start="6" data-end="9">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    06 A 09 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Bim Bam Bum</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/bimbambum.jpg" alt="Bim Bam Bum" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Marina Gorosito</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">Todo lo que necesitás saber para estar bien informado, acompañado de clásicos cargados de energía.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/marisa.webp" alt="Marina Gorosito" title="Marina Gorosito" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="1,2,3,4,5" data-start="9" data-end="13">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    09 A 13 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Ranking 40 x 40</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/40x40.jpg" alt="Ranking 40 x 40" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Eugenia Martinez y Christian Carballo</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">El listado de los 40 éxitos más votados, ¡arriba la energía! A jugar y divertirnos.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/christian.webp" alt="Eugenia Martinez y Christian Carballo" title="Eugenia Martinez y Christian Carballo" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="1,2,3,4,5" data-start="13" data-end="18">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    13 A 18 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Música Express</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/musicaexpress.jpg" alt="Música Express" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Gerardo Reboredo</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">La tarde es más entretenida cuando escuchamos música juntos y participamos por premios increíbles.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/gerardo.webp" alt="Gerardo Reboredo" title="Gerardo Reboredo" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="1,2,3,4,5" data-start="18" data-end="24">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    18 A 24 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">El Regreso - Top Ten - La Noche</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/elregreso.jpg" alt="El Regreso - Top Ten - La Noche" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Pablo Larsen</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">La compañía ideal para finalizar la jornada con El Regreso, las 10 más votadas del Top Ten y la selección de La Noche.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/pablolarsen.webp" alt="Pablo Larsen" title="Pablo Larsen" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SÁBADO -->
        <div data-sched-block="sabado" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start pt-6 border-t border-white/15">
          <div class="lg:col-span-3 mk-glass text-white rounded-2xl p-6 border-t-4 border-t-la97-red lg:sticky lg:top-28">
            <h2 class="text-2xl sm:text-3xl font-black uppercase leading-tight">Sábado</h2>
            <p class="text-xs font-bold text-sky-300 uppercase tracking-wider mt-1">FIN DE SEMANA • 97.3 MHz</p>
          </div>
          <div class="lg:col-span-9 space-y-3">
            <div class="mk-sched-row la97-prog-row mk-glass rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-5 transition-all" data-days="6" data-start="0" data-end="7">
              <div class="flex items-start sm:items-center gap-4 sm:gap-5 flex-1 min-w-0">
                <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/latrasnoche.jpg" alt="La Trasnoche de La 97" width="56" height="56" class="w-14 h-14 rounded-xl object-cover border border-white/15 shrink-0">
                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs sm:text-sm font-black text-sky-300 tracking-wide">00 A 07HS.</span>
                    </div>
                  <h3 class="text-lg sm:text-xl font-black text-white leading-snug">La Trasnoche de La 97!</h3>
                  <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-relaxed">La mejor música para acompañarte.</p>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="6" data-start="7" data-end="10">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    07 A 10 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Superclásicos</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/superclasicos.jpg" alt="Superclásicos" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Eugenia Martinez</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">Éxitos indiscutibles que jamás nos cansamos de escuchar. Un repaso de la mejor música desde los 80' en adelante.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/eugenia.webp" alt="Eugenia Martinez" title="Eugenia Martinez" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="6" data-start="10" data-end="14">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    10 A 14 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Ranking 40 x 40</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/40x40.jpg" alt="Ranking 40 x 40" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Eugenia Martinez</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">El listado de los 40 éxitos más votados. ¡Arriba la energía! ¡Llegó el fin de semana! ¡A distendernos, jugando y bailando!</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/eugenia.webp" alt="Eugenia Martinez" title="Eugenia Martinez" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="6" data-start="14" data-end="20">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    14 A 20 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Música Express de Fin de Semana</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/musicaexpress.jpg" alt="Música Express de Fin de Semana" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Silvana Debenedetti</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">La tarde es más entretenida cuando escuchamos música juntos y participamos por premios increíbles.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/silvana.webp" alt="Silvana Debenedetti" title="Silvana Debenedetti" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- DOMINGO -->
        <div data-sched-block="domingo" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start pt-6 border-t border-white/15">
          <div class="lg:col-span-3 mk-glass text-white rounded-2xl p-6 border-t-4 border-t-la97-blue lg:sticky lg:top-28">
            <h2 class="text-2xl sm:text-3xl font-black uppercase leading-tight">Domingo</h2>
            <p class="text-xs font-bold text-sky-300 uppercase tracking-wider mt-1">CLÁSICOS & COMPAÑÍA</p>
          </div>
          <div class="lg:col-span-9 space-y-3">
            <div class="mk-sched-row la97-prog-row la97-prog-banner rounded-2xl overflow-hidden flex flex-col sm:flex-row sm:items-stretch justify-between transition-all border border-white/15 shadow-xl relative" data-days="0" data-start="8" data-end="15">
              <div class="px-5 py-3.5 sm:px-6 sm:py-3 flex-1 min-w-0 flex flex-col justify-center relative z-10">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                  <span class="inline-flex items-center gap-1.5 bg-cyan-400 text-[#071629] text-xs font-black px-3 py-1 rounded-full tracking-wide shadow-[0_0_16px_rgba(34,211,238,0.45)]">
                    08 A 15 HS.
                  </span>
                  <span class="la97-prog-actions inline-flex items-center"></span>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <h3 class="text-xl sm:text-2xl font-black text-white uppercase tracking-tight leading-none">Superclásicos</h3>
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/superclasicos.jpg" alt="Superclásicos" width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-white/25 shadow-lg shrink-0">
                </div>
                <div class="flex items-center gap-1.5 text-xs sm:text-sm font-bold text-sky-300 uppercase tracking-wide mt-1">
                  <span class="text-white/75 font-semibold normal-case">con</span>
                  <span>Marina Gorosito</span>
                </div>
                <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-snug">Disfrutemos juntos de nuestros recuerdos, te proponemos un recorrido por los éxitos desde los 80' en adelante.</p>
              </div>
              <div class="la97-prog-photo-frame relative z-10 h-44 sm:h-full sm:w-72 md:w-80 shrink-0">
                <div class="la97-prog-photo-inner relative w-full h-full overflow-hidden bg-[#0b1626]">
                  <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/marisa.webp" alt="Marina Gorosito" title="Marina Gorosito" class="w-full h-full object-cover">
                  <div class="absolute inset-0 bg-gradient-to-r from-[#0b1626]/55 via-transparent to-transparent pointer-events-none"></div>
                </div>
              </div>
            </div>

            <div class="mk-sched-row la97-prog-row mk-glass rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-5 transition-all" data-days="0" data-start="15" data-end="22">
              <div class="flex items-start sm:items-center gap-4 sm:gap-5 flex-1 min-w-0">
                <img loading="lazy" decoding="async" src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/img/shows/tardedomingo.jpg" alt="Top Latino - La Tarde del Domingo" width="56" height="56" class="w-14 h-14 rounded-xl object-cover border border-white/15 shrink-0">
                <div class="min-w-0 flex-1">
                  <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs sm:text-sm font-black text-sky-300 tracking-wide">15 A 22HS.</span>
                    </div>
                  <h3 class="text-lg sm:text-xl font-black text-white leading-snug">Top Latino - La Tarde del Domingo</h3>
                  <p class="text-xs sm:text-sm text-la97-gray/90 mt-1.5 leading-relaxed">Las mejores canciones en español y la compañía ideal para disfrutar la tarde del domingo.</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Commercial Banner Slot in Programación (Oculto por defecto hasta que se contrate el espacio) -->
      <div class="hidden mt-12 mk-glass rounded-2xl p-5 sm:px-8 sm:py-6 border border-dashed border-white/20 flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4 text-center md:text-left">
          <span class="bg-white/15 text-white border border-white/20 text-xs font-black px-2.5 py-1 rounded uppercase tracking-wider shrink-0">
            ESPACIO PUBLICITARIO
          </span>
          <div>
            <div class="text-sm sm:text-base font-black text-white">Auspiciá la Programación Oficial de La 97 FM</div>
            <div class="text-xs text-la97-gray">Banner comercial disponible (970 × 120 px) o auspicio exclusivo de programa.</div>
          </div>
        </div>
        <a href="<?php echo esc_url(home_url('/contacto/#formulario-publicidad')); ?>"
          class="bg-la97-blue hover:bg-white hover:text-la97-navy text-white text-xs font-black uppercase tracking-wider px-5 py-2.5 rounded-xl transition-colors shrink-0">
          Publicitá con nosotros →
        </a>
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

      function initScheduleTabs() {
        const tabs = document.querySelectorAll('.sched-tab-btn');
        const blocks = document.querySelectorAll('[data-sched-block]');
        if (!tabs.length || !blocks.length) return;

        tabs.forEach((btn) => {
          if (btn._la97Bound) return;
          btn._la97Bound = true;
          btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-sched-tab');
            tabs.forEach((b) => {
              b.classList.remove('bg-la97-red', 'text-white');
              b.classList.add('bg-white/10', 'text-white');
            });
            btn.classList.remove('bg-white/10', 'text-white');
            btn.classList.add('bg-la97-red', 'text-white');

            blocks.forEach((blk) => {
              const bKey = blk.getAttribute('data-sched-block');
              if (target === 'all' || bKey === target) {
                blk.classList.remove('hidden');
              } else {
                blk.classList.add('hidden');
              }
            });
          });
        });
      }

      function initShowActions() {
        const rows = document.querySelectorAll('.la97-prog-row');
        rows.forEach((row) => {
          if (row._la97ActionsAdded) return;
          row._la97ActionsAdded = true;
          const titleEl = row.querySelector('h3');
          if (!titleEl) return;
          const showName = titleEl.textContent.trim();

          const msgBtn = document.createElement('a');
          msgBtn.href = 'https://wa.me/5492236150000?text=' + encodeURIComponent('Hola La 97! Les escribo por ' + showName + ': ');
          msgBtn.target = '_blank';
          msgBtn.rel = 'noopener';
          msgBtn.className = 'inline-flex items-center gap-1.5 bg-white hover:bg-la97-red text-la97-navy hover:text-white text-xs font-black uppercase tracking-wider px-3 py-2 rounded-xl transition-colors';
          msgBtn.innerHTML = '<i class="ph-bold ph-whatsapp-logo text-sm"></i><span>Mensaje</span>';

          const existingActions = row.querySelector('.la97-prog-actions');
          if (existingActions) {
            existingActions.appendChild(msgBtn);
          } else {
            const actionsWrap = document.createElement('div');
            actionsWrap.className = 'la97-prog-actions flex items-center gap-2 shrink-0';
            actionsWrap.appendChild(msgBtn);
            row.appendChild(actionsWrap);
          }
        });
      }

      initScheduleTabs();
      initShowActions();
      window.addEventListener('la97:page-swapped', () => {
        initScheduleTabs();
        initShowActions();
      });
    })();
  </script>

<?php get_footer(); ?>
