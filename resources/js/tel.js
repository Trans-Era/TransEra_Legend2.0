/**
 * Charte « Trans Era Legend » (piste B) : écran de chargement, ambiance sonore,
 * alternance des voitures de l'accueil, fond qui s'assombrit au défilement,
 * menu mobile. Styles : resources/css/tel.css
 */

const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const $ = (id) => document.getElementById(id);

/* ------------------------------------------------------------------ *
 * Ambiance sonore générée par le navigateur (aucun fichier audio) :
 * nappe d'accords lente + notes de « cloche » éparses + souffle de route,
 * dans une grande réverbération.
 * ------------------------------------------------------------------ */
const VOLUME = 0.014; // très léger
const CHORD_LEN = 8; // secondes par accord
const CHORDS = [ // La m9 → Fa maj7 → Do maj7 → Sol 6 (Hz)
    [110.0, 164.8, 196.0, 246.9, 261.6],
    [87.3, 130.8, 164.8, 220.0, 261.6],
    [130.8, 164.8, 196.0, 246.9, 329.6],
    [98.0, 146.8, 196.0, 246.9, 329.6],
];
const BELLS = [440, 523.3, 587.3, 659.3, 784, 880, 1046.5]; // pentatonique de La mineur
const PREF_KEY = 'tel-sound';

let audio = null;
let soundOn = false;
let pausedByTab = false;

function makeReverb(ctx) {
    const len = ctx.sampleRate * 4;
    const buf = ctx.createBuffer(2, len, ctx.sampleRate);
    for (let c = 0; c < 2; c++) {
        const d = buf.getChannelData(c);
        for (let i = 0; i < len; i++) d[i] = (Math.random() * 2 - 1) * Math.pow(1 - i / len, 3);
    }
    const conv = ctx.createConvolver();
    conv.buffer = buf;
    return conv;
}

function createAudio() {
    const Ctx = window.AudioContext || window.webkitAudioContext;
    if (!Ctx) return null;
    const ctx = new Ctx();
    const master = ctx.createGain();
    master.gain.value = 0;
    master.connect(ctx.destination);

    const reverb = makeReverb(ctx);
    const wet = ctx.createGain();
    wet.gain.value = 0.8;
    reverb.connect(wet);
    wet.connect(master);

    const padBus = ctx.createBiquadFilter();
    padBus.type = 'lowpass';
    padBus.frequency.value = 1400;
    const padGain = ctx.createGain();
    padGain.gain.value = 0.5;
    padBus.connect(padGain);
    padGain.connect(master);
    padGain.connect(reverb);

    // Souffle de route : bruit brun très filtré
    const nb = ctx.createBuffer(1, ctx.sampleRate * 2, ctx.sampleRate);
    const nd = nb.getChannelData(0);
    let last = 0;
    for (let i = 0; i < nd.length; i++) {
        last = (last + 0.02 * (Math.random() * 2 - 1)) / 1.02;
        nd[i] = last * 3.5;
    }
    const noise = ctx.createBufferSource();
    noise.buffer = nb;
    noise.loop = true;
    const nf = ctx.createBiquadFilter();
    nf.type = 'lowpass';
    nf.frequency.value = 320;
    const ng = ctx.createGain();
    ng.gain.value = 0.08;
    noise.connect(nf);
    nf.connect(ng);
    ng.connect(master);
    noise.start();

    return { ctx, master, reverb, padBus, next: ctx.currentTime + 0.1, chord: 0, timer: null };
}

function playChord(t) {
    const { ctx, padBus } = audio;
    CHORDS[audio.chord % CHORDS.length].forEach((f) => {
        [-4, 4].forEach((cents, j) => {
            const o = ctx.createOscillator();
            const g = ctx.createGain();
            o.type = j ? 'triangle' : 'sine';
            o.frequency.value = f;
            o.detune.value = cents;
            g.gain.setValueAtTime(0, t);
            g.gain.linearRampToValueAtTime(0.06, t + 2.5);
            g.gain.setValueAtTime(0.06, t + CHORD_LEN - 1);
            g.gain.linearRampToValueAtTime(0, t + CHORD_LEN + 2.5);
            o.connect(g);
            g.connect(padBus);
            o.start(t);
            o.stop(t + CHORD_LEN + 3);
        });
    });
    audio.chord++;
}

