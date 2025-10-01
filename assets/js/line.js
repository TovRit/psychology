document.addEventListener('DOMContentLoaded', function () {
   const sliderContainer = document.querySelector('.qualifications-image.slider-container'); // Select the slider in the Qualifications section
    if (sliderContainer) { // Check if the slider exists before initializing
        const slidesContainer = sliderContainer.querySelector('.slides');
        const slides = sliderContainer.querySelectorAll('.slide');
        const prevButton = sliderContainer.querySelector('.slider-button.prev');
        const nextButton = sliderContainer.querySelector('.slider-button.next');

        let slideIndex = 0;
        const slideWidth = slides[0].offsetWidth;
        let isTransitioning = false; // Флаг для предотвращения повторных кликов во время анимации
        let touchStartX = 0;
        let touchEndX = 0;

        // Функция для переключения слайдов
        function slideTo(index) {
            if (isTransitioning) return; // Выход, если идет анимация
            isTransitioning = true; // Устанавливаем флаг, что началась анимация

            slidesContainer.style.transition = 'transform 0.5s ease-in-out';
            slidesContainer.style.transform = `translateX(-${index * slideWidth}px)`;

            setTimeout(() => {
                isTransitioning = false; // Сбрасываем флаг после завершения анимации
            }, 500); // Время анимации (совпадает с transition в CSS)
        }

        // Обработчики для кнопок
        prevButton.addEventListener('click', () => {
            if (slideIndex > 0) {
                slideIndex--;
                slideTo(slideIndex);
            }
        });

        nextButton.addEventListener('click', () => {
            if (slideIndex < slides.length - 1) {
                slideIndex++;
                slideTo(slideIndex);
            }
        });

        // Touch events для свайпа
        sliderContainer.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        });

        sliderContainer.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].clientX;
            handleSwipe();
        });

        function handleSwipe() {
            const swipeThreshold = 50; // Минимальное расстояние свайпа

            if (touchEndX - touchStartX > swipeThreshold) {
                // Свайп вправо (предыдущий слайд)
                if (slideIndex > 0) {
                    slideIndex--;
                    slideTo(slideIndex);
                }
            }

            if (touchStartX - touchEndX > swipeThreshold) {
                // Свайп влево (следующий слайд)
                if (slideIndex < slides.length - 1) {
                    slideIndex++;
                    slideTo(slideIndex);
                }
            }
        }
    }
});