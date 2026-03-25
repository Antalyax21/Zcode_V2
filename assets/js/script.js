document.addEventListener('DOMContentLoaded', function () {

    // beau petit terminal animé 
    const termBody = document.getElementById('zc-term-body');
    if (termBody) {
        const lines = [
            { t: 'p', v: 'npm run build' },
            { t: 'o', v: '> zcode-project@1.0.0 build' },
            { t: 'o', v: '> Compiling assets...' },
            { t: 'c', v: '// PHP 8.2 · Symfony 7 · MySQL' },
            { t: 'p', v: 'git commit -m "feat: DWWM2024"' },
            { t: 'v', v: '[main 4a2f1c8] feat: DWWM2024' },
            { t: 'v', v: ' 12 files changed, 348 insertions(+)' },
            { t: 'p', v: './deploy.sh production' },
            { t: 'w', v: 'Deploying to zcode-digital-solutions.fr...' },
            { t: 'o', v: 'Build success · SSL OK · Cache purged' },
            { t: 'o', v: 'Site en ligne ✓' },
            { t: 'p', v: '' },
        ];
        const cls = { p: 'zc-t-p', o: 'zc-t-o', c: 'zc-t-c', v: 'zc-t-v', w: 'zc-t-w' };
        const delay = ms => new Promise(r => setTimeout(r, ms));

        async function typeTerminal() {
            for (const l of lines) {
                const div = document.createElement('div');
                if (l.t === 'p') div.innerHTML = '<span class="zc-t-p">$ </span>';
                termBody.appendChild(div);
                const span = document.createElement('span');
                span.className = cls[l.t] || 'zc-t-e';
                div.appendChild(span);
                if (l.t === 'p' && !l.v) {
                    const cur = document.createElement('span');
                    cur.className = 'zc-cursor';
                    div.appendChild(cur);
                    break;
                }
                for (const c of l.v) {
                    span.textContent += c;
                    termBody.scrollTop = 9999;
                    await delay(l.t === 'p' ? 42 : 11);
                }
                await delay(l.t === 'p' ? 300 : 70);
            }
        }
        typeTerminal();
    }

    // reveal quand on scroll
    const revealEls = document.querySelectorAll('.zc-reveal');
    if (revealEls.length) {
        const revealObs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    revealObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(el => revealObs.observe(el));
        // Hero visible immédiatement
        setTimeout(() => {
            document.querySelectorAll('#zc-hero .zc-reveal, .zc-stats-bar.zc-reveal').forEach(el => {
                el.classList.add('visible');
            });
        }, 100);
    }

const pourquoiBg = document.querySelector('.zc-pourquoi-bg');
if (pourquoiBg) {
    gsap.to(pourquoiBg, {
        scrollTrigger: {
            trigger: '#zc-pourquoi',
            start: 'top bottom',
            end: 'bottom top',
            scrub: 1.5
        },
        yPercent: 30,
        ease: 'none'
    });
}

    // compteur animé
    const countEls = document.querySelectorAll('[data-count]');
    if (countEls.length) {
        function animateCount(el) {
            const target = parseInt(el.dataset.count);
            const suffix = el.dataset.suffix || '';
            const duration = 1200;
            const start = performance.now();
            function update(now) {
                const elapsed = now - start;
                const progress = Math.min(elapsed / duration, 1);
                const ease = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(ease * target);
                el.textContent = current.toLocaleString('fr-FR') + suffix;
                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        }
        const countObs = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    animateCount(e.target);
                    countObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.5 });
        countEls.forEach(el => countObs.observe(el));
    }

    // toggle pour les formules abonement ou comptant
    const toggleEl = document.getElementById('zc-toggle');
    if (toggleEl) {
        let mode = 'mensuel';
        const formuleData = {
            essentiel: { apport: 590,  monthly: 49,  months: 12 },
            pro:       { apport: 990,  monthly: 89,  months: 12 },
            business:  { apport: 1490, monthly: 149, months: 12 },
        };
        const fmt     = n => n.toLocaleString('fr-FR') + '€';
        const total   = d => d.apport + d.monthly * d.months;
        const comptant = d => Math.round(total(d) * 0.85);
        const economy = d => total(d) - comptant(d);

        function renderPrices() {
            ['essentiel', 'pro', 'business'].forEach(k => {
                const d = formuleData[k];
                const el = document.getElementById('zc-fp-' + k);
                if (!el) return;
                if (mode === 'mensuel') {
                    el.innerHTML = `<div class="zc-f-apport">${fmt(d.apport)} <span>apport</span></div>
                        <div class="zc-f-monthly">+ ${d.monthly}€/mois × ${d.months}</div>
                        <div class="zc-f-total">Total 12 mois : ${fmt(total(d))}</div>`;
                } else {
                    el.innerHTML = `<div class="zc-f-comptant">${fmt(comptant(d))} <span>comptant</span></div>
                        <div class="zc-f-economy">Économie de ${fmt(economy(d))} vs mensualités</div>`;
                }
            });
        }
        renderPrices();

        toggleEl.addEventListener('click', function () {
            mode = mode === 'mensuel' ? 'comptant' : 'mensuel';
            this.className = 'zc-toggle-track ' + mode;
            const lblM = document.getElementById('zc-lbl-m');
            const lblC = document.getElementById('zc-lbl-c');
            if (lblM) lblM.className = 'zc-toggle-label' + (mode === 'mensuel' ? ' active' : '');
            if (lblC) lblC.className = 'zc-toggle-label' + (mode === 'comptant' ? ' active' : '');
            renderPrices();
        });
    }

    // faq
    document.querySelectorAll('.zc-faq-q').forEach(btn => {
        btn.addEventListener('click', function () {
            const item = this.closest('.zc-faq-item');
            const isOpen = item.classList.contains('open');
            document.querySelectorAll('.zc-faq-item.open').forEach(i => i.classList.remove('open'));
            if (!isOpen) item.classList.add('open');
        });
    });

    // select formule depuis les carte 
    window.zcSelectFormule = function (formule) {
        const select = document.getElementById('zc-select-formule');
        if (!select) return;
        for (let i = 0; i < select.options.length; i++) {
            if (select.options[i].value === formule) {
                select.selectedIndex = i;
                break;
            }
        }
        const contact = document.getElementById('zc-contact');
        if (contact) contact.scrollIntoView({ behavior: 'smooth' });
        setTimeout(() => { select.style.borderColor = '#1a73e8'; }, 600);
        setTimeout(() => { select.style.borderColor = ''; }, 2200);
    };

    // form
    const zcForm = document.getElementById('zc-contact-form');
    if (zcForm) {

        const prenomEl = zcForm.querySelector('input[name="prenom"]');
        const nomEl    = zcForm.querySelector('input[name="nom"]');
        const emailEl  = zcForm.querySelector('input[name="email"]');
        const descEl   = zcForm.querySelector('textarea[name="description"]');
        const typeEl   = zcForm.querySelector('select[name="type_projet"]');

        // span erreurs dun coup flemme 1 par 1 ca cest rapidos
        const errors = {};
        ['prenom', 'nom', 'email', 'type_projet', 'description'].forEach(id => {
            const span = document.createElement('span');
            span.id = 'zcErr_' + id;
            span.style.cssText = 'color:#E24B4A;font-size:12px;display:block;margin-top:4px;';
            const field = zcForm.querySelector(`[name="${id}"]`);
            if (field) field.parentNode.appendChild(span);
            errors[id] = span;
        });
        Object.values(errors).forEach(e => { if (e) e.textContent = ''; });

        const maxDesc = 1000;

        // validation avec regx 
        function validerPrenom(v) { return /^[A-Za-zÀ-ÖØ-öø-ÿ ]{2,30}$/.test(v); }
        function validerNom(v)    { return /^[A-Za-zÀ-ÖØ-öø-ÿ ]{2,40}$/.test(v); }
        function validerEmail(v)  { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }
        function validerDesc(v)   { return v.trim().length >= 20 && v.trim().length <= maxDesc; }

        // jinterdit intentionnelement ces caracteres 
        const interdit = /[";<>=]/g;
        [prenomEl, nomEl, emailEl, descEl].filter(Boolean).forEach(el => {
            el.addEventListener('input', function () {
                this.value = this.value.replace(interdit, '');
                if (this === descEl) {
                    this.value = this.value.slice(0, maxDesc);
                    let counter = zcForm.querySelector('[data-char-count]');
                    if (!counter) {
                        counter = document.createElement('span');
                        counter.dataset.charCount = true;
                        counter.style.cssText = 'font-size:11px;color:#9aa3b0;display:block;text-align:right;margin-top:3px;';
                        this.parentNode.appendChild(counter);
                    }
                    counter.textContent = `${maxDesc - this.value.length} caractères restants`;
                    counter.style.color = (maxDesc - this.value.length) < 50 ? '#E24B4A' : '#9aa3b0';
                }
            });
        });

        // maj auto 
        [prenomEl, nomEl].filter(Boolean).forEach(el => {
            el.addEventListener('input', function () {
                this.value = this.value.toLowerCase().replace(/\b\w/g, m => m.toUpperCase());
            });
        });

        // le text area il séauto redimensionne
        if (descEl) {
            const hautMin = 80, hautMax = 300;
            descEl.style.cssText += ';resize:none;overflow:hidden;min-height:' + hautMin + 'px';
            descEl.addEventListener('input', function () {
                this.style.height = hautMin + 'px';
                this.style.height = Math.min(this.scrollHeight, hautMax) + 'px';
                this.style.overflow = this.scrollHeight > hautMax ? 'auto' : 'hidden';
            });
        }

        // valide au blur
        function validerInput(el, fn, msg, key) {
            if (!el || !errors[key]) return;
            el.addEventListener('blur', function () {
                if (!this.value.trim()) {
                    errors[key].textContent = 'Ce champ est requis.';
                } else if (!fn(this.value)) {
                    errors[key].textContent = msg;
                } else {
                    errors[key].textContent = '';
                }
            });
        }
        validerInput(prenomEl, validerPrenom, 'Minimum 2 caractères alphabétiques.', 'prenom');
        validerInput(nomEl,    validerNom,    'Minimum 2 caractères alphabétiques.', 'nom');
        validerInput(emailEl,  validerEmail,  'Email invalide.',                     'email');
        validerInput(descEl,   validerDesc,   'Message minimum 20 caractères.',      'description');

        // soumet le form
        zcForm.addEventListener('submit', async function (e) {
            e.preventDefault();

            // reini les erreur et les bordures
            Object.values(errors).forEach(err => { if (err) err.textContent = ''; });
            [prenomEl, nomEl, emailEl, typeEl, descEl].filter(Boolean).forEach(el => {
                el.style.borderColor = '';
            });

            // honey pot contre les satané bot
            if (this.querySelector('[name="honeypot"]')?.value) return;

            let isValid = true;

            if (prenomEl && !validerPrenom(prenomEl.value)) {
                isValid = false;
                prenomEl.style.borderColor = '#E24B4A';
                if (errors.prenom) errors.prenom.textContent = 'Minimum 2 caractères alphabétiques.';
            }
            if (nomEl && !validerNom(nomEl.value)) {
                isValid = false;
                nomEl.style.borderColor = '#E24B4A';
                if (errors.nom) errors.nom.textContent = 'Minimum 2 caractères alphabétiques.';
            }
            if (emailEl && !validerEmail(emailEl.value)) {
                isValid = false;
                emailEl.style.borderColor = '#E24B4A';
                if (errors.email) errors.email.textContent = 'Email invalide.';
            }
            if (typeEl && !typeEl.value) {
                isValid = false;
                typeEl.style.borderColor = '#E24B4A';
                if (errors.type_projet) errors.type_projet.textContent = 'Veuillez sélectionner un type de projet.';
            }
            if (descEl && !validerDesc(descEl.value)) {
                isValid = false;
                descEl.style.borderColor = '#E24B4A';
                if (errors.description) errors.description.textContent = 'Message minimum 20 caractères.';
            }

            if (!isValid) return;

            const submitBtn = this.querySelector('.zc-submit');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Envoi en cours...';
            }

            try {
                const res = await fetch('contact.php', { method: 'POST', body: new FormData(this) });
                const data = await res.json();

                if (data.success) {
                    zcForm.innerHTML = `
                        <div style="text-align:center;padding:40px 20px;">
                            <div style="width:56px;height:56px;background:#D1FAE5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 13l4 4L19 7" stroke="#059669" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                            <p style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;color:#0d1117;margin-bottom:8px;">Message envoyé !</p>
                            <p style="font-size:14px;color:#5a6475;">Je vous réponds sous 24h maximum.</p>
                        </div>`;
                } else {
                    alert('Erreur : ' + data.message);
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Envoyer ma demande →';
                    }
                }
            } catch (err) {
                console.error('Erreur réseau:', err);
                alert('Erreur réseau. Réessayez ou contactez-moi par email.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Envoyer ma demande →';
                }
            }
        });
    }

    console.log('le js est chargé = no soucis');

}); 

