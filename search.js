/* search & display card */
const search = document.getElementById('search-input');
const card_group = document.getElementsByClassName('ct-card-group')[0];
const card_count = document.getElementById('card-count');

function createCard(item) {
    const access_val = item.public ? 'public' : 'private';

    /* Generate card */
    const card = document.createElement('div');
    card.classList.add('ct-cards', 'chatrooms-card');
    
    const image = document.createElement('div');
    image.classList.add('room-image');

    const title = document.createElement('div');
    title.classList.add('room-title', 'room-text');

    const desc = document.createElement('div');
    desc.classList.add('room-description', 'room-text');

    const status = document.createElement('div');
    status.classList.add('room-status');

    const access = document.createElement('span');
    access.classList.add('room-status-access', `room-status-${access_val}`); /* Access */

    const id = document.createElement('span');
    id.classList.add('room-status-id');

    const max = document.createElement('span');
    max.classList.add('room-status-count');

    /* Text Content */
    title.textContent = item.name;
    desc.textContent = item.description;
    access.textContent = access_val.toUpperCase();
    id.textContent = `#${item.chatroomid}`;
    max.textContent = `${item.user_count}/${item.maximum}`;
    

    /* Append Child */
    status.appendChild(access);
    status.appendChild(id);
    status.appendChild(max);

    card.appendChild(image);
    card.appendChild(title);
    card.appendChild(desc);
    card.appendChild(status);

    /* Config style */
    const url = (item.image === '') ? 'https://plus.unsplash.com/premium_photo-1720032304972-1f1142e73253?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MXx8Y2hhdCUyMGFwcHxlbnwwfHwwfHx8MA%3D%3D' : item.image;

    image.style.background = `url(\"${url}\")`;
    image.style.backgroundSize = 'cover';
    image.style.backgroundPosition = 'center';

    card.addEventListener('click', () => {
        window.location.href = `chatroom.php?id=${item.chatroomid}`;
    });

    return card;
}

function searchData(value) {
    /* card_group.innerHTML = '<p class=\"loading\">Loading...</p>'; */

    /* API */
    fetch('database_search.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'query=' + encodeURIComponent(value)
    })
    .then(response => response.json())
    .then(data => {
        card_group.innerHTML = '';
        card_count.innerText = data.length;

        if (data.length > 0){
            data.forEach(item => {
                card_group.appendChild( createCard(item) );
            });
        }
        else {
            card_group.innerHTML = '<p class=\"loading\">Empty</p>';
        }

    })
    .catch(error => {

        console.log(error.message);

    });
}

search.addEventListener('input', () => {
    
    searchData(search.value);
    
});

searchData('');