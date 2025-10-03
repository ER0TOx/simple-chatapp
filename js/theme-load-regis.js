const body = document.body;
const theme_save = localStorage.getItem('user-theme');

if (theme_save === 'dark') 
    body.classList.add('dark');
else 
    body.classList.remove('dark');
