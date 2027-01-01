const dropdowns = document.querySelectorAll('.dropdown');

dropdowns.forEach((dropdown) => {

    dropdown.addEventListener('click', () => {

        const target = document.querySelector(dropdown.dataset.target);

        target.classList.toggle('show');

    });

})