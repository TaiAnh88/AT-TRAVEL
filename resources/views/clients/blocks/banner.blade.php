<div class="hero-slider">
        <!-- Slide 1 -->
        <div class="slide active" style="background-image: url({{ asset('clients/images/biatour_4.webp') }});">
            
        </div>
        
        <!-- Slide 2 -->
        <div class="slide" style="background-image: url({{ asset('clients/images/biatour_5.png') }});">
            
        </div>
        
        <!-- Slide 3 -->
        <div class="slide" style="background-image: url({{ asset('clients/images/biatour_1.jpg') }});">
            
        </div>
        
        <!-- Navigation -->
        <div class="slider-arrow prev">
            <i class="fas fa-chevron-left"></i>
        </div>
        <div class="slider-arrow next">
            <i class="fas fa-chevron-right"></i>
        </div>
        
        <div class="slider-nav">
            <div class="slider-dot active"></div>
            <div class="slider-dot"></div>
            <div class="slider-dot"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.querySelector('.slider-arrow.prev');
            const nextBtn = document.querySelector('.slider-arrow.next');
            let currentSlide = 0;
            let slideInterval;

            // Function to show a specific slide
            function showSlide(index) {
                // Remove active class from all slides and dots
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                
                // Add active class to current slide and dot
                slides[index].classList.add('active');
                dots[index].classList.add('active');
                
                currentSlide = index;
            }

            // Function to go to next slide
            function nextSlide() {
                let nextIndex = (currentSlide + 1) % slides.length;
                showSlide(nextIndex);
            }

            // Function to go to previous slide
            function prevSlide() {
                let prevIndex = (currentSlide - 1 + slides.length) % slides.length;
                showSlide(prevIndex);
            }

            // Start automatic sliding
            function startSlideShow() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            // Stop automatic sliding
            function stopSlideShow() {
                clearInterval(slideInterval);
            }

            // Event listeners for navigation
            nextBtn.addEventListener('click', function() {
                nextSlide();
                stopSlideShow();
                startSlideShow();
            });

            prevBtn.addEventListener('click', function() {
                prevSlide();
                stopSlideShow();
                startSlideShow();
            });

            // Event listeners for dots
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    showSlide(index);
                    stopSlideShow();
                    startSlideShow();
                });
            });

            // Pause on hover
            const slider = document.querySelector('.hero-slider');
            slider.addEventListener('mouseenter', stopSlideShow);
            slider.addEventListener('mouseleave', startSlideShow);

            // Start the slideshow
            startSlideShow();
        });
    </script>