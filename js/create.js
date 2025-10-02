/* Pop up password */
const password = document.getElementById('password');
const radio = document.querySelectorAll('input[name="access"]');

radio.forEach(element => {
    element.addEventListener('change', () => {
        if (element.checked){
            if (element.id == "access-public") {
                password.style.display = 'none';
            }
            else {
                password.style.display = 'block';
            }
        }
    });
});