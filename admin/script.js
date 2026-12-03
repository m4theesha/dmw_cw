//check for hash changes 
window.addEventListener('hashchange', loadSection);

//function to load sections into the page according to the hash
function loadSection() {
    const section = location.hash.slice(1) || 'dashboard';

    if(section == "logout"){
        return
    }
    
    fetch(`partials/sections/${section}.php`)
        .then(r => r.text())
        .then(html => {
            //inject the selected section into the main page
            document.querySelector('section').innerHTML = html
            //set the section name in the header
            document.getElementById('section-name').innerHTML = capFirst(section)
            //reset the text color of the menubar items
            document.querySelectorAll('#menuitem').forEach(item => {
                item.style.color = "#9ca3af"
            });
            //set the selected menuitem's color
            document.getElementsByClassName(section)[0].style.color = "#d3f55d"
        })
        .catch(() => console.error('Section not found'));
}
//load the section on page loads
document.addEventListener('DOMContentLoaded', () => {
    loadSection();
});

function capFirst(str){
    return str.charAt(0).toUpperCase() + str.slice(1)
}