function playBell(t) {
    const { ctx, master, reverb } = audio;
    const f = BELLS[Math.floor(Math.random() * BELLS.length)];
    const o = ctx.createOscillator();
    const o2 = ctx.createOscillator();
    const g = ctx.createGain();
    const g2 = ctx.createGain();
    const dry = ctx.createGain();
    o.type = 'sine';
    o.frequency.value = f;
    o2.type = 'sine';
    o2.frequency.value = f * 2.01;
    g.gain.setValueAtTime(0, t);
    g.gain.linearRampToValueAtTime(0.05, t + 0.02);
    g.gain.exponentialRampToValueAtTime(0.0001, t + 3.5);
    g2.gain.value = 0.25;
    dry.gain.value = 0.3;
    o.connect(g);
    o2.connect(g2);
    g2.connect(g);
    g.connect(reverb);
    g.connect(dry);
    dry.connect(master);
    o.start(t);
    o2.start(t);
    o.stop(t + 3.6);
    o2.stop(t + 3.6);
}

// Planifie la musique un peu en avance (fiable même si l'onglet ralentit)
function schedule() {
    const now = audio.ctx.currentTime;
    if (audio.next < now) audio.next = now + 0.1;
    while (audio.next < now + 1.5) {
        playChord(audio.next);
        [1.5, 3.8, 5.2, 7].forEach((dt) => {
            if (Math.random() < 0.55) playBell(audio.next + dt + Math.random() * 0.4);
        });
        audio.next += CHORD_LEN;
    }
}

function setSoundUi(on) {
    soundOn = on;
    document.querySelectorAll('[data-tel-sound]').forEach((btn) => {
        btn.classList.toggle('on', on);
        btn.setAttribute('aria-pressed', on ? 'true' : 'false');
        btn.setAttribute('aria-label', on ? 'Couper l\'ambiance sonore' : 'Activer l\'ambiance sonore');
    });
}

function startSound() {
    if (!audio) audio = createAudio();
    if (!audio) return;
    const { ctx, master } = audio;
    ctx.resume();
    clearInterval(audio.timer);
    schedule();
    audio.timer = setInterval(schedule, 500);
    master.gain.cancelScheduledValues(ctx.currentTime);
    master.gain.setTargetAtTime(VOLUME, ctx.currentTime, 1.5);
    setSoundUi(true);
}

function stopSound(keepState = false) {
    if (audio) {
        const { ctx, master } = audio;
        master.gain.cancelScheduledValues(ctx.currentTime);
        master.gain.setTargetAtTime(0, ctx.currentTime, 0.25);
        clearInterval(audio.timer);
        setTimeout(() => { if (!soundOn || pausedByTab) ctx.suspend(); }, 900);
    }
    if (!keepState) setSoundUi(false);
}

function initSound() {
    document.querySelectorAll('[data-tel-sound]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (soundOn) {
                stopSound();
                localStorage.setItem(PREF_KEY, 'off');
            } else {
                startSound();
                localStorage.removeItem(PREF_KEY);
            }
        });
    });

    // Onglet quitté → fondu et pause ; retour → reprise si le son était actif
    document.addEventListener('visibilitychange', () => {
        if (document.hidden && soundOn) {
            pausedByTab = true;
            stopSound(true);
        } else if (!document.hidden && pausedByTab) {
            pausedByTab = false;
            startSound();
        }
    });

    // Le son démarre dès l'arrivée, très bas. Les navigateurs bloquent tout son
    // tant que le visiteur n'a pas interagi : il part donc tout de suite si le
    // navigateur l'autorise, sinon au premier clic, toucher ou touche du clavier.
    // Coupé lors d'une visite précédente, il reste coupé.
    if (localStorage.getItem(PREF_KEY) === 'off') return;
    startSound();
    const events = ['pointerdown', 'keydown', 'touchstart'];
    const unlock = () => {
        if (soundOn && audio && audio.ctx.state !== 'running' && !document.hidden) audio.ctx.resume();
        events.forEach((ev) => window.removeEventListener(ev, unlock, true));
    };
    events.forEach((ev) => window.addEventListener(ev, unlock, true));
}

/* ------------------------------------------------------------------ *
 * Écran de chargement : ~2 s, seulement à la première visite de la session.
 * ------------------------------------------------------------------ */
