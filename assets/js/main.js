document.addEventListener('DOMContentLoaded', function () {
    var toggleBtn = document.querySelector('.menu-toggle');
    var nav = document.querySelector('.main-nav');
    if (toggleBtn && nav) {
        toggleBtn.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('open');
            toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('open');
                toggleBtn.setAttribute('aria-expanded', 'false');
            });
        });
    }
});
