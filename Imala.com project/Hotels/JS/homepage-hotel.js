
   

document.getElementById("menu-toggle").addEventListener("click", function () {
    document.querySelector(".nav-bar").classList.toggle("active");
});
    function initializeSlider(sectionClass) {
        let currentIndex = 0;
        const cardsPerView = 5; 
        const hotelCardsWrapper = document.querySelector(`.${sectionClass} .hotel-cards-wrapper`);
        const totalCards = document.querySelectorAll(`.${sectionClass} .hotel-card`).length;
        const totalGroups = Math.ceil(totalCards / cardsPerView); 
        const prevButton = document.querySelector(`.${sectionClass} .swiper-button-prev`);
        const nextButton = document.querySelector(`.${sectionClass} .swiper-button-next`);

        const updateNavigation = () => {
            const cardWidth = hotelCardsWrapper.querySelector('.hotel-card').offsetWidth + 20; 
            const offset = -currentIndex * cardWidth * cardsPerView; 
            hotelCardsWrapper.style.transform = `translateX(${offset}px)`;
        };
        nextButton.addEventListener('click', () => {
            if (currentIndex < totalGroups - 1) {
                currentIndex++;
            }
            updateNavigation();
        });

        prevButton.addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
            }
            updateNavigation();
        });

        updateNavigation();
    }
    initializeSlider('top-luxury-hotels');
    initializeSlider('top-budget-hotels');
        document.querySelectorAll('.hotel-image img').forEach((img) => {
            img.addEventListener('click', function () {
                this.classList.toggle('enlarged');
            });
        });
    document.querySelectorAll('.faq-question').forEach((faq) => {
            faq.addEventListener('click', function () {
                const faqItem = this.parentElement;
                faqItem.classList.toggle('open'); 
            });
        });


