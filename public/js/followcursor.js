const container = document.querySelector('.search-container');
const image = document.querySelector('.shirmp-image2');

let mouseX = 0;
let mouseY = 0;
let imageX = 0;
let imageY = 0;
let previousX = 0;

container.addEventListener('mousemove', (e) => {
    const rect = container.getBoundingClientRect();
    mouseX = e.clientX - rect.left - image.width / 2;
    mouseY = e.clientY - rect.top - image.height / 2;
});

function animate() {
    imageX += (mouseX - imageX) * 0.1;
    imageY += (mouseY - imageY) * 0.1;

    let scaleX = imageX < previousX ? -1 : 1;

    image.style.transform = `translate(${imageX}px, ${imageY}px) scaleX(${scaleX})`;

    previousX = imageX;

    requestAnimationFrame(animate);
}

animate();