function initLoader() {
    const loader = $('tel-loader');
    const reveal = () => document.body.classList.add('tel-ready');
    if (!loader || document.documentElement.classList.contains('tel-no-intro')) {
        reveal();
        return;
    }
    sessionStorage.setItem('tel-intro', '1');
    const fill = $('tel-fill');
    const pct = $('tel-pct');
    let p = reduce ? 100 : 0;
    let timer;
    const done = () => {
        clearInterval(timer);
        loader.classList.add('gone');
        loader.setAttribute('aria-hidden', 'true');
        reveal();
    };
    const tick = () => {
        fill.style.width = p + '%';
        pct.textContent = 'CHARGEMENT ' + p + '%';
        loader.setAttribute('aria-valuenow', p);
        if (p >= 100) {
            clearInterval(timer);
            setTimeout(done, reduce ? 0 : 150);
        }
        p = Math.min(100, p + 1);
    };
    tick();
    if (!reduce) timer = setInterval(tick, 18);
    $('tel-skip')?.addEventListener('click', done);
}

/* ------------------------------------------------------------------ *
 * Accueil : alternance des voitures toutes les 10 secondes.
 * ------------------------------------------------------------------ */
function initHeroCars() {
    const cars = [...document.querySelectorAll('#tel-hero-car figure')];
    if (reduce || cars.length < 2) return;
    let index = 0;
    setInterval(() => {
        if (document.hidden) return;
        const cur = cars[index];
        index = (index + 1) % cars.length;
        const nxt = cars[index];
        cur.classList.remove('on');
        cur.classList.add('out');
        nxt.classList.remove('out');
        nxt.style.transition = 'none';
        nxt.style.transform = 'translateX(70px)';
        void nxt.offsetWidth;
        nxt.style.transition = '';
        nxt.style.transform = '';
        nxt.classList.add('on');
        setTimeout(() => cur.classList.remove('out'), 1300);
    }, 10000);
}

/* ------------------------------------------------------------------ *
 * Fond : s'assombrit quand on descend, pour garder le texte lisible.
 * La vidéo reste figée si l'utilisateur a demandé moins d'animations.
 * ------------------------------------------------------------------ */
function initBackground() {
    const fade = $('tel-fade');
    if (fade) {
        const update = () => fade.style.setProperty('--tel-fade', Math.min(0.7, (window.scrollY / window.innerHeight) * 0.7).toFixed(3));
        window.addEventListener('scroll', update, { passive: true });
        update();
    }
    const video = document.querySelector('.tel-bg video');
    if (video && reduce) video.pause();
}

/* ------------------------------------------------------------------ *
 * Menu mobile
 * ------------------------------------------------------------------ */
function initMobileMenu() {
    const btn = $('tel-burger');
    const panel = $('tel-mobile');
    if (!btn || !panel) return;
    const set = (open) => {
        panel.hidden = !open;
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        document.body.style.overflow = open ? 'hidden' : '';
    };
    btn.addEventListener('click', () => set(panel.hidden));
    panel.addEventListener('click', (e) => { if (e.target.closest('a')) set(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !panel.hidden) set(false); });
}

/* Connexion / Inscription : les phares s'allument au fil de la saisie,
   la voiture démarre à la validation, et clignote en rouge après une erreur. */
