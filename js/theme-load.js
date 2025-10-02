const theme_save = localStorage.getItem(themekey);

if (theme_save === 'dark') {
    body.classList.add('dark');
    theme.innerHTML = '<ion-icon name="moon"></ion-icon>';
}
else {
    body.classList.remove('dark');
    theme.innerHTML = '<ion-icon name="sunny"></ion-icon>';
}