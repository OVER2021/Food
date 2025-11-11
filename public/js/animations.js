window.addEventListener('scroll', () => {
    document.querySelectorAll('.animation-container').forEach(container => {
        const rect = container.getBoundingClientRect();
        const height = window.innerHeight;

        if(rect.top < height && rect.bottom > 0){
            const progress = Math.min(Math.max((height - rect.top) / (height + rect.height), 0), 1);
            const left = container.querySelector('.anim-item.left');
            const right = container.querySelector('.anim-item.right');

            if(left) left.style.transform = `translateX(${-progress * (rect.left + 150)}px) rotate(${-progress * 45}deg)`;
            if(right) right.style.transform = `translateX(${progress * (window.innerWidth - rect.right + 150)}px) rotate(${progress * 45}deg)`;
        }
    });
});
