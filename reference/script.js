'use strict';

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Sticky Navbar Logic ---
    const navbar = document.getElementById('navbar');
    
    const handleScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    // Use debounce-like throttle for scroll performance
    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            window.requestAnimationFrame(() => {
                handleScroll();
                ticking = false;
            });
            ticking = true;
        }
    });

    // --- 2. Mobile Menu Toggle ---
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navLinks = document.querySelector('.nav-links');
    const links = document.querySelectorAll('.nav-link');

    const toggleMenu = () => {
        mobileBtn.classList.toggle('active');
        navLinks.classList.toggle('active');
        
        // Accessibility
        const isExpanded = mobileBtn.classList.contains('active');
        mobileBtn.setAttribute('aria-expanded', isExpanded);
    };

    mobileBtn.addEventListener('click', toggleMenu);

    // Close menu when clicking a link
    links.forEach(link => {
        link.addEventListener('click', () => {
            if (navLinks.classList.contains('active')) {
                toggleMenu();
            }
        });
    });

    // --- 3. Smooth Scroll for Anchors ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                // Offset for fixed header
                const headerOffset = 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    // --- 4. Intersection Observer for Fade-in Animations ---
    const fadeElements = document.querySelectorAll('.fade-in-up');
    
    const fadeObserverOptions = {
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };

    const fadeObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, fadeObserverOptions);

    fadeElements.forEach(el => fadeObserver.observe(el));

    // --- 5. Number Counter Animation ---
    const counters = document.querySelectorAll('.counter');
    const counterSection = document.getElementById('counter-section');
    let hasCounted = false;

    const animateCounter = (counter) => {
        const target = +counter.getAttribute('data-target');
        const duration = 2000; // 2 seconds
        const increment = target / (duration / 16); // 60fps approx

        let current = 0;
        
        const updateCount = () => {
            current += increment;
            if (current < target) {
                counter.innerText = Math.floor(current).toLocaleString('id-ID');
                requestAnimationFrame(updateCount);
            } else {
                counter.innerText = target.toLocaleString('id-ID');
            }
        };

        updateCount();
    };

    const counterObserver = new IntersectionObserver((entries) => {
        const [entry] = entries;
        if (entry.isIntersecting && !hasCounted) {
            counters.forEach(counter => animateCounter(counter));
            hasCounted = true;
        }
    }, { threshold: 0.5 });

    if (counterSection) {
        counterObserver.observe(counterSection);
    }
});

