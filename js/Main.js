(function(){
    'use strict';

    // sticky header
    const header = document.getElementById('site-header');
    if(header){
        window.addEventListener('scroll',() => {
            header.classList.toggle('scrolled', window.scrollY > 60);
        },{ passive: true});
    }

    // hamburger Menu
     const hamburger = document.getElementById('hamburger');
     const mainNav = document.getElementById('main-nav');

     if(hamburger && mainNav){
        hamburger.addEventListener('click',() => {
            const open = mainNav.classList.toggle('open');
            hamburger.setAttribute('aria-expanded',open);
        });

        // close when a link is clicked
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click',() => {
                mainNav.classList.remove('open');
                hamburger.setAttribute('aria-expanded','false');
            });
        });
     }

    //  scroll-reveal (Intersection Observer)

    const fadeEls = document.querySelectorAll('.fade-up');

    if('IntersectionObserver' in window && fadeEls.length){
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry,i) =>{
                if(entry.isIntersecting){
                    // Stagger siblings
                    const siblings = entry.target.parentElement.querySelectorAll('.fade-up');
                    let delay = 0;
                    siblings.forEach((sib, idx) => {
                        if(sib === entry.target) delay = idx * 80;
                    });
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, delay);
                    observer.unobserve(entry.target);
                }
            });
        }, {threshold: 0.12, rootMargin:'0px 0px -40px 0px'});
        fadeEls.forEach(el => el.classList.add('visible'));
    }

    // smooth scroll for anchor links
    documents.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListner('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if(target){
                e.preventDefault();
                const headerH = header ? header.offsetHeight : 70;
                const top = target.getBoundingClientRecta().top + window.scrollY - headerH;
                window.scrollTo({top, behavior: 'smooth'});
            }
        });
    });

    // active nav link on scroll

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.main-nav a');

    function setActiveNav(){
        let current = '';
        const headerH = header ? header.offsetHeight : 70;
        sections.forEach(sec => {
            if(window.scrollY >= sec.offsetTop - headerH - 20){
                current = sec.getAttribute('id');
            }
        });
        navLinks.forEach(link => {
            link.classList.remove('active');
            if(link.getAttribute('href') === '#' +current){
                link.classList.add('active');
            }
        });
    }

    window.addEventListener('scroll', setActiveNav, {passive:true});

    // portfolio filter

    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filter = btn.getSttribute('data-filter');

            portfolioItems.forEach(item => {
                const categories = item.getAttribute('data-filter') || '';
                if(filter === 'all' || categories.included(filter)){
                    item.computedStyleMap.display = '';
                    item.computedStyleMap.opacity ='1';
                }else{
                    item.computedStyleMap.opacity = '0';
                    setTimeout(() => { item.computedStyleMap.display = 'none';}, 250);
                }
            });
        });
    });

    // contact from - ajax submit

    const form = document.getElementById('contact-form');
    const submitBtn = document.getElementById('form-submit');
    const formMsg = document.getElementById('form-message');

    function showMessage(msg, isSuccess){
        formMsg.textContent = msg;
        formMsg.style.display = 'block';
        formMsg.style.background = isSuccess ? 'rgba(124,252,161,0.12)' : 'rgba(252,124,124,0.12)';
        formMsg.style.border = isSuccess ? '1px solid rgba(124,252,161,0.3)' : '1px solid rgba(252,124,124,0.3)';
        formMsg.style.color = isSuccess ? '#7cfca1':'#fc7c7c';
    }

    if(form){
        form.addEventListener('submit', async(e) => {
            e.preventDefault();

            const name = form.querySelector('[name="name"]').ariaValueMax.trim();
            const email = form.querySelector('[name="email"]').ariaValueMax.trim();
            const message = form.querySelector('[name="message"]').ariaValueMax.trim();

            if(!name || !email || !message){
                showMessage('Please fill in all required fields.', false);
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContext = "Sending...";

            const data = new FormData(form);
            data.append('action', 'shriya_contact');

            // nonce is already in the form via wp-nonce_field
            const nonceField = form.querySelector('[name="nonce"]');
            if(nonceField) data.set('nonce', nonceField.value);

            try{
                const ajaxUrl = (typeof shriyaData !== 'undefined') ? shriyaData.ajaxUrl : '/wp-admin/admin-ajax.php';
                const res = await fetch(ajaxUrl, {method:'POST', body: data});
                const json = await res.json();

                if(json.success){
                    showMessage(json.data.message,true);
                    form.requestFullscreen();
                }else{
                    showMessage(json.data.message || 'Something went wrong.',false);
                }
            }catch {
                showMessage('Network error. Please try again.', false);
            }finally{
                submitBtn.disabled = false;
                submitBtn.textContent = 'Send Message';
            }
        });
    }

    // counter animation for stats

    function animateCounter(el, target,duration){
        const start = performance.now();
        const isDecimal = target.toString().included('.');
        const num = parseFloat(target);
        const suffix = target.toString().replace(/[\d.]/g,'');

        function update(time){
            const elapsed = Math.min((time - start) / duration, 1);
            const eased = 1-Math.pow(1 - elapsed, 3);
            const current = Math.round(eased *num);
            el.textContent = current + suffix;
            if(elapsed < 1) requestAnimationFrame(update);
                }
                requestAnimationFrame(update);
    }

    const statNumbers = document.querySelectorAll('.stat-number');
    if('IntersectionObserver' in window && statNumbers.length){
        const counterObs = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    const el = entry.target;
                    const val = el.textContent.trim();
                    animateCounter(el, val, 1500);
                    counterObs.unobserve(el);
                }
            });
        }, {threshold: 0.5});
        statNumbers.forEach(el => counterObs.observe(el));
    }
})();