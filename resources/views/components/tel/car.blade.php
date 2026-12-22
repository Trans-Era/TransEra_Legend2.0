{{--
  Mustang dessinée en traits rouges (loader et page de connexion).
  $p préfixe les id SVG pour pouvoir l'afficher deux fois sur la même page.
--}}
@props(['p' => 'tel'])
<svg {{ $attributes->merge(['class' => 'tel-car']) }} viewBox="0 0 800 262" aria-hidden="true">
  <defs>
    <radialGradient id="{{ $p }}-tailglow"><stop offset="0" stop-color="#ff2a1f" stop-opacity=".55"/><stop offset="1" stop-color="#ff2a1f" stop-opacity="0"/></radialGradient>
    <linearGradient id="{{ $p }}-beam" x1="0" x2="1"><stop offset="0" stop-color="#ffffff" stop-opacity=".32"/><stop offset="1" stop-color="#ffffff" stop-opacity="0"/></linearGradient>
    <filter id="{{ $p }}-glow" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="2.2" result="b"/><feMerge><feMergeNode in="b"/><feMergeNode in="SourceGraphic"/></feMerge></filter>
  </defs>
  <path class="tel-beam" d="M745 120 L1010 175 L1010 235 L745 134 Z" fill="url(#{{ $p }}-beam)"/>
  <ellipse cx="58" cy="102" rx="70" ry="28" fill="url(#{{ $p }}-tailglow)"/>
  <line x1="-400" y1="230" x2="1200" y2="230" stroke="#3a0d0b" stroke-width="1.5"/>
  <line class="tel-lane" x1="-400" y1="250" x2="1200" y2="250" stroke="#5a1410" stroke-width="2" stroke-dasharray="70 70"/>
  <g stroke="#ff2a1f" stroke-width="1" opacity=".45">
    <line class="tel-streak" x1="0" y1="216" x2="120" y2="216" style="animation-duration: 2.2s"/>
    <line class="tel-streak" x1="0" y1="40" x2="60" y2="40" style="animation-duration: 3.4s; animation-delay: -1.4s"/>
    <line class="tel-streak" x1="0" y1="240" x2="90" y2="240" style="animation-duration: 2.7s; animation-delay: -.8s"/>
  </g>
  <g class="tel-body" fill="none" stroke="#ff2a1f" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" filter="url(#{{ $p }}-glow)">
    <path fill="#000" d="M50.0 155.1 L54.5 110.1 L68.0 93.6 L72.5 53.1 L90.5 53.1 L126.4 65.1 L211.9 41.1 L270.3 27.6 L355.8 17.2 L405.2 18.7 L450.2 32.1 L499.7 57.6 L526.7 75.6 L585.1 77.1 L648.1 81.6 L697.5 90.6 L715.5 98.1 L738.0 111.6 L742.5 116.1 L747.0 126.6 L750.0 143.1 L747.0 185.0 L736.5 197.0 L711.0 197.0 A69 69 0 1 0 585.2 197.0 L269.0 200.0 A69 69 0 1 0 145.8 200.0 L113.0 203.0 L62.0 182.0 L50.0 159.6 Z"/>
    <path d="M232.9 51.6 L277.8 35.1 L337.8 23.1 L385.8 21.6 L435.2 30.6 L472.7 47.1 L511.7 77.1 L442.7 71.1 L337.8 68.1 L250.9 71.1 Z" stroke-width="1.4"/>
    <path d="M448 30 L452 70" stroke-width="1.2"/>
    <path d="M84 113 Q 300 100 470 92 Q 640 92 742 132" stroke-width="1" opacity=".75"/>
    <path d="M503 80 L509 196" stroke-width="1" opacity=".55"/>
    <path d="M280 190 L578 188" stroke-width="1" opacity=".6"/>
    <path d="M472 68 L478 58 L494 58 L497 68 Z" stroke-width="1.2"/>
    <path class="tel-head" d="M722 116 L748 126" stroke="#fff" stroke-width="3"/>
    <path d="M53 98 L80 101" stroke-width="4"/>
    <path d="M560 82 Q 640 86 700 96" stroke-width="1" opacity=".55"/>
    <path d="M136.9 107.1 Q217.9 87.6 313.8 107.1" stroke-width="1" opacity=".7"/>
    <path d="M532.7 77.1 Q637.6 83.1 715.6 104.1" stroke-width="1" opacity=".6"/>
    <path d="M580.6 105.6 Q646.6 95.1 715.6 113.1" stroke-width="1" opacity=".55"/>
    <path d="M300.3 83.1 Q289.8 143.1 310.8 197.0" stroke-width="1" opacity=".55"/>
    <path d="M349.8 95.1 L376.8 95.1" stroke-width="2.2" opacity=".9"/>
    <path d="M250.9 77.1 Q382.8 68.1 505.7 83.1" stroke-width="1" opacity=".6"/>
    <path d="M559.7 120.6 L580.6 120.6" stroke-width="1.6" opacity=".8"/>
    <path d="M54.5 92.1 L54.5 113.1" stroke-width="2.4" opacity="1"/>
    <path d="M60.5 90.6 L60.5 111.6" stroke-width="2.4" opacity="1"/>
    <path d="M66.5 90.6 L66.5 110.1" stroke-width="2.4" opacity="1"/>
    <path d="M53.0 150.6 Q75.5 182.0 139.9 191.0" stroke-width="1" opacity=".6"/>
    <path d="M712.6 176.0 L748.5 168.5" stroke-width="1.2" opacity=".7"/>
    <path d="M697.6 203.0 L751.5 197.0" stroke-width="1.6" opacity=".8"/>
    <path d="M736.5 137.1 L747.0 164.0" stroke-width="1" opacity=".6"/>
    <path d="M487.7 53.1 Q493.7 65.1 481.7 71.1" stroke-width="1" opacity=".7"/>
    <path d="M271.9 203.0 L580.6 203.0" stroke-width="1" opacity=".5"/>
    <ellipse cx="101.0" cy="203.0" rx="6" ry="3" stroke-width="1.2"/>
    <path d="M241.9 65.1 Q367.8 29.1 499.7 62.1" stroke-width=".8" opacity=".5"/>
    <path d="M442.7 29.1 L445.7 69.6" stroke-width="1" opacity=".6"/>
    <path d="M262.9 35.1 Q352.8 14.1 442.7 17.1" stroke-width=".8" opacity=".45"/>
    <path d="M104.0 57.6 Q157.9 53.1 232.9 41.1" stroke-width="1" opacity=".6"/>
    <path d="M80.0 53.1 L127.9 56.1" stroke-width="1.2" opacity=".8"/>
    <path d="M622.6 87.6 L670.6 90.6" stroke-width="1.6" opacity=".8"/>
    <path d="M628.6 93.6 L676.6 96.6" stroke-width="1.6" opacity=".8"/>
    <path d="M585.1 131.1 L607.6 128.1" stroke-width="1.4" opacity=".7"/>
    <path class="tel-head" d="M721.6 122.1 L739.5 125.1" stroke="#fff" stroke-width="1" opacity=".8"/>
    <path class="tel-head" d="M721.6 128.1 L739.5 131.1" stroke="#fff" stroke-width="1" opacity=".8"/>
    <path class="tel-head" d="M721.6 134.1 L739.5 137.1" stroke="#fff" stroke-width="1" opacity=".8"/>
    <path d="M739.5 143.1 L745.5 161.0" stroke-width=".8" opacity=".5"/>
    <path d="M65.0 191.0 L127.9 200.0" stroke-width="1" opacity=".6"/>
    <path d="M83.0 197.0 L89.0 209.0" stroke-width=".8" opacity=".5"/>
    <path d="M107.0 200.0 L113.0 212.0" stroke-width=".8" opacity=".5"/>
    <path d="M86.0 137.1 Q92.0 152.1 113.0 158.0" stroke-width=".8" opacity=".5"/>
    <path d="M172.9 128.1 Q367.8 119.1 562.7 128.1" stroke-width=".6" opacity=".35"/>
    <path d="M217.9 161.0 Q397.8 152.1 577.6 161.0" stroke-width=".6" opacity=".3"/>
    <path d="M352.8 56.1 Q442.7 50.1 487.7 62.1" stroke-width=".6" opacity=".4"/>
    <path d="M508.7 84.6 L580.6 87.6" stroke-width=".8" opacity=".5"/>
    <path d="M487.7 197.0 L510.2 197.0" stroke-width="1.6" opacity=".6"/>
    <circle cx="169.9" cy="98.1" r="5" stroke-width=".9" opacity=".6"/>
  </g>
  <g fill="none" stroke="#ff2a1f" filter="url(#{{ $p }}-glow)">
    <g class="tel-wheel"><circle cx="648.1" cy="169.3" r="60" stroke-width="2" fill="#000"/><circle cx="648.1" cy="169.3" r="53" stroke-width=".8" opacity=".55"/><circle cx="648.1" cy="169.3" r="44" stroke-width="1.2"/><circle cx="648.1" cy="169.3" r="8" stroke-width="1.2"/><circle cx="648.1" cy="169.3" r="14" stroke-width=".7" opacity=".5"/><path d="M704.1 169.3 L706.2 176.3 M696.6 197.3 L694.9 204.4 M676.1 217.8 L671.1 223.1 M648.1 225.3 L641.1 227.4 M620.1 217.8 L613.0 216.1 M599.6 197.3 L594.3 192.3 M592.1 169.3 L590.0 162.3 M599.6 141.3 L601.3 134.2 M620.1 120.8 L625.1 115.5 M648.1 113.3 L655.1 111.2 M676.1 120.8 L683.2 122.5 M696.6 141.3 L701.9 146.3" stroke-width=".8" opacity=".6"/><path d="M657.1 169.3 L690.4 177.0 M656.8 171.5 L685.8 189.9 M650.9 177.9 L653.9 211.9 M648.7 178.3 L640.2 211.6 M640.8 174.6 L609.3 187.9 M639.7 172.6 L605.5 174.8 M640.8 164.0 L618.4 138.2 M642.4 162.4 L629.7 130.4 M650.9 160.7 L668.5 131.4 M652.9 161.7 L679.4 139.8" stroke-width="1"/></g>
    <g class="tel-wheel"><circle cx="207.4" cy="169.3" r="60" stroke-width="2" fill="#000"/><circle cx="207.4" cy="169.3" r="53" stroke-width=".8" opacity=".55"/><circle cx="207.4" cy="169.3" r="44" stroke-width="1.2"/><circle cx="207.4" cy="169.3" r="8" stroke-width="1.2"/><circle cx="207.4" cy="169.3" r="14" stroke-width=".7" opacity=".5"/><path d="M263.4 169.3 L265.5 176.3 M255.9 197.3 L254.2 204.4 M235.4 217.8 L230.4 223.1 M207.4 225.3 L200.4 227.4 M179.4 217.8 L172.3 216.1 M158.9 197.3 L153.6 192.3 M151.4 169.3 L149.3 162.3 M158.9 141.3 L160.6 134.2 M179.4 120.8 L184.4 115.5 M207.4 113.3 L214.4 111.2 M235.4 120.8 L242.5 122.5 M255.9 141.3 L261.2 146.3" stroke-width=".8" opacity=".6"/><path d="M216.4 169.3 L249.7 177.0 M216.1 171.5 L245.1 189.9 M210.2 177.9 L213.2 211.9 M208.0 178.3 L199.5 211.6 M200.1 174.6 L168.6 187.9 M199.0 172.6 L164.8 174.8 M200.1 164.0 L177.7 138.2 M201.7 162.4 L189.0 130.4 M210.2 160.7 L227.8 131.4 M212.2 161.7 L238.7 139.8" stroke-width="1"/></g>
    <path d="M618.1 151 A 35 35 0 0 1 636.1 136" stroke-width="3" opacity=".9"/><path d="M177.4 151 A 35 35 0 0 1 195.4 136" stroke-width="3" opacity=".9"/>
  </g>
</svg>
