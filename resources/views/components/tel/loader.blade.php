{{--
  Écran de chargement : une Mustang en traits rouges qui roule à l'infini (~2 s).
  Affiché seulement à la première visite de la session (voir resources/js/tel.js).
  Le contenu de la page est déjà dans le HTML dessous : Google le lit normalement.
--}}
<div id="tel-loader" class="tel-loader" role="progressbar" aria-label="Chargement du site" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
  <div class="tel-scene">
    <x-tel.city />
    <x-tel.lamps />
    <p class="tel-title">TRANS ERA LEGEND</p>
    <x-tel.car p="tel-ld" style="position: relative; z-index: 1" />
  </div>
  <div class="tel-progress"><div class="tel-track"><div class="tel-fill" id="tel-fill"></div></div><span id="tel-pct">CHARGEMENT 0%</span></div>
  <button class="tel-skip" id="tel-skip" type="button">PASSER ▸</button>
</div>
