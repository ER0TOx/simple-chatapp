/* Swap theme */
const theme = document.getElementById('change-theme');
const body = document.body;
const themekey = 'user-theme';

theme.addEventListener('click', () => {
    const isdark = body.classList.toggle('dark');

    if (isdark){
        localStorage.setItem(themekey, 'dark');
        theme.innerHTML = '<ion-icon name="moon"></ion-icon>';
    }
    else{
        localStorage.setItem(themekey, 'light');
        theme.innerHTML = '<ion-icon name="sunny"></ion-icon>';
    }
});

/* Create */


/* Join */