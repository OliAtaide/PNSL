<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php wp_body_open(); ?>

  <header class="w-full bg-white">
    <div class="w-full max-w-[960px] m-auto flex items-center p-2 lg:p-0">
      <a class="flex items-center gap-4" href="/">
        <img src="<?= get_template_directory_uri() . '/assets/logo.png' ?>" alt="" class="w-[45px] lg:w-[70px]">
        <div class="text-3xl lg:text-4xl leading-[130%] font-extrabold flex items-center gap-2 liturgical-color">
          PNSL
          <div class="hidden lg:block">
            NATAL
          </div>
        </div>
      </a>

      <ul class="hidden lg:flex items-center ml-auto gap-[25px] liturgical-color">
        <li>
          <a href="/" class="text-base leading-[130%] font-body">
            Home
          </a>
        </li>
        <li>
          <a href="/atualizacoes" class="text-base leading-[130%] font-body">
            Atualizações
          </a>
        </li>
        <li>
          <a href="/midia" class="text-base leading-[130%] font-body">
            Mídia
          </a>
        </li>
        <li>
          <a href="/contribua-conosco" class="text-base leading-[130%] font-body">
            Contribua Conosco
          </a>
        </li>
        <li>
          <a href="/contato" class="text-base leading-[130%] font-body">
            Contato
          </a>
        </li>
        <li>
          <a href="/eventos" class="text-base leading-[130%] font-body">
            Eventos
          </a>
        </li>
      </ul>

      <div id="auth-action" class="items-center ml-[25px] hidden lg:flex ">
        <!-- <?php if (is_user_logged_in()) : ?>
                <a href="<?php echo home_url('/minha-conta'); ?>" class="text-base font-body text-primary">
                    Minha Conta
                </a>
                |
                <a href="<?php echo wp_logout_url(home_url()); ?>" class="text-base font-body text-primary">
                    Sair
                </a>
            <?php else : ?>
                <a href="<?php echo wp_login_url(home_url()); ?>" class="text-base font-body text-primary">
                    Entrar
                </a>
            <?php endif; ?> -->
        <!-- <a href="<?php echo wp_login_url(home_url()); ?>" class="text-base font-body text-primary w-[90px] h-[34px] flex items-center justify-center liturgical-color-bg rounded-lg text-white leading-[130%] font-medium">
                Entrar
            </a> -->
      </div>

      <svg id="mobile-menu-icon" xmlns="http://www.w3.org/2000/svg" width="28" height="22" viewBox="0 0 28 22" fill="none" class="block lg:hidden ml-auto mr-2 liturgical-color-stroke">
        <line x1="1" y1="1" x2="27" y2="1" stroke-width="2" stroke-linecap="round" />
        <line x1="1" y1="11" x2="27" y2="11" stroke-width="2" stroke-linecap="round" />
        <line x1="1" y1="21" x2="27" y2="21" stroke-width="2" stroke-linecap="round" />
      </svg>

      <div id="menu-mobile-overlay" class="w-[100vw] h-[100vh] bg-black absolute top-0 right-0 z-1 opacity-15 hidden">
      </div>

      <div id="mobile-menu" class="absolute block lg:hidden w-[84%] bg-white transition-all duration-300 right-0 h-[100vh] top-0 p-4 z-[999999] hidden">
        <div class="w-full flex justify-end">
          <div id="mobile-menu-close" class="liturgical-color-bg p-2 rounded-full relative left-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#fff" class="bi bi-x-lg" viewBox="0 0 16 16">
              <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
            </svg>
          </div>
        </div>
        <ul class="flex flex-col gap-6 h-[90%] mt-[24px]">
          <li><a class="text-base leading-[130%] font-body liturgical-color" href="/">Home</a></li>
          <li><a class="text-base leading-[130%] font-body liturgical-color" href="/atualizacoes">Atualizações</a></li>
          <li><a class="text-base leading-[130%] font-body liturgical-color" href="/midia">Mídia</a></li>
          <li><a class="text-base leading-[130%] font-body liturgical-color" href="/contribua-conosco">Contribua Conosco</a></li>
          <li><a class="text-base leading-[130%] font-body liturgical-color" href="/contato">Contato</a></li>
          <li><a class="text-base leading-[130%] font-body liturgical-color" href="/eventos">Eventos</a></li>
          <li class="mt-auto">
            <a href="<?php echo wp_login_url(home_url()); ?>" class="text-base font-body text-primary w-[90px] h-[34px] flex items-center justify-center liturgical-color-bg rounded-lg text-white leading-[130%] font-medium">
              Entrar
            </a>
          </li>
        </ul>
      </div>

      <script>
        const mobile_menu_icon = document.querySelector("#mobile-menu-icon");
        const mobile_menu_container = document.querySelector("#mobile-menu");
        const mobile_menu_close = document.querySelector("#mobile-menu-close");
        const menu_mobile_overlay = document.querySelector("#menu-mobile-overlay");

        mobile_menu_icon.addEventListener("click", () => {
          menu_mobile_overlay.classList.remove("hidden");
          mobile_menu_container.classList.remove("hidden");
        });

        mobile_menu_close.addEventListener("click", () => {
          mobile_menu_container.classList.add("hidden");
          menu_mobile_overlay.classList.add("hidden");
        });

        menu_mobile_overlay.addEventListener("click", () => {
          mobile_menu_container.classList.add("hidden");
          menu_mobile_overlay.classList.add("hidden");
        });
      </script>


    </div>
  </header>

  <?php $liturgical_color = get_liturgical_color(); ?>
  <?php if ($liturgical_color !== '') : ?>
  <div class="relative z-10 w-full max-w-[960px] mx-auto">
    <div class="absolute top-0 right-4 lg:right-0 flex gap-2 items-center bg-white p-2 text-[12px] rounded-b-lg w-fit uppercase">
      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="16" viewBox="0 0 12 16" class="liturgical-color">
        <path d="M1.33869e-07 1.99995V15.4996C-6.33938e-05 15.5865 0.0224845 15.6718 0.0654246 15.7473C0.108365 15.8227 0.170217 15.8857 0.244892 15.93C0.319567 15.9743 0.404491 15.9984 0.491305 15.9999C0.578119 16.0014 0.66383 15.9803 0.74 15.9386L6 13.0687L11.26 15.9386C11.3362 15.9803 11.4219 16.0014 11.5087 15.9999C11.5955 15.9984 11.6804 15.9743 11.7551 15.93C11.8298 15.8857 11.8916 15.8227 11.9346 15.7473C11.9775 15.6718 12.0001 15.5865 12 15.4996V1.99995C12 1.46953 11.7893 0.960837 11.4142 0.585773C11.0391 0.210709 10.5304 0 10 0L2 0C1.46957 0 0.960859 0.210709 0.585786 0.585773C0.210714 0.960837 1.33869e-07 1.46953 1.33869e-07 1.99995Z" />
      </svg>
      <span class="font-body liturgical-color">Cor Litúrgica: <?php echo esc_html($liturgical_color); ?></span>
    </div>
  </div>
  <?php endif; ?>