function initAuth() {
    const root = document.querySelector('[data-tel-auth]');
    if (!root) return;
    const form = root.querySelector('form');
    const status = root.querySelector('[data-tel-auth-status]');
    const fields = [...form.querySelectorAll('input[required]')];
    const say = (t) => { if (status) status.textContent = t; };

    const update = () => {
        const filled = fields.filter((f) => (f.type === 'checkbox' ? f.checked : f.value.trim() !== '')).length;
        const level = fields.length ? filled / fields.length : 0;
        root.style.setProperty('--tel-lights', level.toFixed(2));
        say(level === 1 ? 'CONTACT : PRÊT' : level > 0 ? 'CONTACT : ' + Math.round(level * 100) + '%' : 'MOTEUR : COUPÉ');
    };
    form.addEventListener('input', update);
    form.addEventListener('change', update);
    update();

    form.querySelectorAll('[data-tel-reveal]').forEach((btn) => {
        const input = document.getElementById(btn.dataset.telReveal);
        btn.addEventListener('click', () => {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'MASQUER' : 'VOIR';
            btn.setAttribute('aria-pressed', String(show));
            btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
        });
    });

    const flashError = () => {
        root.classList.remove('is-error');
        void root.offsetWidth; // relance l'animation si elle vient déjà d'être jouée
        root.classList.add('is-error');
        say('ERREUR // ACCÈS REFUSÉ');
        setTimeout(() => { root.classList.remove('is-error'); update(); }, 1600);
    };
    if (root.hasAttribute('data-error')) flashError();

    // Erreurs reçues en JSON : même rendu que celles affichées par le serveur
    const showErrors = (errors) => {
        form.querySelectorAll('.tel-auth-msg[role="alert"]').forEach((p) => p.remove());
        form.querySelectorAll('[aria-invalid]').forEach((i) => { i.removeAttribute('aria-invalid'); i.removeAttribute('aria-describedby'); });
        Object.entries(errors).forEach(([name, messages]) => {
            const input = form.querySelector(`[name="${name}"]`);
            if (!input) return;
            const msg = document.createElement('p');
            msg.id = `${name}-error`;
            msg.className = 'tel-auth-msg';
            msg.setAttribute('role', 'alert');
            msg.textContent = `ERREUR // ${messages[0]}`;
            (input.closest('.tel-auth-pass') || input).after(msg);
            input.setAttribute('aria-invalid', 'true');
            input.setAttribute('aria-describedby', msg.id);
        });
        form.querySelector('[aria-invalid="true"]')?.focus();
    };

    const wait = (ms) => new Promise((r) => setTimeout(r, reduce ? 0 : ms));
    const button = form.querySelector('[type="submit"]');
    let sent = false;
    form.addEventListener('submit', async (e) => {
        if (sent) return;
        e.preventDefault();
        sent = true;
        root.classList.remove('is-error');
        root.classList.add('is-go');
        say('DÉMARRAGE…');
        button?.setAttribute('disabled', '');

        // Inscription : envoi classique après le démarrage
        if (!form.hasAttribute('data-tel-ajax')) {
            await wait(700);
            form.submit();
            return;
        }

        // Connexion : envoi en arrière-plan, pour ne lancer la sortie que si l'accès est accordé
        let res;
        try {
            [res] = await Promise.all([
                fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } }),
                wait(600),
            ]);
        } catch (err) {
            form.submit(); // réseau capricieux : envoi classique
            return;
        }

        if (res.ok) {
            const { redirect } = await res.json();
            say('ACCÈS AUTORISÉ');
            try { sessionStorage.setItem('tel-arrive', '1'); } catch (err) {}
            root.classList.add('is-out');
            await wait(1500);
            window.location.assign(redirect);
            return;
        }

        if (res.status === 422) {
            const data = await res.json();
            root.classList.remove('is-go');
            showErrors(data.errors || {});
            flashError();
            button?.removeAttribute('disabled');
            sent = false;
            return;
        }

        form.submit(); // jeton expiré (419) ou autre : envoi classique, le serveur gère
    });
}

/* Espace compte : barre latérale escamotable sur mobile */
function initDashMenu() {
    const toggles = document.querySelectorAll('[data-tel-dash-toggle]');
    if (!toggles.length) return;
    const btn = document.querySelector('button[data-tel-dash-toggle]');
    const set = (open) => {
        document.body.classList.toggle('is-dash-open', open);
        btn?.setAttribute('aria-expanded', String(open));
        btn?.setAttribute('aria-label', open ? 'Fermer le menu du compte' : 'Ouvrir le menu du compte');
    };
    toggles.forEach((t) => t.addEventListener('click', () => set(!document.body.classList.contains('is-dash-open'))));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
}

