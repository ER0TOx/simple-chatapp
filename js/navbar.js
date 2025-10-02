/* Swap theme */
const theme = document.getElementById('change-theme');
const body = document.getElementsByTagName('body')[0];

theme.addEventListener('click', (e) => {
    e.preventDefault();
    body.classList.toggle('dark');

    if (body.classList.contains('dark'))
        theme.innerHTML = '<ion-icon name="moon"></ion-icon>';
    else
        theme.innerHTML = '<ion-icon name="sunny"></ion-icon>';
});

/* Create */


/* Join */