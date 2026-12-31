console.log('News gallery loaded');

function alignLeft() {
    const article = document.getElementById('news');
    article.style.transform = 'none';
    const left = article.getBoundingClientRect().left;
    article.style.transform = `translateX(${-left}px)`;
}

window.addEventListener('resize', alignLeft);

document.addEventListener("DOMContentLoaded", ev => alignLeft());