document.addEventListener("DOMContentLoaded", () => {
    const messages = [
        { text: "7 Dentistes certifiés", icon: "fa-user-md" },
        { text: "1 500+ Sourires soignés", icon: "fa-smile-beam" },
        { text: "99% de satisfaction patient", icon: "fa-star" },
        { text: "Soins modernes & sécurisés", icon: "fa-shield-alt" },
        { text: "Technologie dentaire avancée", icon: "fa-microscope" },
        { text: "10 ans d’expertise médicale", icon: "fa-award" }
    ];

    let currentIndex = 0;
    const textElement = document.getElementById("changing-text");
    const iconElement = document.querySelector(".dynamic-icon i");
    const progressLine = document.querySelector(".progress-line");

    function changeMessage() {
        if (!textElement || !iconElement || typeof gsap === 'undefined') return;

        const msg = messages[currentIndex];

       
        gsap.to([textElement, iconElement], { 
            opacity: 0, 
            duration: 0.4, 
            onComplete: () => {
                textElement.innerText = msg.text;
                iconElement.className = `fas ${msg.icon}`;
                
                
                gsap.to([textElement, iconElement], { opacity: 1, duration: 0.4 });
                
                
                gsap.fromTo(progressLine, 
                    { width: "0%" }, 
                    { width: "100%", duration: 2.5, ease: "linear" }
                );
            }
        });

        currentIndex = (currentIndex + 1) % messages.length;
    }

    if (textElement) {
        changeMessage();
        setInterval(changeMessage, 3000);
    }

   
});

/* about section*/
document.addEventListener("DOMContentLoaded", function() {
    const slides = document.querySelectorAll('.about-slider img');
    
    if (slides.length > 0) {
        let currentSlide = 0;
        const intervalTime = 3000;

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(nextSlide, intervalTime);
    }
});
