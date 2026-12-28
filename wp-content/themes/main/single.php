<?php get_header();?>
    
    <section class="w-full px-2">
        <div class="container mx-auto px-4 bg-white rounded-t-xl font-body p-4 lg:px-[103px] lg:py-[29px]">
            <div class="flex justify-between">
                <div>
                    <div class="font-bold uppercase liturgical-color tracking-[-1%] lg:text-base text-sm">
                        Nome da Pastoral
                    </div>
                    <h2 class="text-3xl font-bold lg:text-3xl text-2xl uppercase pt-1 pb-3">
                        <?php the_title();?>
                    </h2>
                    <div class="flex gap-[10px] items-center">
                        <img class="object-contain rounded-full w-[70px] h-[70px]" src="<?php echo esc_url(content_url('/uploads/2024/12/360_F_633547842_AugYzexTpMJ9z1YcpTKUBoqBF0CUCk10.jpg')); ?>" alt="Foto de perfil do usuário">
                        <div class="font-article text-sm tracking-[-1%]">
                            <p>Fulano de Tal da Silva Barros</p>
                            <p>Pastoral, DD-MM-AAAA</p>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3 fixed lg:static bg-white w-fit rounded-lg p-2 bottom-2 right-2">
                    <div class="flex flex-col gap-1 items-center max-w-[72px] text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
                            <circle cx="25" cy="25" r="25" fill="#394966"/>
                            <path d="M12.5256 34H8.57102L14.5966 16.5455H19.3523L25.3693 34H21.4148L17.0426 20.5341H16.9062L12.5256 34ZM12.2784 27.1392H21.6193V30.0199H12.2784V27.1392ZM32.3438 31.3409V19.2727H35.3949V31.3409H32.3438ZM27.8353 26.8324V23.7812H39.9035V26.8324H27.8353Z" fill="white"/>
                        </svg>
                        <div class="text-xs hidden lg:block">
                            Aumentar Fonte
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 items-center max-w-[72px] text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
                            <circle cx="25" cy="25" r="25" fill="#394966"/>
                            <path d="M15.5256 34H11.571L17.5966 16.5455H22.3523L28.3693 34H24.4148L20.0426 20.5341H19.9062L15.5256 34ZM15.2784 27.1392H24.6193V30.0199H15.2784V27.1392ZM38.3182 23.8324V26.7131H30.358V23.8324H38.3182Z" fill="white"/>
                        </svg>
                        <div class="text-xs hidden lg:block">
                            Diminuir Fonte
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 items-center max-w-[72px] text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 50 50" fill="none">
                            <circle cx="25" cy="25" r="25" fill="#394966"/>
                            <g clip-path="url(#clip0_797_4)">
                                <path d="M30.25 15.3749C30.2498 14.3484 30.6107 13.3546 31.2693 12.5673C31.9279 11.7799 32.8424 11.2493 33.8528 11.0681C34.8632 10.8869 35.9051 11.0668 36.7963 11.5762C37.6874 12.0857 38.3711 12.8922 38.7276 13.8548C39.0841 14.8174 39.0908 15.8747 38.7466 16.8417C38.4023 17.8088 37.7289 18.624 36.8443 19.1447C35.9597 19.6654 34.9202 19.8585 33.9076 19.6902C32.895 19.5219 31.9738 19.0028 31.3052 18.2239L19.5487 23.6839C19.8189 24.5405 19.8189 25.4594 19.5487 26.3159L31.3052 31.7759C32.0119 30.954 32.9986 30.4237 34.0741 30.2878C35.1495 30.1519 36.2371 30.4201 37.126 31.0404C38.015 31.6607 38.642 32.5889 38.8856 33.6452C39.1292 34.7014 38.972 35.8105 38.4445 36.7574C37.917 37.7044 37.0567 38.4218 36.0304 38.7706C35.004 39.1194 33.8848 39.0748 32.8895 38.6454C31.8942 38.216 31.0937 37.4324 30.6432 36.4465C30.1927 35.4605 30.1243 34.3425 30.4512 33.3089L18.6947 27.8489C18.1127 28.5272 17.337 29.0109 16.4718 29.2351C15.6067 29.4592 14.6936 29.4131 13.8555 29.1028C13.0174 28.7925 12.2944 28.2329 11.7838 27.4994C11.2732 26.7659 10.9995 25.8937 10.9995 24.9999C10.9995 24.1062 11.2732 23.2339 11.7838 22.5004C12.2944 21.7669 13.0174 21.2074 13.8555 20.8971C14.6936 20.5868 15.6067 20.5406 16.4718 20.7648C17.337 20.9889 18.1127 21.4727 18.6947 22.1509L30.4512 16.6909C30.3174 16.2651 30.2495 15.8213 30.25 15.3749Z" fill="white"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_797_4">
                                    <rect width="28" height="28" fill="white" transform="translate(11 11)"/>
                                </clipPath>
                            </defs>
                        </svg>
                        <div class="text-xs hidden lg:block">
                            Compartilhar
                        </div>
                    </div>
                </div>
            </div>
            <div class="font-article text-justify mt-4">
                <?php the_content();?>
            </div>
        </div>
    </section>

<?php get_footer();?>