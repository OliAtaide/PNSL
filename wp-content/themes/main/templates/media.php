<?php /*Template Name: Mídia */

get_header();

get_template_part('parts/index-header');
?>

<div class="media">
    <div class="container mx-auto">
        <div class="container-title">
            MÍDIAS DOS EVENTOS / CELEBRAÇÕES
        </div>
        <div class="container-subtitle">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                <path
                    d="M64 480H448c35.3 0 64-28.7 64-64V160c0-35.3-28.7-64-64-64H288c-10.1 0-19.6-4.7-25.6-12.8L243.2 57.6C231.1 41.5 212.1 32 192 32H64C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64z" />
            </svg>
            Ao clicar no link, você será redirecionado ao drive contendo as mídias.
        </div>
        <div class="swiper swiper-media mySwiper">
            <div class="swiper-wrapper">
                <?php for ($i = 0; $i < 10; $i++): ?>
                    <div class="swiper-slide">
                        <div class="swiper-slide-info">
                            <div class="swiper-slide-title">
                                TÍTULO
                                DO
                                ALBÚM
                            </div>
                            <div class="swiper-slide-text">
                                **href daqui será para o drive com
                                as fotos/vídeos
                            </div>
                        </div>
                        <img class="w-full" src="https://placehold.co/960x480?text=Hello+World" alt="">
                    </div>
                <?php endfor; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>

        <div class="container-title mb-3">
            FILTRO DE BUSCA
        </div>
        <form action="">
            <input type="text" name="name" placeholder="Nome do Evento">
            <input type="date" name="date" placeholder="Nome do Evento">
            <button type="submit">
                BUSCAR
            </button>
        </form>
    </div>
</div>

<?php get_footer(); ?>

<script>
    var swiper = new Swiper(".mySwiper", {
        loop: true,
        slidesPerView: 1,
        pagination: {
            el: ".swiper-pagination",
        },
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 20,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 40,
            },
            1024: {
                slidesPerView: 4,
                spaceBetween: 40,
            },
        },
    });
</script>