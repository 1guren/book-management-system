'use strict';

const menuToggle = document.querySelector('.menu-toggle');
const sidebar = document.querySelector('#sidebar');

if (menuToggle && sidebar) {

    menuToggle.addEventListener('click', () => {

        const isOpen = sidebar.classList.toggle('is-open');

        menuToggle.setAttribute(
            'aria-expanded',
            String(isOpen)
        );

    });


    document.addEventListener('click', (event) => {

        if (!sidebar.classList.contains('is-open')) {
            return;
        }

        if (
            sidebar.contains(event.target) ||
            menuToggle.contains(event.target)
        ) {
            return;
        }

        sidebar.classList.remove('is-open');

        menuToggle.setAttribute('aria-expanded', 'false');

    });

}