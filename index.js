document.addEventListener('DOMContentLoaded', function() {
    
    const header = document.querySelector('.header');

const isHomePage = document.querySelector('.hero-section') !== null;

    function handleHeaderStyle() {
        if (isHomePage) {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        } else {
            header.classList.add('scrolled', 'dark');
        }
    }
     handleHeaderStyle();
    window.addEventListener('scroll', handleHeaderStyle);
});