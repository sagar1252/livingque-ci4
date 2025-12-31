document.addEventListener('DOMContentLoaded', function() {
    // ========================
    // Keyword Animation
    // ========================
    const paragraphs = document.querySelectorAll('.home-about-content p');
    const keywords = [
        'Premium', 'Turnkey Solutions', 'Elegant Spaces', 'Seamless Execution',
        'thoughtful design', 'superior craftsmanship', 'end-to-end', 'Precision',
        'aesthetics', 'functionality', 'flawless execution', 'tailored', 'long-term value'
    ];

    paragraphs.forEach(p => {
        let text = p.innerHTML;
        keywords.sort((a,b)=>b.length-a.length).forEach(keyword => { // longer first
            const regex = new RegExp(`(${keyword})`, 'gi');
            text = text.replace(regex, '<span class="keyword">$1</span>');
        });
        p.innerHTML = text;
    });

    document.querySelectorAll('.keyword').forEach((keyword, index) => {
        keyword.style.setProperty('--i', index);
    });

    // ========================
    // Card Hover / Touch Effects
    // ========================
    const cards = document.querySelectorAll('.card');
    cards.forEach(card => {
        const icon = card.querySelector('.card-icon');
        if(icon){
            card.addEventListener('mouseenter', () => { if(window.innerWidth > 768) icon.style.transform = 'scale(1.1)'; });
            card.addEventListener('mouseleave', () => { if(window.innerWidth > 768) icon.style.transform = 'scale(1)'; });
        }
        card.addEventListener('touchstart', () => { if(window.innerWidth <= 768) card.style.transform = 'scale(0.98)'; });
        card.addEventListener('touchend', () => { if(window.innerWidth <= 768) card.style.transform = ''; });
    });

    // ========================
    // Counter Animation
    // ========================
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                const counter = entry.target;
                const target = +counter.getAttribute('data-target');
                let count = 0;
                const increment = target / 100;

                const updateCount = () => {
                    count += increment;
                    if(count < target){
                        counter.innerText = `${Math.ceil(count)}+`;
                        requestAnimationFrame(updateCount);
                    } else {
                        counter.innerText = `${target}+`;
                    }
                };
                updateCount();
                counterObserver.unobserve(counter);
            }
        });
    }, {threshold: 0.5});

    counters.forEach(counter => counterObserver.observe(counter));

    // ========================
    // CTA Buttons
    // ========================
    // document.querySelectorAll('.cta-button, .home-about-btn').forEach(button => {
    //     button.addEventListener('click', e => {
    //         e.preventDefault();
    //         alert('Thank you for your interest! This would normally redirect to the contact page.');
    //     });
    // });

    // ========================
    // Parallax Background (Desktop Only)
    // ========================
    const backgroundSection = document.querySelector('.background-section');
    window.addEventListener('scroll', () => {
        if(backgroundSection && window.innerWidth > 768){
            backgroundSection.style.transform = `translate3d(0, ${window.pageYOffset * 0.3}px, 0)`;
        }
    });

    // ========================
    // Responsive Adjustments
    // ========================
    const handleResize = () => {
        if(window.innerWidth <= 768){
            console.log('Mobile view activated');
        } else {
            console.log('Desktop view activated');
        }
    };
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(handleResize, 250);
    });
    handleResize();
});



// Add this to your existing script.js or in a script tag
document.addEventListener('DOMContentLoaded', function() {
  // Animate steps on scroll
  const processSteps = document.querySelectorAll('.home-process-step');
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
      if (entry.isIntersecting) {
        setTimeout(() => {
          entry.target.style.animation = `stepEntrance 0.8s cubic-bezier(0.34, 1.56, 0.64, 1) forwards`;
        }, index * 100);
      }
    });
  }, {
    threshold: 0.2,
    rootMargin: '50px'
  });
  
  processSteps.forEach(step => observer.observe(step));
  
  // Add ripple effect on click
  processSteps.forEach(step => {
    step.addEventListener('click', function(e) {
      const ripple = document.createElement('span');
      const rect = this.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = e.clientX - rect.left - size / 2;
      const y = e.clientY - rect.top - size / 2;
      
      ripple.style.cssText = `
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 215, 0, 0.3);
        transform: scale(0);
        animation: ripple 0.6s linear;
        width: ${size}px;
        height: ${size}px;
        top: ${y}px;
        left: ${x}px;
        pointer-events: none;
      `;
      
      this.appendChild(ripple);
      
      setTimeout(() => {
        ripple.remove();
      }, 600);
    });
  });
});


// FAQ Toggle Functionality
// FAQ Toggle Functionality with Debugging
document.addEventListener('DOMContentLoaded', function () {

  const faqItems = document.querySelectorAll('.home-faq-item');
  if (!faqItems.length) return;

  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');

    if (!question || !answer) return;

    question.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      // Close all
      faqItems.forEach(otherItem => {
        otherItem.classList.remove('active');
        const otherAnswer = otherItem.querySelector('.faq-answer');
        if (otherAnswer) otherAnswer.style.maxHeight = null;
      });

      // Open clicked
      if (!isActive) {
        item.classList.add('active');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });

});



// Testimonials Slider
let startX = 0;
let endX = 0;

slider.addEventListener('touchstart', (e) => {
  startX = e.touches[0].clientX;
});

slider.addEventListener('touchmove', (e) => {
  endX = e.touches[0].clientX;
});

slider.addEventListener('touchend', () => {
  if (startX - endX > 50) {
    nextSlide();
  } else if (endX - startX > 50) {
    prevSlide();
  }
});
