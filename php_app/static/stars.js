document.addEventListener("DOMContentLoaded", () => {
    /* --- 1. STATIC SHARP BACKGROUND --- */
    const staticStarCount = 300; 

    function createStaticStars() {
        for (let i = 0; i < staticStarCount; i++) {
            const star = document.createElement('div');
            star.classList.add('static-star');
            
            const x = Math.random() * window.innerWidth;
            const y = Math.random() * window.innerHeight;
            const size = Math.random() < 0.8 ? 1 : 2; 
            
            star.style.left = `${x}px`;
            star.style.top = `${y}px`;
            star.style.width = `${size}px`;
            star.style.height = `${size}px`;
            star.style.opacity = 0.2 + Math.random() * 0.6;

            document.body.appendChild(star);
        }
    }

    /* --- 2. TWINKLE LOGIC --- */
    function spawnTwinkle() {
        const star = document.createElement('div');
        star.classList.add('twinkle-star');
        
        const x = Math.random() * window.innerWidth;
        const y = Math.random() * window.innerHeight;
        
        star.style.left = `${x}px`;
        star.style.top = `${y}px`;

        document.body.appendChild(star);

        const duration = 300 + Math.random() * 400; 

        const animation = star.animate([
            { opacity: 0, transform: `rotate(45deg) scale(0.5)` },
            { opacity: 1, transform: `rotate(45deg) scale(1.5)`, offset: 0.5 }, 
            { opacity: 0, transform: `rotate(45deg) scale(0.5)` }
        ], {
            duration: duration,
            easing: 'ease-in-out'
        });

        animation.onfinish = () => star.remove();
    }

    function loopTwinkles() {
        const randomDelay = 180 + Math.random() * 400;
        setTimeout(() => {
            spawnTwinkle();
            loopTwinkles();
        }, randomDelay);
    }

    /* --- 3. SHOOTING STAR LOGIC --- */
    function spawnShootingStar() {
        const star = document.createElement('div');
        star.classList.add('shooting-star');

        const startX = Math.random() * window.innerWidth;
        const startY = Math.random() * (window.innerHeight * 0.6);

        const tailLength = 30 + Math.random() * 35; 
        star.style.width = `${tailLength}px`;

        const angleDeg = Math.random() > 0.5 
            ? 10 + Math.random() * 20 
            : 150 + Math.random() * 20; 

        star.style.left = `${startX}px`;
        star.style.top = `${startY}px`;

        document.body.appendChild(star);

        const travelDistance = 300 + Math.random() * 400;
        const duration = 1000 + Math.random() * 1000; 

        const rad = angleDeg * (Math.PI / 180);
        const moveX = Math.cos(rad) * travelDistance;
        const moveY = Math.sin(rad) * travelDistance;

        const animation = star.animate([
            { transform: `translate(0, 0) rotate(${angleDeg}deg)`, opacity: 0 },
            { transform: `translate(${moveX * 0.15}px, ${moveY * 0.15}px) rotate(${angleDeg}deg)`, opacity: 1, offset: 0.15 },
            { transform: `translate(${moveX * 0.85}px, ${moveY * 0.85}px) rotate(${angleDeg}deg)`, opacity: 1, offset: 0.85 },
            { transform: `translate(${moveX}px, ${moveY}px) rotate(${angleDeg}deg)`, opacity: 0 }
        ], {
            duration: duration,
            easing: 'linear'
        });

        animation.onfinish = () => star.remove();
    }

    function loopShootingStars() {
        const randomDelay = 3000 + Math.random() * 1000;
        setTimeout(() => {
            spawnShootingStar();
            loopShootingStars();
        }, randomDelay);
    }

    // Initialize
    createStaticStars();
    loopTwinkles();
    loopShootingStars();
});