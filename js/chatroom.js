/* AI Tools popup */
const btn_tools = document.getElementById('tools');
const tools_popup = document.getElementById('tools-popup');

btn_tools.addEventListener('click', () => {
    tools_popup.classList.toggle('show');
});

document.addEventListener('click', (e) => {
    if (!btn_tools.contains(e.target) && !tools_popup.contains(e.target)) {
        tools_popup.classList.remove('show');
    }
});

/* AI Tools clicked */
const btn_tools_automsg = document.getElementById('auto-chat');
const btn_tools_summarize = document.getElementById('summarize');

btn_tools_automsg.addEventListener('click', (e) => {
    tools_popup.classList.remove('show');
});

btn_tools_summarize.addEventListener('click', (e) => {
    tools_popup.classList.remove('show');
});