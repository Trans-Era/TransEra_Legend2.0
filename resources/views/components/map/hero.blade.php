{{-- Page Contact : informations + carte à gauche, formulaire à droite (envoi via EmailJS, voir resources/js/components/email) --}}
<div class="tel-wrap" style="padding-bottom: 90px">
    <header class="tel-pagehead">
        <span class="tel-tag">[ CONTACT ]</span>
        <h1>Parlons de votre <span class="tel-red">prochaine location</span></h1>
        <p class="tel-lead">Vous cherchez à louer une Mustang ou une autre voiture américaine ? Posez-nous votre question, nous y répondrons dans les plus brefs délais.</p>
    </header>

    <div class="tel-contact">
        <div class="tel-contact-info">
            <div class="tel-panel tel-corners" style="padding: 28px">
                <h2 class="tel-contact-h">[ NOUS JOINDRE ]</h2>
                <dl class="tel-dl">
                    <div><dt>DÉLAI DE RÉPONSE</dt><dd>2 jours en moyenne</dd></div>
                    <div><dt>DEMANDES URGENTES</dt><dd><a href="tel:+33766713269">+33 7 66 71 32 69</a></dd></div>
                    <div><dt>ADRESSE</dt><dd><a href="https://www.google.com/maps/search/?api=1&amp;query=Trans+Era+Legend+10+Rue+du+Lorguillon+54750+Trieux" target="_blank" rel="noopener">10 Rue du Lorguillon, 54750 Trieux</a></dd></div>
                    <div><dt>ZONES</dt><dd>Nancy · Metz · Thionville · Strasbourg · Luxembourg</dd></div>
                </dl>
            </div>
            <div class="tel-panel tel-map">
                <iframe title="Carte : Trans Era Legend, 10 Rue du Lorguillon, 54750 Trieux" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?hl=fr&amp;q=Trans%20Era%20Legend%2C%2010%20Rue%20du%20Lorguillon%2C%2054750%20Trieux&amp;ie=UTF8&amp;t=&amp;z=14&amp;iwloc=B&amp;output=embed"></iframe>
            </div>
        </div>

        <form class="tel-panel tel-form" onsubmit="event.preventDefault(); sendMail()">
            <h2 class="tel-contact-h">[ ENVOYER UN MESSAGE ]</h2>
            <label for="email">VOTRE ADRESSE MAIL</label>
            <input id="email" type="email" name="email" autocomplete="email" required placeholder="vous@exemple.fr">
            <label for="body">VOTRE MESSAGE</label>
            <textarea id="body" name="body" rows="7" required placeholder="Le véhicule, les dates, la ville…"></textarea>
            <button type="submit" class="tel-btn fill">ENVOYER LE MESSAGE ▸</button>
        </form>
    </div>
</div>
