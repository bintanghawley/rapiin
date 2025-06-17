const layananToggle = document.getElementById('dropdownToggle');
const layananMenu = document.getElementById('layananMenu');
const layananArrow = document.getElementById('arrow');

const userToggle = document.getElementById('userToggle');
const userMenu = document.getElementById('userMenu');
const userArrow = document.getElementById('userArrow');

layananToggle.addEventListener('click', function (e) {
    e.stopPropagation();
    const visible = layananMenu.style.display === 'block';
    layananMenu.style.display = visible ? 'none' : 'block';
    layananArrow.innerHTML = visible ? '▾' : '▴';
    layananToggle.classList.toggle('active', !visible);
});

userToggle.addEventListener('click', function (e) {
    e.stopPropagation();
    const visible = userMenu.style.display === 'block';
    userMenu.style.display = visible ? 'none' : 'block';
    userArrow.innerHTML = visible ? '▾' : '▴';
    userToggle.classList.toggle('active', !visible);
});

document.addEventListener('click', function (e) {
    if (!layananToggle.contains(e.target) && !layananMenu.contains(e.target)) {
        layananMenu.style.display = 'none';
        layananArrow.innerHTML = '▾';
        layananToggle.classList.remove('active');
    }

    if (!userToggle.contains(e.target) && !userMenu.contains(e.target)) {
        userMenu.style.display = 'none';
        userArrow.innerHTML = '▾';
        userToggle.classList.remove('active');
    }
});

layananToggle.addEventListener('click', function (e) {
    e.stopPropagation();
    const visible = layananMenu.classList.contains('show');
    layananMenu.classList.toggle('show', !visible);
    layananArrow.innerHTML = visible ? '▾' : '▴';
    layananToggle.classList.toggle('active', !visible);
});