<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>EDC - Église Édifice du Christ</title>

    <!-- mobile responsive meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <base href="{{ asset('') }}">


    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon/favicon-32x32.png') }}" sizes="32x32">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon/favicon-16x16.png') }}" sizes="16x16">
    <link rel="stylesheet" href="{{ asset('fonts/flaticon.css') }}" />


</head>

<body>

    <div class="boxed_wrapper">

        <header class="top-bar">
            <div class="container">
                <div class="column left">
                    <ul class="top-bar-text">
                        <li><i class="icon fa fa-envelope"></i>charitysympathy@info.com</li>
                        <li><i class="icon fa fa-phone"></i>012.9355.121</li>
                    </ul>
                </div>
                <div class="column center">
                    <ul class="social">
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                    </ul>
                </div>
                <div class="column right">
                    <ul class="login-info">
                        <li><a href="#"><i class="icon fa fa-arrow-circle-down"></i>login</a></li>
                        <li><a href="#"><i class="icon fa fa-user"></i>signup</a></li>

                    </ul>
                </div>


            </div>
        </header>

        <section class="theme_menu stricky">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="main-logo">
                            <a href="index.html"><img src="images/logo/edc_logo_sans_fond.png" width="60px" alt=""></a>
                        </div>
                    </div>
                    <div class="col-md-9 menu-column">
                        <nav class="main-menu">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle" data-toggle="collapse"
                                    data-target=".navbar-collapse">
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                            </div>
                            <div class="navbar-collapse collapse clearfix">
                                <ul class="navigation clearfix">
                                    {{-- <li class="dropdown active"><a href="index.html">Home</a>
                                        <ul>
                                            <li><a href="index.html">Home One</a></li>
                                            <li><a href="index-2.html">Home Two</a></li>
                                            <li><a href="index-3.html">Home Three</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">about us</a>
                                        <ul>
                                            <li><a href="about.html">About us</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="causes.html">Causes</a>
                                        <ul>
                                            <li><a href="causes.html">Causes</a></li>
                                            <li><a href="single-cause.html">Single Cause</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="event.html">Events</a>
                                        <ul>
                                            <li><a href="event.html">Events</a></li>
                                            <li><a href="event-details.html">Event Details</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#"> blog </a>
                                        <ul>
                                            <li><a href="blog-large.html">Blog With Sidebar</a></li>
                                            <li><a href="blog-details.html">Blog Single Post</a></li>
                                        </ul>
                                    </li>
                                    <li class="dropdown"><a href="#">pages</a>
                                        <ul>
                                            <li><a href="shop.html">Shop</a></li>
                                            <li><a href="shop-single.html">Product Detail Page</a></li>
                                            <li><a href="error.html">404</a></li>
                                        </ul>
                                    </li> --}}
                                    <li><a href="contact.html">Nous Découvrir</a></li>
                                    <li><a href="contact.html">Nos Actions</a></li>
                                    <li><a href="contact.html">Vie de l'église</a></li>
                                    <li><a href="contact.html">Programmes</a></li>
                                    <li><a href="contact.html">Boutique</a></li>
                                    <li><a href="contact.html">Contact</a></li>
                                </ul>

                                <ul class="mobile-menu clearfix">
                                    <li><a href="contact.html">Nous Découvrir</a></li>
                                    <li><a href="contact.html">Nos Actions</a></li>
                                    <li><a href="contact.html">Vie de l'église</a></li>
                                    <li><a href="contact.html">Programmes</a></li>
                                    <li><a href="contact.html">Boutique</a></li>
                                    <li><a href="contact.html">Contact</a></li>
                                </ul>
                            </div>
                        </nav>
                    </div>

                    {{-- <div class="right-column">
                        <div class="right-area">
                            <div class="nav_side_content">
                                <div class="search_option">
                                    <button class="search tran3s dropdown-toggle color1_bg" id="searchDropdown"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                            class="fa fa-search" aria-hidden="true"></i></button>
                                    <form action="#" class="dropdown-menu" aria-labelledby="searchDropdown">
                                        <input type="text" placeholder="Search...">
                                        <button><i class="fa fa-search" aria-hidden="true"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div> --}}
                </div>


            </div> <!-- End of .conatiner -->
        </section>

        <section class="rev_slider_wrapper">
            <div id="slider1" class="rev_slider" data-version="5.0">
                <ul>
                    <li data-transition="fade">
                        <img src="{{ asset('media/slide/slide_1.jpg') }}" alt="Enfant souriant dans un centre d'accueil" width="1920"
                            height="882" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat"
                            data-bgparallax="1">

                        <div class="tp-caption  tp-resizeme" data-x="left" data-hoffset="15" data-y="top"
                            data-voffset="300" data-transform_idle="o:1;"
                            data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                            data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                            data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                            data-responsive_offset="on" data-start="700">
                            <div class="slide-content-box">
                                <h4>Votre aide peut tout changer</h4>
                                <h1>Ensemble contre <span>la précarité</span></h1>
                                <p>Chaque jour, des milliers de familles luttent pour subvenir à leurs besoins
                                    fondamentaux.<br>
                                    Un simple geste de votre part peut leur redonner espoir et dignité.</p>
                            </div>
                        </div>
                        <div class="tp-caption tp-resizeme" data-x="left" data-hoffset="15" data-y="top"
                            data-voffset="500" data-transform_idle="o:1;"
                            data-transform_in="y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;s:2000;e:Power4.easeInOut;"
                            data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                            data-splitin="none" data-splitout="none" data-responsive_offset="on" data-start="2300">
                            <div class="slide-content-box">
                                <div class="button">
                                    <a class="thm-btn" href="#">Faire un don maintenant</a>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li data-transition="fade">
                        <img src="{{ asset('media/slide/slide_2.jpg') }}" alt="Bénévoles distribuant des repas chauds" width="1920"
                            height="882" data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat"
                            data-bgparallax="1">

                        <div class="tp-caption tp-resizeme" data-x="center" data-hoffset="" data-y="center"
                            data-voffset="-70" data-transform_idle="o:1;"
                            data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                            data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                            data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                            data-responsive_offset="on" data-start="500">
                            <div class="slide-content-box center">
                                <h4>Urgence : 1 enfant sur 5 vit sous le seuil de pauvreté</h4>
                                <h1>Éducation <span>pour tous</span></h1>
                                <p>Nous construisons des écoles et fournissons du matériel scolaire<br>
                                    pour offrir un avenir meilleur aux enfants défavorisés.</p>
                            </div>
                        </div>
                        <div class="tp-caption tp-resizeme" data-x="center" data-hoffset="0" data-y="center"
                            data-voffset="80" data-transform_idle="o:1;"
                            data-transform_in="y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;s:2000;e:Power4.easeInOut;"
                            data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                            data-splitin="none" data-splitout="none" data-responsive_offset="on" data-start="1500">
                            <div class="slide-content-box">
                                <div class="button">
                                    <a class="thm-btn" href="#">Devenir bénévole</a>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li data-transition="fade">
                        <img src="{{ asset('media/slide/slide_3.jpg') }}" alt="Personnes âgées recevant une aide alimentaire"
                            width="1920" height="882" data-bgposition="top center" data-bgfit="cover"
                            data-bgrepeat="no-repeat" data-bgparallax="1">

                        <div class="tp-caption tp-resizeme" data-x="center" data-hoffset="" data-y="center"
                            data-voffset="-70" data-transform_idle="o:1;"
                            data-transform_in="x:[-175%];y:0px;z:0;rX:0;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0.01;s:3000;e:Power3.easeOut;"
                            data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                            data-mask_in="x:[100%];y:0;s:inherit;e:inherit;" data-splitin="none" data-splitout="none"
                            data-responsive_offset="on" data-start="500">
                            <div class="slide-content-box center">
                                <h4>Solidarité avec les plus vulnérables</h4>
                                <h1>Lutter contre <span>l'exclusion</span></h1>
                                <p>Nos programmes d'aide alimentaire et d'hébergement d'urgence<br>
                                    sauvent des vies chaque jour dans votre région.</p>
                            </div>
                        </div>
                        <div class="tp-caption tp-resizeme" data-x="center" data-hoffset="0" data-y="center"
                            data-voffset="80" data-transform_idle="o:1;"
                            data-transform_in="y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;s:2000;e:Power4.easeInOut;"
                            data-transform_out="s:1000;e:Power3.easeInOut;s:1000;e:Power3.easeInOut;"
                            data-splitin="none" data-splitout="none" data-responsive_offset="on" data-start="1500">
                            <div class="slide-content-box">
                                <div class="button">
                                    <a class="thm-btn" href="#">Nos actions en détail</a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        {{-- <section class="urgent-cause">
            <div class="container">
                <div class="row">
                    <div class="col-md-10 col-sm-12 col-md-offset-1">
                        <div class="urgent-cause-slide">
                            <!-- Premier projet - Aide alimentaire -->
                            <div class="item">
                                <div class="clearfix bg-area">
                                    <figure class="img-box">
                                        <img src="images/feature/f.jpg"
                                            alt="Distribution de colis alimentaires par la paroisse">
                                    </figure>

                                    <div class="content">
                                        <h4>Action <span>Solidarité Hiver</span> : Colis alimentaires<br>pour les
                                            <span>plus démunis</span> de notre communauté
                                        </h4>

                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="65">
                                                                <span class="percent">65%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="donate-price"><b>3 250€</b>&nbsp; Collectés sur <span>5 000€</span>
                                            Objectif</div>
                                        <div class="link"><a href="solidarite-hiver.html"
                                                class="thm-btn style-2">Participer</a></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Deuxième projet - Soutien aux familles -->
                            <div class="item">
                                <div class="clearfix bg-area">
                                    <figure class="img-box">
                                        <img src="images/feature/f.jpg" alt="Familles accompagnées par la paroisse">
                                    </figure>

                                    <div class="content">
                                        <h4>Soutien aux <span>familles en difficulté</span><br>de notre <span>communauté
                                                paroissiale</span></h4>
                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="80">
                                                                <span class="percent">80%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="donate-price"><b>8 000€</b>&nbsp; Collectés sur <span>10
                                                000€</span> Objectif</div>
                                        <div class="link"><a href="soutien-familles.html"
                                                class="thm-btn style-2">Soutenir</a></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Troisième projet - Mission humanitaire -->
                            <div class="item">
                                <div class="clearfix bg-area">
                                    <figure class="img-box">
                                        <img src="images/feature/f.jpg" alt="Mission humanitaire en Afrique">
                                    </figure>

                                    <div class="content">
                                        <h4>Mission <span>humanitaire</span> au Burkina Faso<br>Construction d'une
                                            <span>école catholique</span>
                                        </h4>
                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="45">
                                                                <span class="percent">45%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="donate-price"><b>22 500€</b>&nbsp; Collectés sur <span>50
                                                000€</span> Objectif</div>
                                        <div class="link"><a href="mission-burkina.html"
                                                class="thm-btn style-2">Contribuer</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="our-missions">
            <div class="container">
                <div class="section-title">
                    <h1>Nos <span>missions</span> paroissiales</h1>
                    <p>Engagez-vous dans les œuvres de charité et les activités pastorales de notre communauté
                        chrétienne.</p>
                </div>
                <div class="item-box">
                    <div class="row">
                        <!-- Première mission - Secours aux démunis -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/missions/1.png"
                                        alt="Bénévoles distribuant des colis alimentaires" />
                                </div>
                                <div class="content-box">
                                    <h2>Secours aux démunis</h2>
                                    <p class="text-justify">Participez à notre action "Pain Partagé" : distribution
                                        alimentaire hebdomadaire
                                        aux plus nécessiteux de notre paroisse.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn style-2">Je participe</a></div>
                            </div>
                        </div>

                        <!-- Deuxième mission - Catéchèse -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/missions/2.png" alt="Groupe de catéchèse avec des enfants" />
                                </div>
                                <div class="content-box">
                                    <h2>Catéchèse</h2>
                                    <p class="text-justify">Devenez catéchiste et accompagnez les enfants et adultes
                                        dans leur découverte de
                                        la foi chrétienne.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn style-2">M'engager</a></div>
                            </div>
                        </div>

                        <!-- Troisième mission - Chorale liturgique -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/missions/3.png" alt="Chorale paroissiale en prière" />
                                </div>
                                <div class="content-box">
                                    <h2>Chorale liturgique</h2>
                                    <p class="text-justify">Rejoignez notre chorale pour animer les célébrations
                                        eucharistiques et faire
                                        vivre la louange par le chant.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn style-2">Je chante</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="recent-causes">
            <div class="container">
                <div class="section-title">
                    <h5>Vivre la charité chrétienne</h5>
                    <h1>Nos <span>actions</span> récentes</h1>
                    <p>Découvrez nos initiatives caritatives et soutenez les œuvres de notre paroisse au service des
                        plus démunis.</p>
                </div>

                <div class="recent-causes-carousel">
                    <!-- Action 1 - Colis alimentaires -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/causes/1.jpg"
                                    alt="Distribution de colis alimentaires par la paroisse" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="action-solidarite.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <div class="progress-levels">
                                    <div class="progress-box">
                                        <div class="inner">
                                            <div class="bar">
                                                <div class="bar-innner">
                                                    <div class="bar-fill" data-percent="75">
                                                        <span class="percent">75%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="donate-price"><b>5 600€ </b>&nbsp; Collectés sur <span>7 500€</span></div>
                                <h4>Opération <span>Pain Partagé</span></h4>
                                <p>Distribution mensuelle de colis alimentaires aux familles précaires de notre
                                    communauté paroissiale.</p>
                                <div class="link"><a href="action-solidarite.html"
                                        class="thm-btn style-2">Contribuer</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action 2 - Soutien scolaire -->
                    <div class="item">
                        <div class="clearfix bg-area">
                            <div class="image-box">
                                <img src="images/causes/2.jpg" alt="Bénévoles accompagnant des enfants" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="action-soutien.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <div class="progress-levels">
                                    <div class="progress-box">
                                        <div class="inner">
                                            <div class="bar">
                                                <div class="bar-innner">
                                                    <div class="bar-fill" data-percent="60">
                                                        <span class="percent">60%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="donate-price"><b>3 000€ </b>&nbsp; Collectés sur <span>5 000€</span></div>
                                <h4>Soutien scolaire <span>paroissial</span></h4>
                                <p>Aide aux devoirs et accompagnement éducatif pour les enfants de familles en
                                    difficulté.</p>
                                <div class="link"><a href="action-soutien.html"
                                        class="thm-btn style-2">Soutenir</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action 3 - Aide aux sans-abri -->
                    <div class="item">
                        <div class="clearfix bg-area">
                            <div class="image-box">
                                <img src="images/causes/3.jpg" alt="Équipe de maraude hivernale" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="action-maraude.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <div class="progress-levels">
                                    <div class="progress-box">
                                        <div class="inner">
                                            <div class="bar">
                                                <div class="bar-innner">
                                                    <div class="bar-fill" data-percent="85">
                                                        <span class="percent">85%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="donate-price"><b>8 500€ </b>&nbsp; Collectés sur <span>10 000€</span></div>
                                <h4>Maraude <span>hivernale</span></h4>
                                <p>Distribution de repas chauds et kits d'hygiène aux sans-abri durant la période
                                    hivernale.</p>
                                <div class="link"><a href="action-maraude.html"
                                        class="thm-btn style-2">Participer</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action 4 - Aide aux personnes âgées -->
                    <div class="item">
                        <div class="clearfix bg-area">
                            <div class="image-box">
                                <img src="images/causes/4.jpg" alt="Visite à une personne âgée isolée" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="action-visites.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <div class="progress-levels">
                                    <div class="progress-box">
                                        <div class="inner">
                                            <div class="bar">
                                                <div class="bar-innner">
                                                    <div class="bar-fill" data-percent="40">
                                                        <span class="percent">40%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="donate-price"><b>2 000€ </b>&nbsp; Collectés sur <span>5 000€</span></div>
                                <h4>Visites aux <span>personnes isolées</span></h4>
                                <p>Programme de visites et d'accompagnement pour les personnes âgées seules de notre
                                    paroisse.</p>
                                <div class="link"><a href="action-visites.html"
                                        class="thm-btn style-2">Rejoindre</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action 5 - Aide aux réfugiés -->
                    <div class="item">
                        <div class="clearfix bg-area">
                            <div class="image-box">
                                <img src="images/causes/5.jpg" alt="Accueil de familles réfugiées" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="action-refugies.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <div class="progress-levels">
                                    <div class="progress-box">
                                        <div class="inner">
                                            <div class="bar">
                                                <div class="bar-innner">
                                                    <div class="bar-fill" data-percent="30">
                                                        <span class="percent">30%</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="donate-price"><b>6 000€ </b>&nbsp; Collectés sur <span>20 000€</span></div>
                                <h4>Accueil des <span>familles réfugiées</span></h4>
                                <p>Aide matérielle et accompagnement pour l'intégration des familles migrantes
                                    accueillies.</p>
                                <div class="link"><a href="action-refugies.html" class="thm-btn style-2">Aider</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <div class="item-list">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="item">
                                <div class="section-title">

                                    <h1>L'UTILISATION <span>DE VOS DONS</span></h1>
                                    <p>Votre générosité permet de financer les différentes actions caritatives et
                                        pastorales de notre communauté paroissiale.</p>
                                </div>
                                <div class="content-box">
                                    <ul class="default-list">
                                        <li><i class="flaticon-check-mark-square-button"></i><span>40% </span>des dons
                                            vont aux <span>actions sociales</span> (colis alimentaires, maraudes)</li>
                                        <li><i class="flaticon-check-mark-square-button"></i><span>25%</span> financent
                                            la <span>catéchèse</span> et l'<span>aumônerie</span></li>
                                        <li><i class="flaticon-check-mark-square-button"></i><span>20%</span>
                                            soutiennent l'<span>entretien de l'église</span></li>
                                        <li><i class="flaticon-check-mark-square-button"></i><span>15% </span>servent
                                            aux <span>missions humanitaires</span> internationales</li>
                                    </ul>
                                    <div class="link"><a href="#" class="thm-btn">NOUS REJOINDRE</a></div>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-6">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/feature/4.png" alt="">
                                </div>
                                <ul class="list">
                                    <li><i class="icon flaticon-stop" style="color:#e74c3c;"></i>Aide aux plus démunis
                                    </li>
                                    <li><i class="icon flaticon-stop" style="color:#3498db;"></i>Formation chrétienne
                                    </li>
                                    <li><i class="icon flaticon-stop" style="color:#2ecc71;"></i>Entretien du
                                        sanctuaire</li>
                                    <li><i class="icon flaticon-stop" style="color:#f39c12;"></i>Missions à l'étranger
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </section>



        <!--start parallax-sec-one-->
        <section class="parallax-sec-one">
            <div class="container">
                <div class="section-title">
                    <h1>Ensemble, servons notre communauté</h1>
                    <h4>Devenez <span>bénévole</span> de la paroisse !</h4>
                </div>
                <div class="content-box text-center">
                    <p>Votre temps et vos talents sont précieux pour accomplir les missions de notre Église.
                        Que ce soit pour l'accueil, la catéchèse, la solidarité ou la liturgie, chaque engagement
                        compte.</p>
                </div>
                <div class="link"><a href="devenir-benevole.html" class="thm-btn">Je m'engage</a></div>
            </div>
        </section>
        <!--end parallax-sec-one-->

        <!--start upcoming-event-->
        <section class="upcoming-event">
            <div class="container">
                <div class="section-title">
                    <h5>Vivre ensemble notre foi</h5>
                    <h1>Événements <span>à venir</span></h1>
                    <p>Découvrez les prochains rendez-vous de notre communauté paroissiale et participez à la vie de
                        l'Église.</p>
                </div>

                <div class="upcoming-event-carousel">

                    <!-- Événement 1 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/event/1.jpg" alt="Messe de Noël" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="evenement-messe-noel.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="content-box">
                                <div class="title-area">
                                    <div class="date">24<br><span>Déc</span></div>
                                    <h3><a href="evenement-messe-noel.html">Messe de <span>Noël</span></a></h3>
                                    <ul class="event-info">
                                        <li><span class="fa fa-calendar"></span>&ensp; 24 décembre 2023&ensp; - </li>
                                        <li><span class="fa fa-clock-o"></span>&ensp; 23h00&ensp; -</li>
                                        <li><span class="fa fa-map-marker"></span>&ensp; Église Saint-Pierre</li>
                                    </ul>
                                </div>

                                <div class="text">
                                    <p>Célébration eucharistique de la Nativité avec chants traditionnels et crèche
                                        vivante.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn">S'inscrire</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Événement 2 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/event/3.jpg" alt="Retraite spirituelle" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="evenement-retraite.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="content-box">
                                <div class="title-area">
                                    <div class="date">13<br><span>Jan</span></div>
                                    <h3><a href="evenement-retraite.html">Retraite <span>spirituelle</span></a></h3>
                                    <ul class="event-info">
                                        <li><span class="fa fa-calendar"></span>&ensp; 13-15 janvier 2024&ensp; - </li>
                                        <li><span class="fa fa-clock-o"></span>&ensp; 9h00&ensp; -</li>
                                        <li><span class="fa fa-map-marker"></span>&ensp; Abbaye de Clairvaux</li>
                                    </ul>
                                </div>

                                <div class="text">
                                    <p>Week-end de ressourcement spirituel animé par le Père Martin sur le thème
                                        "Marcher avec le Christ".</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn">Réserver</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Événement 3 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/event/2.jpg" alt="Rencontre de catéchisme" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="evenement-catechisme.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="content-box">
                                <div class="title-area">
                                    <div class="date">20<br><span>Jan</span></div>
                                    <h3><a href="evenement-catechisme.html">Préparation à la <span>Première
                                                Communion</span></a></h3>
                                    <ul class="event-info">
                                        <li><span class="fa fa-calendar"></span>&ensp; 20 janvier 2024&ensp; - </li>
                                        <li><span class="fa fa-clock-o"></span>&ensp; 10h00&ensp; -</li>
                                        <li><span class="fa fa-map-marker"></span>&ensp; Salle paroissiale</li>
                                    </ul>
                                </div>

                                <div class="text">
                                    <p>Rencontre d'information pour les parents dont les enfants se préparent à la
                                        Première Communion.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn">Participer</a></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!--end upcoming-event-->

        <!--start our-team-->
        <section class="our-team">
            <div class="container">
                <div class="section-title">
                    <h5>Découvrez ceux qui s'engagent</h5>
                    <h1>Nos <span>bénévoles</span></h1>
                    <p>Rencontrez les membres dévoués qui donnent de leur temps pour faire vivre notre communauté
                        paroissiale.</p>
                </div>

                <div class="item-box">
                    <div class="row">
                        <!-- Bénévole 1 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="images/team/4.jpg" alt="Marie, catéchiste" />
                                    </div>
                                    <div class="content-box">
                                        <h4>Marie Dubois</h4>
                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="85">
                                                                <span class="percent">85%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <p>Catéchiste depuis 10 ans, elle accompagne les enfants vers leur première
                                                communion.</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bénévole 2 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="images/team/4.jpg" alt="Jean, responsable maraude" />
                                    </div>
                                    <div class="content-box">
                                        <h4>Jean Martin</h4>
                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="90">
                                                                <span class="percent">90%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <p>Coordinateur de la maraude paroissiale qui aide les sans-abri chaque
                                                semaine.</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bénévole 3 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="images/team/4.jpg" alt="Anne, chef de chœur" />
                                    </div>
                                    <div class="content-box">
                                        <h4>Anne Petit</h4>
                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="75">
                                                                <span class="percent">75%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <p>Chef de chœur bénévole, elle anime les célébrations depuis 8 ans.</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bénévole 4 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="images/team/4.jpg" alt="Pierre, fleuriste bénévole" />
                                    </div>
                                    <div class="content-box">
                                        <h4>Pierre Lambert</h4>
                                        <div class="progress-levels">
                                            <div class="progress-box">
                                                <div class="inner">
                                                    <div class="bar">
                                                        <div class="bar-innner">
                                                            <div class="bar-fill" data-percent="60">
                                                                <span class="percent">60%</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text">
                                            <p>Fleuriste bénévole, il embellit notre église pour les célébrations.</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--end our-team-->

        <!--start our features-->
        <section class="our-features">
            <div class="container">
                <div class="section-title">
                    <h5>Vivre la charité chrétienne</h5>
                    <h1>Nos <span>actions</span></h1>
                    <p>Découvrez les différentes initiatives de notre paroisse pour venir en aide aux plus démunis et
                        renforcer notre communauté.</p>
                </div>

                <div class="item-list">
                    <div class="row">
                        <!-- Action 1 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-heart-2"></span>
                                </div>
                                <h3>Colis alimentaires</h3>
                                <p>Distribution mensuelle de nourriture aux familles dans le besoin</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>

                        <!-- Action 2 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-house"></span>
                                </div>
                                <h3>Accueil d'urgence</h3>
                                <p>Hébergement temporaire pour les personnes sans abri</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>

                        <!-- Action 3 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-ecology"></span>
                                </div>
                                <h3>Visites aux malades</h3>
                                <p>Accompagnement spirituel et réconfort des personnes hospitalisées</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>

                        <!-- Action 4 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-world-1"></span>
                                </div>
                                <h3>Missions à l'étranger</h3>
                                <p>Soutien à nos partenaires missionnaires en Afrique</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>

                        <!-- Action 5 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-heart-1"></span>
                                </div>
                                <h3>Épicerie solidaire</h3>
                                <p>Magasin participatif à prix réduits pour les plus précaires</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>

                        <!-- Action 6 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-sprout"></span>
                                </div>
                                <h3>Ateliers partage</h3>
                                <p>Rencontres intergénérationnelles et activités communes</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--end our features-->

        <section class="news-update">
            <div class="container">
                <div class="section-title">
                    <h1>Actualités <span>paroissiales</span></h1>
                    <p>Découvrez les dernières nouvelles et événements de notre communauté chrétienne.</p>
                </div>

                <div class="news-carousel">

                    <!-- Actualité 1 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/news/1.jpg" alt="Groupe d'enfants en catéchèse" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="blog-details.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <ul class="news-info">
                                    <li><i class="fa fa-user"></i>Par <span>Père Martin </span> </li>
                                    <li><i class="fa fa-calendar"></i> 18 janvier 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">Préparation à la première communion</a></h4>
                                <div class="link"><a href="single-cause.html" class="thm-btn">En savoir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actualité 2 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/news/2.jpg" alt="Bénévoles lors d'une distribution alimentaire" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="blog-details.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <ul class="news-info">
                                    <li><i class="fa fa-user"></i>Par <span>Marie Dubois </span> </li>
                                    <li><i class="fa fa-calendar"></i> 15 janvier 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">Collecte alimentaire hivernale</a></h4>
                                <div class="link"><a href="single-cause.html" class="thm-btn">En savoir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actualité 3 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/news/3.jpg" alt="Chorale paroissiale en répétition" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="blog-details.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <ul class="news-info">
                                    <li><i class="fa fa-user"></i>Par <span>Anne Petit </span> </li>
                                    <li><i class="fa fa-calendar"></i> 10 janvier 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">Concert de la chorale paroissiale</a></h4>
                                <div class="link"><a href="single-cause.html" class="thm-btn">En savoir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actualité 4 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/news/4.jpg" alt="Groupe de jeunes en activité" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="blog-details.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <ul class="news-info">
                                    <li><i class="fa fa-user"></i>Par <span>Jean Lambert </span> </li>
                                    <li><i class="fa fa-calendar"></i> 5 janvier 2023</li>
                                </ul>
                                <h4><a href="blog-details.html">Week-end jeunes à Lourdes</a></h4>
                                <div class="link"><a href="single-cause.html" class="thm-btn">En savoir plus</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Les autres items conservent la même structure avec seulement 4 exemples affichés -->
                    <!-- Vous pouvez garder les autres items si nécessaire mais avec le même format -->

                </div>
            </div>
        </section>


        <section class="clients-section">
            <div class="container">
                <div class="section-title">
                    <h1>Nos <span>partenaires</span></h1>
                    <p>Découvrez les organisations qui collaborent avec notre paroisse</p>
                </div>

                <div class="clients-carousel">
                    <!-- Partenaire 1 -->
                    <div class="item">
                        <div class="image-box">
                            <img src="images/clients/1.png" alt="Logo du Secours Catholique">
                        </div>
                    </div>

                    <!-- Partenaire 2 -->
                    <div class="item">
                        <div class="image-box">
                            <img src="images/clients/2.png" alt="Logo de la Banque Alimentaire">
                        </div>
                    </div>

                    <!-- Partenaire 3 -->
                    <div class="item">
                        <div class="image-box">
                            <img src="images/clients/3.png" alt="Logo des Apprentis d'Auteuil">
                        </div>
                    </div>

                    <!-- Partenaire 4 -->
                    <div class="item">
                        <div class="image-box">
                            <img src="images/clients/2.png" alt="Logo du CCFD-Terre Solidaire">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="main-footer">
            <!--Widgets Section-->
            <div class="widgets-section">
                <div class="container">
                    <div class="section-title">
                        <div class="image-box">
                            <img src="images/footer/fl.png" alt="Logo de la paroisse">
                        </div>
                        <p>Vivre et partager notre foi en communauté</p>
                    </div>
                    <div class="row">
                        <!--Big Column-->
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="row clearfix">
                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget information-widget">
                                        <h3 class="footer-title">Informations</h3>
                                        <div class="widget-content">
                                            <div class="text">
                                                <p>Notre paroisse vous accueille pour partager la foi et servir les plus
                                                    démunis.</p>
                                            </div>
                                            <ul class="contact-info">
                                                <li><span class="fa fa-map-marker"></span>Place de l'Église, 75000
                                                    Paris</li>
                                                <li><span class="fa fa-envelope-o"></span> contact@notreparoisse.fr
                                                </li>
                                                <li><span class="fa fa-phone"></span>01 23 45 67 89</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget works-widget">
                                        <h3 class="footer-title">Dernières activités</h3>
                                        <div class="widget-content">
                                            <ul class="list">
                                                <li>
                                                    <h5>Collecte alimentaire de Noël</h5>
                                                    <p><span>15 décembre 2023</span></p>
                                                </li>
                                                <li>
                                                    <h5>Pèlerinage à Lourdes</h5>
                                                    <p><span>5 novembre 2023</span></p>
                                                </li>
                                                <li>
                                                    <h5>Fête de la paroisse</h5>
                                                    <p><span>24 septembre 2023</span></p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!--Big Column-->
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="row clearfix">
                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget contact-widget">
                                        <h3 class="footer-title">Nous contacter</h3>
                                        <div class="widget-content">
                                            <div class="default-form-area">
                                                <form id="contact-form2" name="contact_form"
                                                    class="default-form style-two" action="sendmail.php"
                                                    method="post">
                                                    <div class="row clearfix">
                                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <div class="form-group style-two">
                                                                <input type="text" name="form_name"
                                                                    class="form-control" value=""
                                                                    placeholder="Votre nom" required="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <div class="form-group style-two">
                                                                <input type="email" name="form_email"
                                                                    class="form-control required email" value=""
                                                                    placeholder="Votre email" required="">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <div class="form-group style-two">
                                                                <textarea name="form_message" class="form-control textarea required" placeholder="Votre message..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-12 col-sm-12 col-xs-12">
                                                            <div class="form-group style-two">
                                                                <input id="form_botcheck" name="form_botcheck"
                                                                    class="form-control" type="hidden"
                                                                    value="">
                                                                <button class="thm-btn2" type="submit"
                                                                    data-loading-text="Envoi en cours...">Envoyer<i
                                                                        class="fa fa-angle-right"></i></button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget Instagram-widget">
                                        <h3 class="footer-title">Galerie</h3>
                                        <div class="widget-content">
                                            <ul class="instagram">
                                                <li>
                                                    <div class="img-holder">
                                                        <img src="images/footer/1.jpg" alt="Messe dominicale">
                                                        <div class="overlay">
                                                            <div class="box">
                                                                <div class="content">
                                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="img-holder">
                                                        <img src="images/footer/2.jpg" alt="Catéchisme enfants">
                                                        <div class="overlay">
                                                            <div class="box">
                                                                <div class="content">
                                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="img-holder">
                                                        <img src="images/footer/3.jpg" alt="Concert de chorale">
                                                        <div class="overlay">
                                                            <div class="box">
                                                                <div class="content">
                                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="img-holder">
                                                        <img src="images/footer/4.jpg" alt="Maraude hivernale">
                                                        <div class="overlay">
                                                            <div class="box">
                                                                <div class="content">
                                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="img-holder">
                                                        <img src="images/footer/5.jpg" alt="Baptême">
                                                        <div class="overlay">
                                                            <div class="box">
                                                                <div class="content">
                                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li>
                                                    <div class="img-holder">
                                                        <img src="images/footer/6.jpg" alt="Fête paroissiale">
                                                        <div class="overlay">
                                                            <div class="box">
                                                                <div class="content">
                                                                    <a href="#"><i class="fa fa-link"></i></a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--Footer Bottom-->
            <div class="footer-bottom">
                <div class="container">
                    <div class="text">
                        <p><span>Paroisse Saint-Pierre</span> @2023. Tous droits réservés</p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- Scroll Top Button -->
        <button class="scroll-top tran3s color2_bg">
            <span class="fa fa-angle-up"></span>
        </button>
        <!-- pre loader  -->
        <div class="preloader"></div>


        <!-- jQuery js -->
        <script src="js/jquery.js"></script>
        <!-- bootstrap js -->
        <script src="js/bootstrap.min.js"></script>
        <!-- jQuery ui js -->
        <script src="js/jquery-ui.js"></script>
        <!-- owl carousel js -->
        <script src="js/owl.carousel.min.js"></script>
        <!-- jQuery validation -->
        <script src="js/jquery.validate.min.js"></script>

        <!-- mixit up -->
        <script src="js/wow.js"></script>
        <script src="js/jquery.mixitup.min.js"></script>
        <script src="js/jquery.fitvids.js"></script>
        <script src="js/bootstrap-select.min.js"></script>

        <!-- revolution slider js -->
        <script src="js/jquery.themepunch.tools.min.js"></script>
        <script src="js/jquery.themepunch.revolution.min.js"></script>
        <script src="js/revolution.extension.actions.min.js"></script>
        <script src="js/revolution.extension.carousel.min.js"></script>
        <script src="js/revolution.extension.kenburn.min.js"></script>
        <script src="js/revolution.extension.layeranimation.min.js"></script>
        <script src="js/revolution.extension.migration.min.js"></script>
        <script src="js/revolution.extension.navigation.min.js"></script>
        <script src="js/revolution.extension.parallax.min.js"></script>
        <script src="js/revolution.extension.slideanims.min.js"></script>
        <script src="js/revolution.extension.video.min.js"></script>

        <!-- fancy box -->
        <script src="js/jquery.fancybox.pack.js"></script>
        <script src="js/jquery.polyglot.language.switcher.js"></script>
        <script src="js/nouislider.js"></script>
        <script src="js/jquery.bootstrap-touchspin.js"></script>
        <script src="js/SmoothScroll.js"></script>
        <script src="js/validation.js"></script>
        <script src="js/jquery.appear.js"></script>
        <script src="js/jquery.countTo.js"></script>
        <script src="js/jquery.flexslider.js"></script>
        <script src="js/imagezoom.js"></script>
        <script src="js/jquery.magnific-popup.min.js"></script>
        <script src="js/isotope.js"></script>
        <script src="js/simplyCountdown.min.js"></script>
        <script id="map-script" src="js/default-map.js"></script>
        <script src="js/custom.js"></script>

    </div>

</body>

</html>
