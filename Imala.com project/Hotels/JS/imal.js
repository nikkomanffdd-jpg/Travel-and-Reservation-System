
   

// 
    // Function to initialize slider functionality for any section
    function initializeSlider(sectionClass) {
        let currentIndex = 0;
        const cardsPerView = 5; // Number of cards visible at a time
        const hotelCardsWrapper = document.querySelector(`.${sectionClass} .hotel-cards-wrapper`);
        const totalCards = document.querySelectorAll(`.${sectionClass} .hotel-card`).length;
        const totalGroups = Math.ceil(totalCards / cardsPerView); // Total groups of cards
        const prevButton = document.querySelector(`.${sectionClass} .swiper-button-prev`);
        const nextButton = document.querySelector(`.${sectionClass} .swiper-button-next`);

        // Function to update the navigation offset
        const updateNavigation = () => {
            const cardWidth = hotelCardsWrapper.querySelector('.hotel-card').offsetWidth + 20; // Width + margin
            const offset = -currentIndex * cardWidth * cardsPerView; // Calculate offset for the current group
            hotelCardsWrapper.style.transform = `translateX(${offset}px)`;
        };

        // Event listeners for navigation buttons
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

        // Initialize navigation
        updateNavigation();
    }

    // Initialize sliders for both sections
    initializeSlider('top-luxury-hotels');
    initializeSlider('top-budget-hotels');
    // Add click event to enlarge/shrink images
        document.querySelectorAll('.hotel-image img').forEach((img) => {
            img.addEventListener('click', function () {
                this.classList.toggle('enlarged');
            });
        });
    document.querySelectorAll('.faq-question').forEach((faq) => {
            faq.addEventListener('click', function () {
                const faqItem = this.parentElement;
                faqItem.classList.toggle('open'); // Toggle the answer and arrow rotation
            });
        });


