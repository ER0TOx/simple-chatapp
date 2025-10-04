const cards = document.getElementsByClassName('ct-card-group');

Array.from(cards).forEach(element => {
    element.addEventListener('click', () => {
        window.location.href = 'chatroom.php';
    });
});