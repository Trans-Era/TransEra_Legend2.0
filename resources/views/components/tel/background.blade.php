{{--
  Fond fixe du site : vidéo de ville la nuit, passée en noir et rouge (filtre CSS),
  trame de points, vignette et quelques traits rouges qui glissent.
  fond.mp4 : 1280 x 720, déjà en noir et blanc, réencodée depuis l'original 4K.
--}}
<div class="tel-bg" aria-hidden="true">
    <video src="{{ asset('video/fond.mp4') }}" autoplay muted loop playsinline preload="metadata"></video>
    <div class="tel-tint"></div>
    <div class="tel-dots"></div>
    <div class="tel-vignette"></div>
    <div class="tel-drift" style="top: 24%; height: 1px; opacity: .35; animation-duration: 14s"><i style="width: 30%"></i></div>
    <div class="tel-drift" style="top: 54%; height: 1px; opacity: .25; animation-duration: 22s; animation-delay: -6s"><i style="width: 45%"></i></div>
    <div class="tel-drift" style="top: 76%; height: 2px; opacity: .2; animation-duration: 18s; animation-delay: -11s"><i style="width: 22%"></i></div>
    <div class="tel-fade" id="tel-fade"></div>
</div>
<div class="tel-frame" aria-hidden="true"></div>