/* Dessine le tunnel. Une seule surface : bien plus fluide que des calques CSS 3D superposés. */
function tunnelPainter(stage, canvas) {
    const g = canvas.getContext('2d');
    const ARCHES = 7, LOOP = 16000, NEAR = 350, DEPTH = 3750, FOCAL = 600;
    const RES = 0.75; // le néon est flou : inutile de dessiner en pleine définition
    const FLOOR = Math.asin(180 / 480); // là où l'arche touche le sol
    const LAYERS = [[54, '#ff2a1f', 0.07], [22, '#ff2a1f', 0.22], [8, '#ff5a4d', 1]];
    let w = 0, h = 0, vx = 0, vy = 0, unit = 1, sx = 0, sy = 0;

    const resize = () => {
        w = canvas.clientWidth; h = canvas.clientHeight;
        canvas.width = Math.round(w * RES); canvas.height = Math.round(h * RES);
        const css = getComputedStyle(stage);
        const len = (name, full) => { const v = css.getPropertyValue(name).trim(); return v.endsWith('%') ? (parseFloat(v) / 100) * full : parseFloat(v); };
        vx = len('--vx', w); vy = len('--vy', stage.clientHeight); unit = len('--a', w) / 1000;
    };

    const draw = (now, mx, my) => {
        sx += (mx - sx) * 0.06; sy += (my - sy) * 0.06;
        g.setTransform(1, 0, 0, 1, 0, 0);
        g.clearRect(0, 0, canvas.width, canvas.height);
        g.lineCap = 'round';
        for (let i = 0; i < ARCHES; i++) {
            const p = (now / LOOP + i / ARCHES) % 1;
            const s = (FOCAL / (FOCAL - NEAR + DEPTH * p)) * unit;
            const fade = p < 0.1 ? p * 10 : 1 - (p - 0.1) / 0.9;
            const x = vx - sx * 26 * s, y = vy - 60 * s - sy * 12 * s;
            g.setTransform(RES, 0, 0, RES, x * RES, y * RES);
            LAYERS.forEach(([width, color, alpha]) => {
                g.globalAlpha = alpha * fade; g.strokeStyle = color; g.lineWidth = width * s;
                g.beginPath(); g.arc(0, 0, 480 * s, Math.PI - FLOOR, 2 * Math.PI + FLOOR); g.stroke();
            });
            // reflet au sol
            g.globalAlpha = 0.1 * fade; g.strokeStyle = '#ff2a1f'; g.lineWidth = 14 * s;
            g.beginPath(); g.arc(0, 360 * s, 480 * s, -FLOOR, Math.PI + FLOOR); g.stroke();
        }
    };
    return { resize, draw };
}

/* Fiche véhicule : tunnel, légère profondeur à la souris, tout en pause hors de l'écran */
function initTunnel() {
    const stage = document.querySelector('[data-tel-stage]');
    const canvas = stage?.querySelector('[data-tel-tunnel]');
    if (!canvas) return;
    const tunnel = tunnelPainter(stage, canvas);
    let mx = 0, my = 0, frame = 0;
    const loop = (now) => { tunnel.draw(now, mx, my); frame = requestAnimationFrame(loop); };
    new ResizeObserver(() => { tunnel.resize(); tunnel.draw(performance.now(), mx, my); }).observe(canvas);
    if (!reduce) {
        new IntersectionObserver(([e]) => {
            cancelAnimationFrame(frame);
            if (e.isIntersecting) frame = requestAnimationFrame(loop);
        }).observe(stage);
    }

    // Tant que la suite de la page n'est pas visible, la scène cache la vidéo de fond : on la coupe
    const video = document.querySelector('.tel-bg video');
    if (stage.nextElementSibling) {
        new IntersectionObserver(([e]) => {
            const hidden = !e.isIntersecting && e.boundingClientRect.top > 0;
            document.body.classList.toggle('tel-bg-off', hidden);
            if (hidden) video?.pause();
            else if (!reduce) video?.play().catch(() => {});
        }).observe(stage.nextElementSibling);
    }

    if (reduce || !window.matchMedia('(hover: hover)').matches) return;
    const move = (x, y) => { mx = x; my = y; stage.style.setProperty('--mx', x.toFixed(3)); stage.style.setProperty('--my', y.toFixed(3)); };
    stage.addEventListener('pointermove', (e) => {
        const r = stage.getBoundingClientRect();
        move(((e.clientX - r.left) / r.width) * 2 - 1, ((e.clientY - r.top) / r.height) * 2 - 1);
    });
    stage.addEventListener('pointerleave', () => move(0, 0));
}

export function initTel() {
    if (!document.body.classList.contains('tel')) return;
    initLoader();
    initSound();
    initHeroCars();
    initBackground();
    initMobileMenu();
    initAuth();
    initDashMenu();
    initTunnel();
}
