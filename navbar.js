const default_imgurl = 'https://plus.unsplash.com/premium_photo-1711987238385-fc2a6736fdb4?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8OXx8ZGVmYXVsdCUyMHByb2ZpbGV8ZW58MHx8MHx8fDA%3D';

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


/* Profile edit */
const btn_profile_change = document.getElementById('profile-change');
const btn_profile_logout = document.getElementById('profile-logout');
const profile_popup = document.getElementsByClassName('navbar-profile-edit')[0];
const profile = document.getElementById('profile');
const profile_alert = document.getElementById('alert');
const profile_img = document.getElementById('profile-img');

const input_nickname = document.getElementById('profile-new-nickname');
const input_imgurl = document.getElementById('profile-new-img');

function loadProfileImg(url) {
    profile_img.style.background = `url(\"${url}\")`;
    profile_img.style.backgroundSize = 'cover';
    profile_img.style.backgroundPosition = 'center';
}

function changeProfile() {
    let nickname_val = input_nickname.value.trim();
    let imgurl_val = input_imgurl.value.trim();

    if (imgurl_val.length == 0)
        imgurl_val = default_imgurl;
    
    const body = `new_nickname=${encodeURIComponent(nickname_val)}&new_imgurl=${encodeURIComponent(imgurl_val)}`;

    const fdata = new FormData();
    fdata.append('new_nickname', nickname_val);
    fdata.append('new_imgurl', imgurl_val);

    fetch('process_change_profile.php', {
        method: 'POST',
        body: fdata
    })
    .then(response => response.json())
    .then(status => {
        profile_alert.classList.remove('red');
        profile_alert.classList.remove('green');

        if (status.ok) {
            profile_alert.classList.add('green');
            profile.innerText = nickname_val;
            input_nickname.value = '';
            input_imgurl.value = '';

            loadProfileImg(imgurl_val);

        }
        else 
            profile_alert.classList.add('red');
        
        profile_alert.innerText = status.message;
    })
    .catch(error => {
        console.log(error);
        profile_alert.classList.add('red');
        profile_alert.innerText = 'Error: ' + error.message;
    });
}

if (profile){
    profile.addEventListener('click', () => {
        profile_popup.classList.toggle('show');

        if (!profile_popup.classList.contains('show'))
            profile_alert.innerText = '';
    });
    
    btn_profile_change.addEventListener('click', changeProfile);
    
    btn_profile_logout.addEventListener('click', () => {
        window.location.href = 'signup.php';
    });
}

document.addEventListener('click', (e) => {
    if (!profile.contains(e.target) && !profile_popup.contains(e.target)) {
        profile_popup.classList.remove('show');
        profile_alert.innerText = '';
    }
});

