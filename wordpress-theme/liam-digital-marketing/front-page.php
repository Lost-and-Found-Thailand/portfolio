<?php
/**
 * Homepage — ported from the static site's index.html. Structure,
 * classes and copy are unchanged; only internal links, asset paths
 * and the contact-info blocks now go through WordPress functions
 * and the shared helpers in inc/template-helpers.php.
 */

defined( 'ABSPATH' ) || exit;

$ldm_meta_title       = get_bloginfo( 'name' ) . ' | Performance Marketing & Growth Systems';
$ldm_meta_description = 'Liam Digital Marketing helps ambitious brands turn paid media, data, creative and technology into measurable business growth. Paid media, conversion tracking, marketing analytics.';
$ldm_meta_canonical   = home_url( '/' );

get_header();

$ldm_img = get_template_directory_uri();
?>

  <!-- 01 HERO -->
  <section class="ldm-hero" id="hero">
    <div class="ldm-hero-grid" aria-hidden="true"></div>
    <canvas class="ldm-network" data-network="hero" aria-hidden="true"></canvas>
    <div class="container ldm-hero-content">
      <div class="ldm-hero-center">
        <span class="eyebrow">Liam &middot; Digital Marketing</span>
        <h1 class="fs-hero">Hi, I&rsquo;m Liam.</h1>
        <p class="ldm-hero-role">Digital Marketing Manager</p>
      </div>
      <div class="ldm-hero-showcase">
        <div class="ldm-hero-side ldm-hero-side--left">
          <span class="ldm-status"><span class="status-dot"></span> Available for select projects</span>
        </div>
        <div class="ldm-hero-photo">
          <div class="ldm-hero-photo-glow" aria-hidden="true"></div>
          <img src="<?php echo esc_url( $ldm_img . '/assets/img/liam-cutout.png' ); ?>" alt="Liam, Digital Marketing Manager" width="640" height="582" loading="eager" fetchpriority="high">
        </div>
        <div class="ldm-hero-side ldm-hero-side--right">
          <p class="lede">Paid media, analytics and conversion tracking that turn ad spend into measurable growth.</p>
          <div class="ldm-hero-ctas">
            <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="btn btn-primary">View My Work &rarr;</a>
            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-secondary">Let's Connect &rarr;</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TRUSTED BY -->
  <section class="ldm-trustbar" id="trusted-by">
    <div class="container">
      <p class="ldm-trustbar-label"><?php esc_html_e( "A few of the brands I've worked with", 'liam-digital-marketing' ); ?></p>
    </div>
    <div class="ldm-trustbar-viewport">
      <div class="ldm-trustbar-track">
          <div class="ldm-trustbar-set">
            <span class="ldm-trustbar-logo ldm-trustbar-logo--tall"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/carpe-diem-beach-club.png' ); ?>" alt="<?php esc_attr_e( 'Carpe Diem Beach Club', 'liam-digital-marketing' ); ?>" width="839" height="986" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/o-ours.png' ); ?>" alt="<?php esc_attr_e( 'O. Ours', 'liam-digital-marketing' ); ?>" width="337" height="193" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/rockfish-uluwatu.png' ); ?>" alt="<?php esc_attr_e( 'Rockfish The Uluwatu', 'liam-digital-marketing' ); ?>" width="362" height="192" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/muang-samui.png' ); ?>" alt="<?php esc_attr_e( 'Muang Samui Holistic Wellness Riviera', 'liam-digital-marketing' ); ?>" width="280" height="224" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/babou.png' ); ?>" alt="<?php esc_attr_e( 'Babou', 'liam-digital-marketing' ); ?>" width="401" height="134" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/noah.png' ); ?>" alt="<?php esc_attr_e( 'Noah', 'liam-digital-marketing' ); ?>" width="1400" height="238" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tabu.png' ); ?>" alt="<?php esc_attr_e( 'Tabu', 'liam-digital-marketing' ); ?>" width="330" height="325" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ulu-cliffhouse.png' ); ?>" alt="<?php esc_attr_e( 'Ulu Cliffhouse', 'liam-digital-marketing' ); ?>" width="194" height="146" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tirtha-bali.png' ); ?>" alt="<?php esc_attr_e( 'Tirtha Bali', 'liam-digital-marketing' ); ?>" width="378" height="396" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xxs"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/hug-ocean.png' ); ?>" alt="<?php esc_attr_e( 'Hug Ocean', 'liam-digital-marketing' ); ?>" width="1867" height="207" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-firefly-club.png' ); ?>" alt="<?php esc_attr_e( 'The Firefly Club', 'liam-digital-marketing' ); ?>" width="450" height="450" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bennys.png' ); ?>" alt="<?php esc_attr_e( 'Benny\'s Cocktails &amp; Grill', 'liam-digital-marketing' ); ?>" width="1024" height="576" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bartolo.png' ); ?>" alt="<?php esc_attr_e( 'Bartolo', 'liam-digital-marketing' ); ?>" width="600" height="367" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bollywood-phuket.png' ); ?>" alt="<?php esc_attr_e( 'Bollywood Phuket', 'liam-digital-marketing' ); ?>" width="733" height="367" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/hug-samui.png' ); ?>" alt="<?php esc_attr_e( 'Hug Samui', 'liam-digital-marketing' ); ?>" width="819" height="765" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/paracetamol-biogesic.png' ); ?>" alt="<?php esc_attr_e( 'Paracetamol Biogesic', 'liam-digital-marketing' ); ?>" width="926" height="333" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bbb.png' ); ?>" alt="<?php esc_attr_e( 'BB&amp;B', 'liam-digital-marketing' ); ?>" width="802" height="377" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ama.png' ); ?>" alt="<?php esc_attr_e( 'AMA', 'liam-digital-marketing' ); ?>" width="2000" height="698" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/arna.png' ); ?>" alt="<?php esc_attr_e( 'ARNA Oceanic Wellness Spa', 'liam-digital-marketing' ); ?>" width="711" height="240" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/united-pharma.png' ); ?>" alt="<?php esc_attr_e( 'United Pharma', 'liam-digital-marketing' ); ?>" width="2288" height="1726" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--tall"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/house-of-om.png' ); ?>" alt="<?php esc_attr_e( 'House of Om', 'liam-digital-marketing' ); ?>" width="436" height="534" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/home-by-ours.png' ); ?>" alt="<?php esc_attr_e( 'Home by Ours', 'liam-digital-marketing' ); ?>" width="279" height="106" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/lulu-bistrot.png' ); ?>" alt="<?php esc_attr_e( 'Lulu Bistrot', 'liam-digital-marketing' ); ?>" width="564" height="392" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/marbela-beach.png' ); ?>" alt="<?php esc_attr_e( 'Marbela Beach', 'liam-digital-marketing' ); ?>" width="696" height="586" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/kyzn.png' ); ?>" alt="<?php esc_attr_e( 'kyzn', 'liam-digital-marketing' ); ?>" width="1335" height="483" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/natuurvlees.png' ); ?>" alt="<?php esc_attr_e( 'natuurVlees.nl', 'liam-digital-marketing' ); ?>" width="858" height="205" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ourspa.png' ); ?>" alt="<?php esc_attr_e( 'Ourspa', 'liam-digital-marketing' ); ?>" width="828" height="173" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/penida-colada.png' ); ?>" alt="<?php esc_attr_e( 'Penida Colada Beach Bar', 'liam-digital-marketing' ); ?>" width="750" height="370" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/royal-finances.png' ); ?>" alt="<?php esc_attr_e( 'Royal Finances', 'liam-digital-marketing' ); ?>" width="724" height="331" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/raw-uluwatu.png' ); ?>" alt="<?php esc_attr_e( 'RAW Uluwatu', 'liam-digital-marketing' ); ?>" width="360" height="148" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/meso.png' ); ?>" alt="<?php esc_attr_e( 'Meso Mediterranean Grill Kitchen', 'liam-digital-marketing' ); ?>" width="1014" height="1014" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/muang-samui-spa-resort.png' ); ?>" alt="<?php esc_attr_e( 'Muang Samui Spa Resort', 'liam-digital-marketing' ); ?>" width="624" height="580" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/mood-by-ours.png' ); ?>" alt="<?php esc_attr_e( 'Mood by Ours', 'liam-digital-marketing' ); ?>" width="275" height="107" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--tall"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/mel-francis-villas.png' ); ?>" alt="<?php esc_attr_e( 'Mel Francis Villas', 'liam-digital-marketing' ); ?>" width="629" height="748" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/raw-ubud.png' ); ?>" alt="<?php esc_attr_e( 'RAW Ubud', 'liam-digital-marketing' ); ?>" width="288" height="116" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/chalong-bay.png' ); ?>" alt="<?php esc_attr_e( 'Chalong Bay', 'liam-digital-marketing' ); ?>" width="2016" height="546" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/athlean.png' ); ?>" alt="<?php esc_attr_e( 'Athlean', 'liam-digital-marketing' ); ?>" width="655" height="363" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xxs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/cash-depot.png' ); ?>" alt="<?php esc_attr_e( 'Cash-Depot', 'liam-digital-marketing' ); ?>" width="745" height="98" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/simple-pret.png' ); ?>" alt="<?php esc_attr_e( 'Simple Prêt', 'liam-digital-marketing' ); ?>" width="748" height="427" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/nuhuman-raw.png' ); ?>" alt="<?php esc_attr_e( 'nüHuman RAW', 'liam-digital-marketing' ); ?>" width="366" height="144" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/shaz.png' ); ?>" alt="<?php esc_attr_e( 'Shaz Aesthetic & Medi Spa', 'liam-digital-marketing' ); ?>" width="751" height="221" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/simba-sea-trips.png' ); ?>" alt="<?php esc_attr_e( 'Simba Sea Trips Phuket', 'liam-digital-marketing' ); ?>" width="1085" height="1108" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/soho-pool-club.png' ); ?>" alt="<?php esc_attr_e( 'Soho Pool Club Phuket', 'liam-digital-marketing' ); ?>" width="2858" height="2858" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/steam-cleaning-phuket.png' ); ?>" alt="<?php esc_attr_e( 'Steam Cleaning Phuket', 'liam-digital-marketing' ); ?>" width="886" height="667" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-barrel-wine-merchant.png' ); ?>" alt="<?php esc_attr_e( 'The Barrel Wine Merchant', 'liam-digital-marketing' ); ?>" width="926" height="944" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-beach-by-ours.png' ); ?>" alt="<?php esc_attr_e( 'The Beach by Ours', 'liam-digital-marketing' ); ?>" width="603" height="429" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/steam-cleaning-bangkok.png' ); ?>" alt="<?php esc_attr_e( 'Steam Cleaning Bangkok', 'liam-digital-marketing' ); ?>" width="772" height="622" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/trader2b.png' ); ?>" alt="<?php esc_attr_e( 'trader2B', 'liam-digital-marketing' ); ?>" width="633" height="180" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/unity.png' ); ?>" alt="<?php esc_attr_e( 'U.N.I.T.Y', 'liam-digital-marketing' ); ?>" width="372" height="76" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tribal-fitness.png' ); ?>" alt="<?php esc_attr_e( 'Tribal Fitness', 'liam-digital-marketing' ); ?>" width="3129" height="763" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tempo.png' ); ?>" alt="<?php esc_attr_e( 'Tempo Restaurant Lounge KTV', 'liam-digital-marketing' ); ?>" width="968" height="501" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-distillery-phuket.png' ); ?>" alt="<?php esc_attr_e( 'The Distillery Phuket', 'liam-digital-marketing' ); ?>" width="928" height="353" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-dreamer-phuket.png' ); ?>" alt="<?php esc_attr_e( 'The Dreamer Phuket', 'liam-digital-marketing' ); ?>" width="1069" height="663" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/south-east-asia-development.png' ); ?>" alt="<?php esc_attr_e( 'South East Asia Development Co., Ltd.', 'liam-digital-marketing' ); ?>" width="400" height="400" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-9th-degree.png' ); ?>" alt="<?php esc_attr_e( 'The 9th Degree', 'liam-digital-marketing' ); ?>" width="1889" height="601" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/muang-samui-group.png' ); ?>" alt="<?php esc_attr_e( 'Muang Samui Group', 'liam-digital-marketing' ); ?>" width="978" height="978" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/burnt.png' ); ?>" alt="<?php esc_attr_e( 'Burnt at Ulu Cliffhouse', 'liam-digital-marketing' ); ?>" width="2745" height="1762" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/cave-rai-ra-trustbar.png' ); ?>" alt="<?php esc_attr_e( 'Cave Rai Ra', 'liam-digital-marketing' ); ?>" width="1616" height="309" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/simple-financial-trustbar.png' ); ?>" alt="<?php esc_attr_e( 'Simple Financial', 'liam-digital-marketing' ); ?>" width="1073" height="720" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/flying-pig-thao-dien.png' ); ?>" alt="<?php esc_attr_e( 'Flying Pig Thao Dien', 'liam-digital-marketing' ); ?>" width="542" height="542" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/peso.png' ); ?>" alt="<?php esc_attr_e( 'Peso', 'liam-digital-marketing' ); ?>" width="142" height="40" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/nitan.png' ); ?>" alt="<?php esc_attr_e( 'Nitan', 'liam-digital-marketing' ); ?>" width="183" height="117" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/aum.png' ); ?>" alt="<?php esc_attr_e( 'aum.', 'liam-digital-marketing' ); ?>" width="155" height="45" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/arden.png' ); ?>" alt="<?php esc_attr_e( 'arden.', 'liam-digital-marketing' ); ?>" width="354" height="79" loading="lazy"></span>
          </div>
          <div class="ldm-trustbar-set" aria-hidden="true">
            <span class="ldm-trustbar-logo ldm-trustbar-logo--tall"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/carpe-diem-beach-club.png' ); ?>" alt="<?php esc_attr_e( 'Carpe Diem Beach Club', 'liam-digital-marketing' ); ?>" width="839" height="986" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/o-ours.png' ); ?>" alt="<?php esc_attr_e( 'O. Ours', 'liam-digital-marketing' ); ?>" width="337" height="193" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/rockfish-uluwatu.png' ); ?>" alt="<?php esc_attr_e( 'Rockfish The Uluwatu', 'liam-digital-marketing' ); ?>" width="362" height="192" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/muang-samui.png' ); ?>" alt="<?php esc_attr_e( 'Muang Samui Holistic Wellness Riviera', 'liam-digital-marketing' ); ?>" width="280" height="224" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/babou.png' ); ?>" alt="<?php esc_attr_e( 'Babou', 'liam-digital-marketing' ); ?>" width="401" height="134" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/noah.png' ); ?>" alt="<?php esc_attr_e( 'Noah', 'liam-digital-marketing' ); ?>" width="1400" height="238" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tabu.png' ); ?>" alt="<?php esc_attr_e( 'Tabu', 'liam-digital-marketing' ); ?>" width="330" height="325" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ulu-cliffhouse.png' ); ?>" alt="<?php esc_attr_e( 'Ulu Cliffhouse', 'liam-digital-marketing' ); ?>" width="194" height="146" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tirtha-bali.png' ); ?>" alt="<?php esc_attr_e( 'Tirtha Bali', 'liam-digital-marketing' ); ?>" width="378" height="396" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xxs"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/hug-ocean.png' ); ?>" alt="<?php esc_attr_e( 'Hug Ocean', 'liam-digital-marketing' ); ?>" width="1867" height="207" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-firefly-club.png' ); ?>" alt="<?php esc_attr_e( 'The Firefly Club', 'liam-digital-marketing' ); ?>" width="450" height="450" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bennys.png' ); ?>" alt="<?php esc_attr_e( 'Benny\'s Cocktails &amp; Grill', 'liam-digital-marketing' ); ?>" width="1024" height="576" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bartolo.png' ); ?>" alt="<?php esc_attr_e( 'Bartolo', 'liam-digital-marketing' ); ?>" width="600" height="367" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bollywood-phuket.png' ); ?>" alt="<?php esc_attr_e( 'Bollywood Phuket', 'liam-digital-marketing' ); ?>" width="733" height="367" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/hug-samui.png' ); ?>" alt="<?php esc_attr_e( 'Hug Samui', 'liam-digital-marketing' ); ?>" width="819" height="765" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/paracetamol-biogesic.png' ); ?>" alt="<?php esc_attr_e( 'Paracetamol Biogesic', 'liam-digital-marketing' ); ?>" width="926" height="333" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/bbb.png' ); ?>" alt="<?php esc_attr_e( 'BB&amp;B', 'liam-digital-marketing' ); ?>" width="802" height="377" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ama.png' ); ?>" alt="<?php esc_attr_e( 'AMA', 'liam-digital-marketing' ); ?>" width="2000" height="698" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/arna.png' ); ?>" alt="<?php esc_attr_e( 'ARNA Oceanic Wellness Spa', 'liam-digital-marketing' ); ?>" width="711" height="240" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/united-pharma.png' ); ?>" alt="<?php esc_attr_e( 'United Pharma', 'liam-digital-marketing' ); ?>" width="2288" height="1726" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--tall"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/house-of-om.png' ); ?>" alt="<?php esc_attr_e( 'House of Om', 'liam-digital-marketing' ); ?>" width="436" height="534" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/home-by-ours.png' ); ?>" alt="<?php esc_attr_e( 'Home by Ours', 'liam-digital-marketing' ); ?>" width="279" height="106" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/lulu-bistrot.png' ); ?>" alt="<?php esc_attr_e( 'Lulu Bistrot', 'liam-digital-marketing' ); ?>" width="564" height="392" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/marbela-beach.png' ); ?>" alt="<?php esc_attr_e( 'Marbela Beach', 'liam-digital-marketing' ); ?>" width="696" height="586" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/kyzn.png' ); ?>" alt="<?php esc_attr_e( 'kyzn', 'liam-digital-marketing' ); ?>" width="1335" height="483" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/natuurvlees.png' ); ?>" alt="<?php esc_attr_e( 'natuurVlees.nl', 'liam-digital-marketing' ); ?>" width="858" height="205" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ourspa.png' ); ?>" alt="<?php esc_attr_e( 'Ourspa', 'liam-digital-marketing' ); ?>" width="828" height="173" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/penida-colada.png' ); ?>" alt="<?php esc_attr_e( 'Penida Colada Beach Bar', 'liam-digital-marketing' ); ?>" width="750" height="370" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/royal-finances.png' ); ?>" alt="<?php esc_attr_e( 'Royal Finances', 'liam-digital-marketing' ); ?>" width="724" height="331" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/raw-uluwatu.png' ); ?>" alt="<?php esc_attr_e( 'RAW Uluwatu', 'liam-digital-marketing' ); ?>" width="360" height="148" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/meso.png' ); ?>" alt="<?php esc_attr_e( 'Meso Mediterranean Grill Kitchen', 'liam-digital-marketing' ); ?>" width="1014" height="1014" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/muang-samui-spa-resort.png' ); ?>" alt="<?php esc_attr_e( 'Muang Samui Spa Resort', 'liam-digital-marketing' ); ?>" width="624" height="580" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/mood-by-ours.png' ); ?>" alt="<?php esc_attr_e( 'Mood by Ours', 'liam-digital-marketing' ); ?>" width="275" height="107" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--tall"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/mel-francis-villas.png' ); ?>" alt="<?php esc_attr_e( 'Mel Francis Villas', 'liam-digital-marketing' ); ?>" width="629" height="748" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/raw-ubud.png' ); ?>" alt="<?php esc_attr_e( 'RAW Ubud', 'liam-digital-marketing' ); ?>" width="288" height="116" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/chalong-bay.png' ); ?>" alt="<?php esc_attr_e( 'Chalong Bay', 'liam-digital-marketing' ); ?>" width="2016" height="546" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/athlean.png' ); ?>" alt="<?php esc_attr_e( 'Athlean', 'liam-digital-marketing' ); ?>" width="655" height="363" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xxs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/cash-depot.png' ); ?>" alt="<?php esc_attr_e( 'Cash-Depot', 'liam-digital-marketing' ); ?>" width="745" height="98" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/simple-pret.png' ); ?>" alt="<?php esc_attr_e( 'Simple Prêt', 'liam-digital-marketing' ); ?>" width="748" height="427" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/nuhuman-raw.png' ); ?>" alt="<?php esc_attr_e( 'nüHuman RAW', 'liam-digital-marketing' ); ?>" width="366" height="144" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/shaz.png' ); ?>" alt="<?php esc_attr_e( 'Shaz Aesthetic & Medi Spa', 'liam-digital-marketing' ); ?>" width="751" height="221" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/simba-sea-trips.png' ); ?>" alt="<?php esc_attr_e( 'Simba Sea Trips Phuket', 'liam-digital-marketing' ); ?>" width="1085" height="1108" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/soho-pool-club.png' ); ?>" alt="<?php esc_attr_e( 'Soho Pool Club Phuket', 'liam-digital-marketing' ); ?>" width="2858" height="2858" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/steam-cleaning-phuket.png' ); ?>" alt="<?php esc_attr_e( 'Steam Cleaning Phuket', 'liam-digital-marketing' ); ?>" width="886" height="667" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-barrel-wine-merchant.png' ); ?>" alt="<?php esc_attr_e( 'The Barrel Wine Merchant', 'liam-digital-marketing' ); ?>" width="926" height="944" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-beach-by-ours.png' ); ?>" alt="<?php esc_attr_e( 'The Beach by Ours', 'liam-digital-marketing' ); ?>" width="603" height="429" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/steam-cleaning-bangkok.png' ); ?>" alt="<?php esc_attr_e( 'Steam Cleaning Bangkok', 'liam-digital-marketing' ); ?>" width="772" height="622" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/trader2b.png' ); ?>" alt="<?php esc_attr_e( 'trader2B', 'liam-digital-marketing' ); ?>" width="633" height="180" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/unity.png' ); ?>" alt="<?php esc_attr_e( 'U.N.I.T.Y', 'liam-digital-marketing' ); ?>" width="372" height="76" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tribal-fitness.png' ); ?>" alt="<?php esc_attr_e( 'Tribal Fitness', 'liam-digital-marketing' ); ?>" width="3129" height="763" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tempo.png' ); ?>" alt="<?php esc_attr_e( 'Tempo Restaurant Lounge KTV', 'liam-digital-marketing' ); ?>" width="968" height="501" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-distillery-phuket.png' ); ?>" alt="<?php esc_attr_e( 'The Distillery Phuket', 'liam-digital-marketing' ); ?>" width="928" height="353" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-dreamer-phuket.png' ); ?>" alt="<?php esc_attr_e( 'The Dreamer Phuket', 'liam-digital-marketing' ); ?>" width="1069" height="663" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/south-east-asia-development.png' ); ?>" alt="<?php esc_attr_e( 'South East Asia Development Co., Ltd.', 'liam-digital-marketing' ); ?>" width="400" height="400" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/the-9th-degree.png' ); ?>" alt="<?php esc_attr_e( 'The 9th Degree', 'liam-digital-marketing' ); ?>" width="1889" height="601" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/muang-samui-group.png' ); ?>" alt="<?php esc_attr_e( 'Muang Samui Group', 'liam-digital-marketing' ); ?>" width="978" height="978" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--sm3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/burnt.png' ); ?>" alt="<?php esc_attr_e( 'Burnt at Ulu Cliffhouse', 'liam-digital-marketing' ); ?>" width="2745" height="1762" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/cave-rai-ra-trustbar.png' ); ?>" alt="<?php esc_attr_e( 'Cave Rai Ra', 'liam-digital-marketing' ); ?>" width="1616" height="309" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--md"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/simple-financial-trustbar.png' ); ?>" alt="<?php esc_attr_e( 'Simple Financial', 'liam-digital-marketing' ); ?>" width="1073" height="720" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--lg"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/flying-pig-thao-dien.png' ); ?>" alt="<?php esc_attr_e( 'Flying Pig Thao Dien', 'liam-digital-marketing' ); ?>" width="542" height="542" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/peso.png' ); ?>" alt="<?php esc_attr_e( 'Peso', 'liam-digital-marketing' ); ?>" width="142" height="40" loading="lazy"></span>
            <span class="ldm-trustbar-logo"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/nitan.png' ); ?>" alt="<?php esc_attr_e( 'Nitan', 'liam-digital-marketing' ); ?>" width="183" height="117" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs3"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/aum.png' ); ?>" alt="<?php esc_attr_e( 'aum.', 'liam-digital-marketing' ); ?>" width="155" height="45" loading="lazy"></span>
            <span class="ldm-trustbar-logo ldm-trustbar-logo--xs2"><img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/arden.png' ); ?>" alt="<?php esc_attr_e( 'arden.', 'liam-digital-marketing' ); ?>" width="354" height="79" loading="lazy"></span>
          </div>
      </div>
    </div>
  </section>

  <!-- 02 INTRODUCTION -->
  <section class="ldm-lens-host" id="intro" style="padding-top: var(--space-section);">
    <div class="ldm-lens-field container" aria-hidden="true">
      <div class="ldm-lens-layer ldm-lens-blurred">
        <span style="top:40%;left:3%;">Audience</span>
        <span style="top:80%;left:7%;">Signals</span>
        <span style="top:35%;left:91%;">Data</span>
        <span style="top:70%;left:93%;">Patterns</span>
        <span style="top:55%;left:1%;">Insight</span>
      </div>
    </div>
    <div class="container container-narrow">
      <div class="reveal">
        <span class="eyebrow">Introduction</span>
        <h2 class="fs-h2" style="margin:16px 0 24px;">Digital marketing, built around data.</h2>
        <p class="lede" style="max-width:none;">I'm a digital marketer who works across paid media, analytics, tracking and conversion optimization. I enjoy turning complex marketing data into clear strategies that produce measurable results: from 15x average ROAS to as high as 300x on top-performing campaigns.</p>
      </div>
    </div>
  </section>

  <!-- Capability marquee -->
  <div class="ldm-marquee-wrap" aria-hidden="true">
    <div class="ldm-marquee-track">
      <span>Paid Media</span><span>Lead Generation</span><span>Conversion Tracking</span><span>Performance Marketing</span><span>Analytics &amp; Attribution</span>
      <span>Paid Media</span><span>Lead Generation</span><span>Conversion Tracking</span><span>Performance Marketing</span><span>Analytics &amp; Attribution</span>
    </div>
  </div>

  <!-- 3D SCENE -->
  <section class="ldm-section container" id="scene">
    <div class="reveal">
      <span class="eyebrow">The AI Shift</span>
      <h2 class="fs-h2" style="margin:16px 0 24px;">Marketing is getting smarter. Your growth system should too.</h2>
      <p class="lede" style="max-width:none;">The future of marketing is more connected, more intelligent, and always moving.</p>
    </div>
    <div class="ldm-spline-card reveal">
      <canvas id="ldm-spline-canvas" data-spline-scene="<?php echo esc_url( get_template_directory_uri() . '/assets/vendor/spline/scene.splinecode' ); ?>" aria-hidden="true"></canvas>
    </div>
  </section>

  <!-- 03 SELECTED WORK -->
  <section class="ldm-section container" id="work">
    <div class="ldm-section-head reveal">
      <span class="eyebrow">Selected Work</span>
      <h2 class="fs-h2">Campaigns and growth systems built to perform.</h2>
      <p class="lede">A selection of campaigns, growth systems and digital projects built to deliver measurable results.</p>
    </div>

    <div class="ldm-case-list">
      <a href="<?php echo esc_url( ldm_case_study_url( 'rockfish-the-uluwatu' ) ); ?>" class="ldm-case reveal">
        <div class="ldm-case-media">
          <span class="badge">Cliffside Restaurant</span>
          <img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/rockfish-uluwatu-photo.jpg' ); ?>" alt="The clifftop dining deck at Rockfish The Uluwatu" loading="lazy" width="1200" height="900">
        </div>
        <div class="ldm-case-body">
          <div class="ldm-case-title"><span class="title-text">Rockfish The Uluwatu</span> <span class="arrow">&rarr;</span></div>
          <div class="ldm-case-industry">Paid Media &middot; Full-Funnel Marketing &middot; Conversion Rate Optimization</div>
          <p class="ldm-case-desc">One of Bali's most recognizable cliffside dining destinations, tracked closely enough to trace every diner and event booking back to the ad spend that drove it.</p>
          <div class="ldm-case-result">+32,500% <span class="label">ROAS</span></div>
        </div>
      </a>

      <a href="<?php echo esc_url( ldm_case_study_url( 'noah-yacht-club' ) ); ?>" class="ldm-case reveal">
        <div class="ldm-case-media">
          <span class="badge">Yacht Club</span>
          <img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/noah-yacht-case.jpg' ); ?>" alt="Noah Yacht Club performance marketing case study" loading="lazy" width="1200" height="900">
        </div>
        <div class="ldm-case-body">
          <div class="ldm-case-title"><span class="title-text">Noah Yacht Club</span> <span class="arrow">&rarr;</span></div>
          <div class="ldm-case-industry">Performance Marketing &middot; Analytics &middot; Conversion Tracking</div>
          <p class="ldm-case-desc">Since opening day in Phuket, Noah Yacht Club's catamaran trips and private charters have stayed booked two months out, powered by full-funnel paid media.</p>
          <div class="ldm-case-result">+3,373% <span class="label">ROAS</span></div>
        </div>
      </a>

      <a href="<?php echo esc_url( ldm_case_study_url( 'ours-group' ) ); ?>" class="ldm-case reveal">
        <div class="ldm-case-media">
          <span class="badge">Hospitality Group</span>
          <img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/ours-group-photo.jpg' ); ?>" alt="A packed dance floor under pink laser lights and hanging rattan lanterns at an Ours Group venue in Uluwatu" loading="lazy" width="1200" height="900">
        </div>
        <div class="ldm-case-body">
          <div class="ldm-case-title"><span class="title-text">Ours Group</span> <span class="arrow">&rarr;</span></div>
          <div class="ldm-case-industry">Performance Marketing &middot; Analytics &middot; Conversion Tracking</div>
          <p class="ldm-case-desc">One shared tracking system spans seven Uluwatu venues, built to prove which campaigns actually drive bookings at each individual address across the group.</p>
          <div class="ldm-case-result">+7,244% <span class="label">ROAS</span></div>
        </div>
      </a>

      <a href="<?php echo esc_url( home_url( '/case-study/' ) ); ?>" class="ldm-case reveal">
        <div class="ldm-case-media">
          <span class="badge">Luxury Weddings</span>
          <img src="<?php echo esc_url( $ldm_img . '/assets/img/clients/tirtha-bali.jpg' ); ?>" alt="<?php esc_attr_e( 'Aerial view of the Tirtha Bali clifftop wedding venue', 'liam-digital-marketing' ); ?>" loading="lazy" width="1200" height="900">
        </div>
        <div class="ldm-case-body">
          <div class="ldm-case-title"><span class="title-text">Tirtha Bali</span> <span class="arrow">&rarr;</span></div>
          <div class="ldm-case-industry">Paid Media &middot; Lead Generation &middot; Conversion Tracking</div>
          <p class="ldm-case-desc">Generating higher-quality international wedding enquiries for this luxury clifftop venue through targeted paid media and full-funnel conversion tracking.</p>
          <div class="ldm-case-result">+3,628% <span class="label">ROAS</span></div>
        </div>
      </a>
    </div>

    <div style="margin-top: var(--gap-lg); text-align:center;">
      <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="btn btn-secondary reveal">View All Work</a>
    </div>
  </section>

  <!-- 04 SERVICES -->
  <section class="ldm-section container" id="services">
    <div class="ldm-section-head reveal">
      <span class="eyebrow">What I Do</span>
      <h2 class="fs-h2">Strategy, media and data working as one system.</h2>
    </div>
    <div class="ldm-services-grid reveal">
      <div class="ldm-service">
        <div class="index">01</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 21V10M12 21V4M19 21v-7"/></svg>
        <h3>Paid Media</h3>
        <p>Meta, Google, TikTok and LinkedIn Ads, plus Performance Max and Search campaigns built for efficiency.</p>
      </div>
      <div class="ldm-service">
        <div class="index">02</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16l-6.5 8v6l-3 1.5v-7.5z"/></svg>
        <h3>Lead Generation</h3>
        <p>Campaigns designed around qualified bookings and enquiries rather than vanity metrics.</p>
      </div>
      <div class="ldm-service">
        <div class="index">03</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.5"/></svg>
        <h3>Conversion Tracking</h3>
        <p>GA4, Google Tag Manager, Meta Pixel, conversion APIs and event tracking.</p>
      </div>
      <div class="ldm-service">
        <div class="index">04</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 17l5-5 4 4 7-9"/><path d="M15 7h5v5"/></svg>
        <h3>Marketing Analytics</h3>
        <p>Measurement systems, dashboards, attribution and campaign analysis.</p>
      </div>
      <div class="ldm-service">
        <div class="index">05</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3l6 16 2.2-6.4L20 10.4z"/></svg>
        <h3>Conversion Optimization</h3>
        <p>Landing pages, forms, funnels and conversion journeys that perform.</p>
      </div>
      <div class="ldm-service">
        <div class="index">06</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5z"/></svg>
        <h3>Growth &amp; Digital Strategy</h3>
        <p>SEO, SEM, social and email working alongside paid media in one growth plan.</p>
      </div>
      <div class="ldm-service">
        <div class="index">07</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.8 4.8L18.5 9l-4.7 1.2L12 15l-1.8-4.8L5.5 9l4.7-1.2z"/><path d="M19 15l.9 2.4L22 18l-2.1.6L19 21l-.9-2.4L16 18l2.1-.6z"/></svg>
        <h3>AI &amp; Answer Engine Optimization</h3>
        <p>AEO, AIO, GEO and ACO, so content gets found and cited across AI-driven search, not just traditional rankings.</p>
      </div>
      <div class="ldm-service">
        <div class="index">08</div>
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="14" height="14" rx="3"/><circle cx="8" cy="11" r="1"/><circle cx="14" cy="11" r="1"/><path d="M8 14.5c1.2 1 3 1 4 0"/><path d="M20 9v6"/></svg>
        <h3>AI Automation &amp; Bots</h3>
        <p>One-click AI dashboards, automated reporting, and WhatsApp bots that clients and the team can message for instant results and suggestions.</p>
      </div>
    </div>
  </section>

  <!-- 05 TECH / SKILLS & TOOLS -->
  <section class="ldm-section container" id="skills-tools">
    <div class="ldm-section-head reveal">
      <span class="eyebrow">Skills &amp; Tools</span>
      <h2 class="fs-h2">The technology stack behind the strategy.</h2>
    </div>
    <div class="ldm-tech-grid reveal">
      <div class="ldm-tech-cat">
        <h4>Advertising</h4>
        <div class="ldm-tech-pills"><span class="tag">Meta Ads</span><span class="tag">Google Ads</span><span class="tag">TikTok Ads</span><span class="tag">LinkedIn Ads</span><span class="tag">Telegram Ads</span><span class="tag">X Ads</span><span class="tag">Pinterest Ads</span><span class="tag">Snapchat Ads</span><span class="tag">Performance Max</span><span class="tag">Google Search</span></div>
      </div>
      <div class="ldm-tech-cat">
        <h4>Analytics</h4>
        <div class="ldm-tech-pills"><span class="tag">GA4</span><span class="tag">Looker Studio</span><span class="tag">Google Analytics</span><span class="tag">Attribution Modeling</span><span class="tag">Data Visualization</span><span class="tag">BigQuery</span><span class="tag">Mixpanel</span><span class="tag">Amplitude</span></div>
      </div>
      <div class="ldm-tech-cat">
        <h4>Tracking</h4>
        <div class="ldm-tech-pills"><span class="tag">Google Tag Manager</span><span class="tag">Meta Pixel</span><span class="tag">Conversion Tracking</span><span class="tag">Server-side Tracking</span><span class="tag">Stape.io</span><span class="tag">Segment</span></div>
      </div>
      <div class="ldm-tech-cat">
        <h4>CRM / Automation</h4>
        <div class="ldm-tech-pills"><span class="tag">HubSpot</span><span class="tag">Lead Management</span><span class="tag">Marketing Automation</span><span class="tag">CRM Integration</span><span class="tag">Zapier</span><span class="tag">Make</span><span class="tag">Klaviyo</span><span class="tag">ActiveCampaign</span></div>
      </div>
      <div class="ldm-tech-cat">
        <h4>Websites</h4>
        <div class="ldm-tech-pills"><span class="tag">WordPress</span><span class="tag">Lovable</span><span class="tag">Webflow</span><span class="tag">Framer</span><span class="tag">Landing Pages</span><span class="tag">Conversion Optimization</span></div>
      </div>
      <div class="ldm-tech-cat">
        <h4>E-commerce</h4>
        <div class="ldm-tech-pills"><span class="tag">Shopify</span><span class="tag">WooCommerce</span><span class="tag">Shopee</span><span class="tag">Lazada</span><span class="tag">Amazon</span><span class="tag">Google Merchant Center</span></div>
      </div>
      <div class="ldm-tech-cat">
        <h4>AI Tools</h4>
        <div class="ldm-tech-pills"><span class="tag">Claude</span><span class="tag">ChatGPT</span><span class="tag">Gemini</span><span class="tag">Cursor</span><span class="tag">Perplexity</span><span class="tag">Midjourney</span><span class="tag">n8n</span></div>
      </div>
    </div>
  </section>

  <!-- CERTIFICATIONS -->
  <section class="ldm-section container">
    <div class="ldm-section-head reveal">
      <span class="eyebrow">Certifications</span>
      <h2 class="fs-h2">Certified Across the Platforms I Use Most.</h2>
    </div>
    <div class="ldm-cert-grid reveal">
      <div class="ldm-cert-card">
        <svg class="ldm-cert-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.915 4.03c-1.968 0-3.683 1.28-4.871 3.113C.704 9.208 0 11.883 0 14.449c0 .706.07 1.369.21 1.973a6.624 6.624 0 0 0 .265.86 5.297 5.297 0 0 0 .371.761c.696 1.159 1.818 1.927 3.593 1.927 1.497 0 2.633-.671 3.965-2.444.76-1.012 1.144-1.626 2.663-4.32l.756-1.339.186-.325c.061.1.121.196.183.3l2.152 3.595c.724 1.21 1.665 2.556 2.47 3.314 1.046.987 1.992 1.22 3.06 1.22 1.075 0 1.876-.355 2.455-.843a3.743 3.743 0 0 0 .81-.973c.542-.939.861-2.127.861-3.745 0-2.72-.681-5.357-2.084-7.45-1.282-1.912-2.957-2.93-4.716-2.93-1.047 0-2.088.467-3.053 1.308-.652.57-1.257 1.29-1.82 2.05-.69-.875-1.335-1.547-1.958-2.056-1.182-.966-2.315-1.303-3.454-1.303zm10.16 2.053c1.147 0 2.188.758 2.992 1.999 1.132 1.748 1.647 4.195 1.647 6.4 0 1.548-.368 2.9-1.839 2.9-.58 0-1.027-.23-1.664-1.004-.496-.601-1.343-1.878-2.832-4.358l-.617-1.028a44.908 44.908 0 0 0-1.255-1.98c.07-.109.141-.224.211-.327 1.12-1.667 2.118-2.602 3.358-2.602zm-10.201.553c1.265 0 2.058.791 2.675 1.446.307.327.737.871 1.234 1.579l-1.02 1.566c-.757 1.163-1.882 3.017-2.837 4.338-1.191 1.649-1.81 1.817-2.486 1.817-.524 0-1.038-.237-1.383-.794-.263-.426-.464-1.13-.464-2.046 0-2.221.63-4.535 1.66-6.088.454-.687.964-1.226 1.533-1.533a2.264 2.264 0 0 1 1.088-.285z"></path></svg>
        <span>Meta Certified Media Buyer</span>
      </div>
      <div class="ldm-cert-card">
        <svg class="ldm-cert-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3.9998 22.9291C1.7908 22.9291 0 21.1383 0 18.9293s1.7908-3.9998 3.9998-3.9998 3.9998 1.7908 3.9998 3.9998-1.7908 3.9998-3.9998 3.9998zm19.4643-6.0004L15.4632 3.072C14.3586 1.1587 11.9121.5028 9.9988 1.6074S7.4295 5.1585 8.5341 7.0718l8.0009 13.8567c1.1046 1.9133 3.5511 2.5679 5.4644 1.4646 1.9134-1.1046 2.568-3.5511 1.4647-5.4644zM7.5137 4.8438L1.5645 15.1484A4.5 4.5 0 0 1 4 14.4297c2.5597-.0075 4.6248 2.1585 4.4941 4.7148l3.2168-5.5723-3.6094-6.25c-.4499-.7793-.6322-1.6394-.5878-2.4784z"></path></svg>
        <span>Google Ads Certified</span>
      </div>
      <div class="ldm-cert-card">
        <svg class="ldm-cert-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.164 7.93V5.084a2.198 2.198 0 001.267-1.978v-.067A2.2 2.2 0 0017.238.845h-.067a2.2 2.2 0 00-2.193 2.193v.067a2.196 2.196 0 001.252 1.973l.013.006v2.852a6.22 6.22 0 00-2.969 1.31l.012-.01-7.828-6.095A2.497 2.497 0 104.3 4.656l-.012.006 7.697 5.991a6.176 6.176 0 00-1.038 3.446c0 1.343.425 2.588 1.147 3.607l-.013-.02-2.342 2.343a1.968 1.968 0 00-.58-.095h-.002a2.033 2.033 0 102.033 2.033 1.978 1.978 0 00-.1-.595l.005.014 2.317-2.317a6.247 6.247 0 104.782-11.134l-.036-.005zm-.964 9.378a3.206 3.206 0 113.215-3.207v.002a3.206 3.206 0 01-3.207 3.207z"></path></svg>
        <span>HubSpot Certified</span>
      </div>
      <div class="ldm-cert-card">
        <svg class="ldm-cert-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22.84 2.9982v17.9987c.0086 1.6473-1.3197 2.9897-2.967 2.9984a2.9808 2.9808 0 01-.3677-.0208c-1.528-.226-2.6477-1.5558-2.6105-3.1V3.1204c-.0369-1.5458 1.0856-2.8762 2.6157-3.1 1.6361-.1915 3.1178.9796 3.3093 2.6158.014.1201.0208.241.0202.3619zM4.1326 18.0548c-1.6417 0-2.9726 1.331-2.9726 2.9726C1.16 22.6691 2.4909 24 4.1326 24s2.9726-1.3309 2.9726-2.9726-1.331-2.9726-2.9726-2.9726zm7.8728-9.0098c-.0171 0-.0342 0-.0513.0003-1.6495.0904-2.9293 1.474-2.891 3.1256v7.9846c0 2.167.9535 3.4825 2.3505 3.763 1.6118.3266 3.1832-.7152 3.5098-2.327.04-.1974.06-.3983.0593-.5998v-8.9585c.003-1.6474-1.33-2.9852-2.9773-2.9882z"></path></svg>
        <span>Google Analytics (GA4) Certified</span>
      </div>
      <div class="ldm-cert-card">
        <svg class="ldm-cert-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"></path></svg>
        <span>TikTok Ads Certified</span>
      </div>
      <div class="ldm-cert-card">
        <svg class="ldm-cert-logo" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"></path></svg>
        <span>LinkedIn Marketing Certified</span>
      </div>
    </div>
  </section>

  <!-- 06 TRUST / METRICS (Results) -->
  <section class="ldm-section container" id="results">
    <div class="ldm-metrics reveal">
      <div class="ldm-metric">
        <div class="ldm-metric-ring">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <circle class="ring-track" cx="60" cy="60" r="52"></circle>
            <circle class="ring-progress" cx="60" cy="60" r="52" pathLength="100"></circle>
          </svg>
          <div class="num"><span data-counter="10" data-prefix="$" data-suffix="M+" class="accent">$0M+</span></div>
        </div>
        <div class="label">Ad spend managed</div>
      </div>
      <div class="ldm-metric">
        <div class="ldm-metric-ring">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <circle class="ring-track" cx="60" cy="60" r="52"></circle>
            <circle class="ring-progress" cx="60" cy="60" r="52" pathLength="100"></circle>
          </svg>
          <div class="num"><span data-counter="100" data-suffix="+" class="accent">0</span></div>
        </div>
        <div class="label">Brands scaled</div>
      </div>
      <div class="ldm-metric">
        <div class="ldm-metric-ring">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <circle class="ring-track" cx="60" cy="60" r="52"></circle>
            <circle class="ring-progress" cx="60" cy="60" r="52" pathLength="100"></circle>
          </svg>
          <div class="num"><span data-counter="15" data-suffix="x" class="accent">0x</span></div>
        </div>
        <div class="label">Average ROAS</div>
      </div>
      <div class="ldm-metric">
        <div class="ldm-metric-ring">
          <svg viewBox="0 0 120 120" aria-hidden="true">
            <circle class="ring-track" cx="60" cy="60" r="52"></circle>
            <circle class="ring-progress" cx="60" cy="60" r="52" pathLength="100"></circle>
          </svg>
          <div class="num"><span data-counter="300" data-suffix="x" class="accent">0x</span></div>
        </div>
        <div class="label">Peak ROAS on top campaigns</div>
      </div>
    </div>
  </section>

  <!-- 07 ABOUT TEASER -->
  <section class="ldm-section container" id="about-teaser">
    <div class="ldm-about reveal">
      <div>
        <span class="eyebrow">About</span>
        <h2 class="fs-h2" style="margin-top:16px;">I work at the intersection of marketing, technology and data.</h2>
      </div>
      <div>
        <p class="lede" style="max-width:56ch;">Digital Marketing Manager with 6+ years managing multi-million-dollar ad budgets across hospitality, e-commerce and professional services, building paid media, tracking and analytics systems that connect ad spend to real business outcomes.</p>
        <div class="ldm-about-stats">
          <div><div class="num"><span data-counter="6" data-suffix="+">0+</span></div><div class="label">Years in performance marketing</div></div>
          <div><div class="num"><span data-counter="100" data-suffix="+">0+</span></div><div class="label">Brands scaled</div></div>
        </div>
        <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="btn btn-secondary" style="margin-top:32px;">More About Me &rarr;</a>
      </div>
    </div>
  </section>

  <!-- 08 PROCESS (Approach) -->
  <section class="ldm-section container" id="process">
    <div class="ldm-section-head reveal">
      <span class="eyebrow">How I Work</span>
      <h2 class="fs-h2">A simple, disciplined process.</h2>
    </div>
    <div class="ldm-process reveal">
      <div class="ldm-process-step">
        <div class="num">01</div>
        <h4>Discover</h4>
        <p>Understand the business, audience and objectives.</p>
      </div>
      <div class="ldm-process-step">
        <div class="num">02</div>
        <h4>Build</h4>
        <p>Develop the campaign, tracking and creative strategy.</p>
      </div>
      <div class="ldm-process-step">
        <div class="num">03</div>
        <h4>Optimize</h4>
        <p>Analyze performance and continuously improve.</p>
      </div>
      <div class="ldm-process-step">
        <div class="num">04</div>
        <h4>Scale</h4>
        <p>Increase what works and eliminate what doesn't.</p>
      </div>
    </div>
  </section>

  <!-- 09 CONTACT CTA -->
  <section class="ldm-section container ldm-contact" id="contact-cta">
    <div class="reveal">
      <svg class="ldm-thread-accent ldm-thread-accent--single" viewBox="0 0 200 22" aria-hidden="true">
        <path pathLength="1" d="M4,16 C55,20 90,3 138,5 C158,6 176,9 194,7"></path>
        <circle cx="194" cy="7" r="2.6"></circle>
      </svg>
      <span class="eyebrow">Contact</span>
      <h2 class="fs-h2" style="margin-top:16px;">Let's Build Something That Performs.</h2>
      <p class="lede">Have a project, campaign or growth challenge? Let's talk. If there's no result, I work for free.</p>
      <div class="ldm-contact-ctas">
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary">Start a Conversation &rarr;</a>
      </div>
      <div class="ldm-contact-links">
        <?php ldm_render_contact_links(); ?>
      </div>
    </div>
  </section>

<?php get_footer(); ?>
