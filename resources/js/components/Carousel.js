// Simple JavaScript carousel component
class Carousel {
    constructor(element, options = {}) {
        this.element = element;
        this.banners = options.banners || [];
        this.currentIndex = 0;
        this.init();
    }

    init() {
        this.render();
        this.bindEvents();
    }

    render() {
        if (!this.banners.length) return;

        const carouselHTML = `
            <div class="col-12 col-lg-7 col-xl-9">
                <div class="header-carousel owl-carousel bg-light py-5">
                    ${this.banners.map((item, index) => `
                        <div class="row g-0 header-carousel-item align-items-center">
                            <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                                <img src="${item.image}" class="img-fluid w-100" alt="Image">
                            </div>
                            <div class="col-xl-6 carousel-content p-4">
                                <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight" data-wow-delay="0.1s" style="letter-spacing: 3px;">
                                    ${item.offer || ''}
                                </h4>
                                <h1 class="display-3 text-capitalize mb-4 wow fadeInRight" data-wow-delay="0.3s">
                                    ${item.title || ''}
                                </h1>
                                <p class="text-dark wow fadeInRight" data-wow-delay="0.5s">
                                    ${item.text || ''}
                                </p>
                                <a class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight" data-wow-delay="0.7s" href="#">
                                    Shop Now
                                </a>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;

        this.element.innerHTML = carouselHTML;
        this.initializeOwlCarousel();
    }

    initializeOwlCarousel() {
        const jq = window.jQuery || window.$;
        const carousel = this.element.querySelector('.owl-carousel');
        
        if (jq && jq.fn && typeof jq.fn.owlCarousel === 'function') {
            jq(carousel).owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                nav: true,
                dots: true
            });
        } else {
            // Fallback if Owl Carousel is not available
            const firstItem = carousel.querySelector('.header-carousel-item');
            if (firstItem) {
                firstItem.classList.add('active');
            }
            carousel.classList.remove('owl-carousel');
            carousel.style.display = 'block';
            console.warn('Owl Carousel not found. Displaying first slide only.');
        }
    }

    bindEvents() {
        // Add any event listeners here if needed
    }
}

// Export for use in other files
window.Carousel = Carousel;
