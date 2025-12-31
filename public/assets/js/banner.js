document.addEventListener('DOMContentLoaded', function() {
    const titles = document.querySelectorAll('.page-title');
    titles.forEach(title => {
        title.style.opacity = '0';
        title.style.transform = 'translateY(15px)';
        setTimeout(() => {
            title.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            title.style.opacity = '1';
            title.style.transform = 'translateY(0)';
        }, 300);
    });
});
