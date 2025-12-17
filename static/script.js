// Simple Interaction Script
document.querySelectorAll('.btn-launch').forEach(btn => {
    btn.addEventListener('click', function() {
        let originalText = this.innerText;
        this.innerText = "LOADING...";
        this.style.background = "white";
        this.style.color = "black";
        
        setTimeout(() => {
            this.innerText = "RUNNING";
            this.style.background = "var(--droid-green)";
        }, 1000);

        setTimeout(() => {
            alert("Game instance launching in new window...");
            this.innerText = originalText;
            this.style.background = "transparent";
            this.style.color = "var(--droid-green)";
        }, 1500);
    });
});