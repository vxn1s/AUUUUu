<?php get_header(); ?>

<section id="home">
    <div class="hero-section">
        <div class="collection-photo">
            <img src="<?php echo get_template_directory_uri(); ?>/img/Novy_projekt.png" alt="Vallium kolekce">
        </div>
        <div class="hero-text">
            <h1>Stálé zboží</h1>
            <p>Limitované edice | Kvalitní materiály | Moderní design</p>
        </div>
    </div>

    <div class="collections">
        <h1 class="collection-title">Sins of the World Collection</h1>
        <div class="box-container">
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/Vallium_Medieval_Pear_of_Anguish_mockup.JPG" alt="">
                </div>
                <h2>Vallium Medieval Pear of Anguish T-shirt</h2>
                <p class="price">30€</p>
            </div>
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/Vallium_WWI_11111918_mockup.JPG" alt="">
                </div>
                <h2>Vallium WWI 11111918 T-shirt</h2>
                <p class="price">30€</p>
            </div>
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/Vallium_WWI_total_deaths_mockup.JPG" alt="">
                </div>
                <h2>Vallium WWI Total Deaths T-shirt</h2>
                <p class="price">30€</p>
            </div>
        </div>

        <h1 class="collection-title">Elegance Collection</h1>
        <div class="box-container">
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/Návrh bez názvu (2) 1.png" alt="">
                </div>
                <h2>Elegance Hearts Carhartt Pants</h2>
                <p class="price">30€</p>
            </div>
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/MicrosoftTeams-image (3).png" alt="">
                </div>
                <h2>Elegance Hearts T-shirt</h2>
                <p class="price">30€</p>
            </div>
            <div class="box">
                <div class="box-img">
                    <img src="<?php echo get_template_directory_uri(); ?>/img/Návrh bez názvu (3) 1.png" alt="">
                </div>
                <h2>Elegance Hearts Track Pants</h2>
                <p class="price">30€</p>
            </div>
        </div>
    </div>
</section>



<section id="about">
    <div class="about-container">
        <div class="about-text">
            <h2>O nás</h2>
            <p>Jsme značka <strong>Vallium</strong> zaměřující se na novodobou módu. Naše vášeň a inovace spojují tradiční eleganci s moderním výrazem. 
            Přinášíme kvalitu a originalitu do každého kusu a podporujeme sebevědomý a individuální styl.</p>
            <a href="#gallery" class="btn-about">Prohlédnout kolekci</a>
        </div>

        <div class="about-image">
            <img src="<?php echo get_template_directory_uri(); ?>/img/elegance.png" alt="Vallium kolekce">
        </div>
    </div>
</section>


<section id="contacts">
    <div class="contact-container">
        <h2 class="contact-title">Kontaktujte nás</h2>
        <p class="contact-intro">Máte dotaz nebo se chcete podívat na naši kolekci osobně? Ozvěte se nám nebo nás navštivte v kamenné prodejně v Praze.</p>

        <div class="contact-grid">
            <div class="contact-info">
                <h3>📞 Kontakt</h3>
                <p><strong>Telefon:</strong> +420 123 456 789</p>
                <p><strong>Email:</strong> info@vallium.cz</p>

                <h3>📍 Lokace</h3>
                <p>Nádražní 123, Praha</p>

                <h3>🕐 Otevírací doba</h3>
                <ul class="opening-hours">
                    <li>Pondělí – Čtvrtek: 9:00 – 18:00 <span>(pouze prohlídka kolekce)</span></li>
                    <li>Pátek: 9:00 – 18:00 <span>(možnost nákupu)</span></li>
                    <li>Sobota – Neděle: Zavřeno <span>(E-Shop)</span></li>
                </ul>
            </div>

            <div class="contact-map">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2564.1807384720473!2d14.408855415882906!3d50.072035979426504!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470b94edb39cbebf%3A0xe50c1b15283a8e83!2sN%C3%A1dra%C5%BEn%C3%AD%20123%2C%20150%2000%20Praha%205-Sm%C3%ADchov!5e0!3m2!1scs!2scz!4v1700000000000!5m2!1scs!2scz"
                    width="100%"
                    height="350"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

