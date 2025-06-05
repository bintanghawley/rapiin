const toggle = document.querySelector('.dropdown-toggle');
const dropdownMenu = document.querySelector('.dropdown-menu');
const arrow = document.getElementById('arrow');

toggle.addEventListener('click', function (event) {
    event.stopPropagation();
    const isVisible = dropdownMenu.style.display === 'block';
    
    dropdownMenu.style.display = isVisible ? 'none' : 'block';
    arrow.innerHTML = isVisible ? '▾' : '▴';

    if (isVisible) {
        toggle.classList.remove('active');
    } else {
        toggle.classList.add('active');
    }
});

document.addEventListener('click', function (e) {
    if (!toggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
        dropdownMenu.style.display = 'none';
        arrow.innerHTML = '▾';
        toggle.classList.remove('active');
    }
});
