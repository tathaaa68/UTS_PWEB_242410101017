//
function toggleLike(btn) {
    btn.classList.toggle("text-pink-500");
    btn.classList.toggle("text-gray-400");
}

function openTab(evt, tabName) {
    const contents = document.querySelectorAll(".tab-content");
    contents.forEach((content) => content.classList.remove("active"));
    const buttons = document.querySelectorAll(".tab-btn");
    buttons.forEach((btn) => btn.classList.remove("active"));
    document.getElementById(tabName).classList.add("active");
    evt.currentTarget.classList.add("active");
}
