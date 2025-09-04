// Premium interactivity for Dimple Star Transport
(function(){
  const $ = (s, r=document)=> r.querySelector(s);
  const $$ = (s, r=document)=> Array.from(r.querySelectorAll(s));

  // Enhanced Mobile nav toggle with smooth animations
  const toggle = $('.nav-toggle');
  const nav = $('#nav');
  if(toggle && nav){
    toggle.addEventListener('click', (e)=>{
      e.preventDefault();
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      nav.classList.toggle('open');
      document.body.style.overflow = expanded ? '' : 'hidden';
      
      // Add ripple effect to toggle button
      createRipple(e, toggle);
    });
    
    // Close nav when clicking outside
    document.addEventListener('click', (e)=>{
      if(!nav.contains(e.target) && !toggle.contains(e.target) && nav.classList.contains('open')){
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
  }

  // Enhanced scroll reveal with stagger support
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(!prefersReduced && 'IntersectionObserver' in window){
    const io = new IntersectionObserver((entries)=>{
      entries.forEach(e=>{
        if(e.isIntersecting){
          e.target.classList.add('visible');
          
          // Stagger children if applicable
          if(e.target.classList.contains('stagger-children')){
            const children = e.target.children;
            Array.from(children).forEach((child, i)=>{
              setTimeout(()=> child.style.opacity = '1', i * 100);
            });
          }
          
          io.unobserve(e.target);
        }
      });
    }, {threshold: 0.12, rootMargin: '0px 0px -50px 0px'});
    
    $$('.reveal, .stagger-children').forEach(el=> io.observe(el));
  } else {
    $$('.reveal, .stagger-children').forEach(el=> el.classList.add('visible'));
  }

  // Enhanced header with hide/show on scroll
  const header = $('.site-header');
  let lastY = 0;
  let ticking = false;
  
  function updateHeader(){
    const y = window.scrollY || document.documentElement.scrollTop;
    const direction = y > lastY ? 'down' : 'up';
    
    if(header){
      // Glass effect
      header.style.boxShadow = y>2 ? '0 10px 30px rgba(0,0,0,0.35)' : 'none';
      header.style.background = y>2 ? 'rgba(15,18,22,0.85)' : 'rgba(15,18,22,0.6)';
      header.style.backdropFilter = y>2 ? 'blur(20px) saturate(120%)' : 'blur(10px)';
      
      // Hide/show based on scroll direction
      if(y > 200){
        header.style.transform = direction === 'down' ? 'translateY(-100%)' : 'translateY(0)';
      } else {
        header.style.transform = 'translateY(0)';
      }
    }
    lastY = y;
    ticking = false;
  }
  
  window.addEventListener('scroll', ()=>{
    if(!ticking){
      requestAnimationFrame(updateHeader);
      ticking = true;
    }
  }, {passive:true});

  // Advanced button interactions with ripple effects
  function createRipple(e, element){
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = e.clientX - rect.left - size / 2;
    const y = e.clientY - rect.top - size / 2;
    
    ripple.className = 'ripple';
    ripple.style.cssText = `
      position: absolute;
      width: ${size}px;
      height: ${size}px;
      left: ${x}px;
      top: ${y}px;
      background: rgba(255,255,255,0.3);
      border-radius: 50%;
      transform: scale(0);
      animation: rippleEffect 600ms ease-out;
      pointer-events: none;
      z-index: 1;
    `;
    
    element.style.position = 'relative';
    element.style.overflow = 'hidden';
    element.appendChild(ripple);
    
    setTimeout(()=> ripple.remove(), 600);
  }

  // Add ripple to all buttons
  $$('button, .btn, input[type="submit"]').forEach(btn=>{
    btn.addEventListener('click', (e)=> createRipple(e, btn));
  });

  // Enhanced form interactions
  $$('input, textarea, select').forEach(input=>{
    const wrapper = input.closest('.form-group') || input.parentElement;
    
    input.addEventListener('focus', ()=>{
      wrapper.classList.add('focused');
    });
    
    input.addEventListener('blur', ()=>{
      wrapper.classList.remove('focused');
      wrapper.classList.toggle('filled', input.value.length > 0);
    });
    
    // Initial state
    if(input.value) wrapper.classList.add('filled');
  });

  // Card hover effects
  $$('.glass-card, .card-hover').forEach(card=>{
    card.addEventListener('mouseenter', ()=>{
      card.style.transform = 'translateY(-8px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', ()=>{
      card.style.transform = '';
    });
  });

  // Smooth scrolling for anchor links
  $$('a[href^="#"]').forEach(anchor=>{
    anchor.addEventListener('click', function(e){
      e.preventDefault();
      const target = $(this.getAttribute('href'));
      if(target){
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start',
          inline: 'nearest'
        });
      }
    });
  });

  // Progress bar animations
  if('IntersectionObserver' in window){
    const progressObserver = new IntersectionObserver((entries)=>{
      entries.forEach(entry=>{
        if(entry.isIntersecting){
          const bar = entry.target;
          const width = bar.dataset.width || '100%';
          setTimeout(()=> bar.style.width = width, 300);
          progressObserver.unobserve(bar);
        }
      });
    }, {threshold: 0.5});
    
    $$('.progress-bar').forEach(bar=> progressObserver.observe(bar));
  }

  // Loading states for forms
  $$('form').forEach(form=>{
    form.addEventListener('submit', function(){
      const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
      if(submitBtn){
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        
        // Reset after 3 seconds (adjust as needed)
        setTimeout(()=>{
          submitBtn.classList.remove('loading');
          submitBtn.disabled = false;
        }, 3000);
      }
    });
  });

  // Add ripple animation styles
  if(!$('#ripple-styles')){
    const style = document.createElement('style');
    style.id = 'ripple-styles';
    style.textContent = `
      @keyframes rippleEffect {
        to {
          transform: scale(2);
          opacity: 0;
        }
      }
      
      .loading {
        position: relative;
        pointer-events: none;
      }
      
      .loading::after {
        content: '';
        position: absolute;
        inset: 0;
        background: rgba(255,255,255,0.1);
        border-radius: inherit;
        animation: pulse 1.5s infinite;
      }
      
      @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
      }
    `;
    document.head.appendChild(style);
  }

  // Premium Carousel Logic
  const carousel = document.querySelector('.carousel');
  if(carousel){
    const slides = carousel.querySelectorAll('.carousel-slide');
    const indicators = carousel.querySelectorAll('.indicator');
    const leftArrow = carousel.querySelector('.carousel-arrow.left');
    const rightArrow = carousel.querySelector('.carousel-arrow.right');
    let current = 0;
    let timer;

    function showSlide(idx){
      slides.forEach((slide,i)=>{
        slide.classList.toggle('active', i===idx);
      });
      indicators.forEach((ind,i)=>{
        ind.classList.toggle('active', i===idx);
      });
      current = idx;
    }

    function nextSlide(){
      showSlide((current+1)%slides.length);
    }
    function prevSlide(){
      showSlide((current-1+slides.length)%slides.length);
    }

    rightArrow.addEventListener('click', ()=>{
      nextSlide();
      resetTimer();
    });
    leftArrow.addEventListener('click', ()=>{
      prevSlide();
      resetTimer();
    });
    indicators.forEach((ind,i)=>{
      ind.addEventListener('click', ()=>{
        showSlide(i);
        resetTimer();
      });
    });

    function resetTimer(){
      clearInterval(timer);
      timer = setInterval(nextSlide, 5000);
    }
    showSlide(0);
    timer = setInterval(nextSlide, 5000);
  }
})();
