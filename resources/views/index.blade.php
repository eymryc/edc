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
                            <a href="index.html"><img src="images/logo/edc_logo_sans_fond.png" width="60px"
                                    alt=""></a>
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
                        <img src="{{ asset('media/slide/slide_1.jpg') }}" alt="Enfant souriant dans un centre d'accueil"
                            width="1920" height="882" data-bgposition="top center" data-bgfit="cover"
                            data-bgrepeat="no-repeat" data-bgparallax="1">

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
                        <img src="{{ asset('media/slide/slide_2.jpg') }}" alt="Bénévoles distribuant des repas chauds"
                            width="1920" height="882" data-bgposition="top center" data-bgfit="cover"
                            data-bgrepeat="no-repeat" data-bgparallax="1">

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
                        <img src="{{ asset('media/slide/slide_3.jpg') }}"
                            alt="Personnes âgées recevant une aide alimentaire" width="1920" height="882"
                            data-bgposition="top center" data-bgfit="cover" data-bgrepeat="no-repeat"
                            data-bgparallax="1">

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

        <section class="our-missions">
            <div class="container">
                <div class="section-title">
                    <h1>Nos <span>missions</span> à l’Église Édifice de Christ</h1>
                    <p>Nous voulons être une communauté vivante qui bâtit pour le Christ : aimer, partager et annoncer
                        l’Évangile avec foi et joie.</p>
                </div>
                <div class="item-box">
                    <div class="row">
                        <!-- Mission 1 -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/missions/1.png" alt="Aide fraternelle" />
                                </div>
                                <div class="content-box">
                                    <h2>Solidarité & entraide</h2>
                                    <p class="text-justify">Nous voulons manifester l’amour du Christ par des actions
                                        concrètes : aide alimentaire, accompagnement et soutien aux familles dans le
                                        besoin.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn style-2">Je m’implique</a></div>
                            </div>
                        </div>

                        <!-- Mission 2 -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/missions/2.png" alt="Étude biblique" />
                                </div>
                                <div class="content-box">
                                    <h2>Formation biblique</h2>
                                    <p class="text-justify">Grandir dans la foi en découvrant et en approfondissant la
                                        Parole de Dieu à travers des cours, des études et des temps de partage.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn style-2">Je m’inscris</a></div>
                            </div>
                        </div>

                        <!-- Mission 3 -->
                        <div class="col-md-4 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="image-box">
                                    <img src="images/missions/3.png" alt="Louange et adoration" />
                                </div>
                                <div class="content-box">
                                    <h2>Louange & adoration</h2>
                                    <p class="text-justify">Par le chant et la musique, nous célébrons le Seigneur et
                                        faisons de chaque culte un moment de joie et de présence divine.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn style-2">Je rejoins</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="recent-causes">
            <div class="container">
                <div class="section-title">
                    <h5>Servir avec amour</h5>
                    <h1>Nos <span>actions</span> récentes</h1>
                    <p>À l’Église Édifice de Christ, nous croyons qu’aimer Dieu, c’est aussi aimer notre prochain.
                        Découvrez comment notre communauté agit concrètement pour répandre la lumière de l’Évangile.</p>
                </div>

                <div class="recent-causes-carousel">
                    <!-- Action 1 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="{{ asset('media/images/solidarite_alimentaire.webp') }}"
                                    alt="Volontaires de la communauté noire distribuent des colis alimentaires" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content"><a href="action-solidarite.html"><i
                                                    class="fa fa-link"></i></a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <h4>Nourrir <span>les cœurs et les corps</span></h4>
                                <p class="text-justify">Chaque semaine, nous apportons des repas et colis alimentaires aux familles en
                                    difficulté.
                                    <em>« J’ai eu faim, et vous m’avez donné à manger » (Matthieu 25:35)</em>
                                </p>
                                <div class="link"><a href="action-solidarite.html"
                                        class="thm-btn style-2">J’apporte ma part</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action 2 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="{{ asset('media/images/aide_scolaire.jpg') }}"
                                    alt="Volontaires concentrés accompagnent des enfants dans un moment d'étude communautaire" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content"><a href="action-soutien.html"><i
                                                    class="fa fa-link"></i></a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <h4>Un avenir <span>pour nos enfants</span></h4>
                                <p class="text-justify">Par l’aide aux devoirs et l’accompagnement éducatif, nous semons des graines
                                    d’espérance dans la vie des plus jeunes.
                                    <em>« Instruis l’enfant selon la voie qu’il doit suivre » (Proverbes 22:6)</em>
                                </p>
                                <div class="link"><a href="action-soutien.html" class="thm-btn style-2">J’encourage
                                        un enfant</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action 3 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="{{ asset('media/images/lumiere_rue.jpg') }}"
                                    alt="Volontaires apportant réconfort aux personnes sans-abri en pleine rue" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content"><a href="action-maraude.html"><i
                                                    class="fa fa-link"></i></a></div>
                                    </div>
                                </div>
                            </div>
                            <div class="content-box">
                                <h4>Lumière <span>dans la rue</span></h4>
                                <p class="text-justify">Nous apportons des repas chauds, des kits d’hygiène et surtout un message d’espérance
                                    aux personnes vivant dans la rue.
                                    <em>« La lumière brille dans les ténèbres » (Jean 1:5)</em>
                                </p>
                                <div class="link"><a href="action-maraude.html" class="thm-btn style-2">J’apporte
                                        la lumière</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!--start parallax-sec-one-->
        <section class="parallax-sec-one">
            <div class="container">
                <div class="section-title text-center">
                    <h1>Ensemble, servons notre communauté</h1>
                    <h4>Devenez <span>bénévole</span> de notre église !</h4>
                </div>
                <div class="content-box text-center">
                    <p>Votre temps et vos talents sont précieux pour faire rayonner l’amour de Dieu.
                        Chaque geste de service, chaque moment partagé contribue à bâtir une communauté vivante et
                        fraternelle.</p>
                </div>
                <div class="link text-center" style="margin-top: 20px;">
                    <a href="devenir-benevole.html" class="thm-btn">Servir avec nous</a>
                </div>
            </div>
        </section>


        <!--end parallax-sec-one-->

        <!--start upcoming-event-->
        <section class="upcoming-event">
            <div class="container">
                <div class="section-title">
                    <h5>Vivre ensemble notre foi</h5>
                    <h1>Événements <span>à venir</span></h1>
                    <p>Découvrez les prochains rendez-vous de notre communauté chrétienne et participez à la vie de
                        notre église.</p>
                </div>

                <div class="upcoming-event-carousel">

                    <!-- Événement 1 -->
                    {{-- <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="images/event/1.jpg" alt="Culte de Noël" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="evenement-culte-noel.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="content-box">
                                <div class="title-area">
                                    <div class="date">24<br><span>Déc</span></div>
                                    <h3><a href="evenement-culte-noel.html">Culte de <span>Noël</span></a></h3>
                                    <ul class="event-info">
                                        <li><span class="fa fa-calendar"></span>&ensp; 24 décembre 2025&ensp; - </li>
                                        <li><span class="fa fa-clock-o"></span>&ensp; 19h00&ensp; -</li>
                                        <li><span class="fa fa-map-marker"></span>&ensp; Salle de culte</li>
                                    </ul>
                                </div>
                                <div class="text">
                                    <p>Célébration de Noël avec chants, méditation et temps en famille pour vivre la
                                        joie de Christ.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn">S'inscrire</a></div>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Événement 2 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="{{ asset('media/images/event_1.jpg') }}" alt="Retraite spirituelle" />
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
                                    <h3><a href="evenement-retreat.html">Retraite <span>spirituelle</span></a></h3>
                                    <ul class="event-info">
                                        <li><span class="fa fa-calendar"></span>&ensp; 13-15 janvier 2026&ensp; - </li>
                                        <li><span class="fa fa-clock-o"></span>&ensp; 9h00&ensp; -</li>
                                        <li><span class="fa fa-map-marker"></span>&ensp; Centre de retraite</li>
                                    </ul>
                                </div>
                                <div class="text">
                                    <p class="text-justify">Week-end de ressourcement spirituel pour approfondir sa foi et marcher dans la
                                        vie chrétienne.</p>
                                </div>
                                <div class="link"><a href="#" class="thm-btn">Réserver</a></div>
                            </div>
                        </div>
                    </div>

                    <!-- Événement 3 -->
                    <div class="item">
                        <div class="bg-area">
                            <div class="image-box">
                                <img src="{{ asset('media/images/event_2.jpg') }}" alt="Atelier jeunesse" />
                                <div class="overlay">
                                    <div class="box">
                                        <div class="content">
                                            <a href="evenement-atelier-jeunesse.html"><i class="fa fa-link"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="content-box">
                                <div class="title-area">
                                    <div class="date">20<br><span>Jan</span></div>
                                    <h3><a href="evenement-atelier-jeunesse.html">Atelier <span>jeunesse</span></a>
                                    </h3>
                                    <ul class="event-info">
                                        <li><span class="fa fa-calendar"></span>&ensp; 20 janvier 2026&ensp; - </li>
                                        <li><span class="fa fa-clock-o"></span>&ensp; 10h00&ensp; -</li>
                                        <li><span class="fa fa-map-marker"></span>&ensp; Salle communautaire</li>
                                    </ul>
                                </div>
                                <div class="text">
                                    <p class="text-justify">Rencontre et activités pour les jeunes pour renforcer la foi, l’amitié et la
                                        participation à la vie de l’église.</p>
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
                <div class="section-title text-center">
                    <h5>Au service de la foi</h5>
                    <h1>Nos <span>enseignants spirituels</span></h1>
                    <p>Rencontrez ceux qui transmettent la parole de Dieu et guident la communauté dans sa croissance
                        spirituelle.</p>
                </div>

                <div class="item-box">
                    <div class="row">
                        <!-- Enseignant 1 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="{{ asset('media/images/culte.jpg') }}" alt="Marie, enseignante spirituelle" />
                                    </div>
                                    <div class="content-box text-center">
                                        <h4> 𝗟𝘂𝗱𝗼𝘃𝗶𝗰 𝗘𝗞𝗢𝗨𝗡</h4>
                                        <div class="text">
                                            <p class="text-justify">Après avoir été enseignés sur les rudiments de la crainte de Dieu, aujourd'hui, nous abordons les avantages qui y sont rattachés...</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Enseignant 2 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="{{ asset('media/images/culte.jpg') }}" alt="Jean, catéchiste" />
                                    </div>
                                    <div class="content-box text-center">
                                        <h4> 𝗟𝘂𝗱𝗼𝘃𝗶𝗰 𝗘𝗞𝗢𝗨𝗡</h4>
                                        <div class="text">
                                            <p class="text-justify">Après avoir été enseignés sur les rudiments de la crainte de Dieu, aujourd'hui, nous abordons les avantages qui y sont rattachés...</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Enseignant 3 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="{{ asset('media/images/culte.jpg') }}" alt="Anne, animatrice de louange" />
                                    </div>
                                    <div class="content-box text-center">
                                        <h4> 𝗟𝘂𝗱𝗼𝘃𝗶𝗰 𝗘𝗞𝗢𝗨𝗡</h4>
                                        <div class="text">
                                            <p class="text-justify">Après avoir été enseignés sur les rudiments de la crainte de Dieu, aujourd'hui, nous abordons les avantages qui y sont rattachés...</p>
                                        </div>
                                        <ul class="social">
                                            <li><a href="#"><span class="fa fa-facebook"></span></a></li>
                                            <li><a href="#"><span class="fa fa-envelope"></span></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Enseignant 4 -->
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="item">
                                <div class="bg-area">
                                    <div class="image-box">
                                        <img src="{{ asset('media/images/culte.jpg') }}" alt="Pierre, responsable de l'enseignement" />
                                    </div>
                                    <div class="content-box text-center">
                                        <h4> 𝗟𝘂𝗱𝗼𝘃𝗶𝗰 𝗘𝗞𝗢𝗨𝗡</h4>
                                        <div class="text">
                                            <p class="text-justify">Après avoir été enseignés sur les rudiments de la crainte de Dieu, aujourd'hui, nous abordons les avantages qui y sont rattachés...</p>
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
                    <h5>Vivre la foi en action</h5>
                    <h1>Nos <span>initiatives</span></h1>
                    <p>Découvrez les différentes actions de notre communauté chrétienne pour soutenir les plus démunis
                        et renforcer les liens entre tous.</p>
                </div>

                <div class="item-list">
                    <div class="row">
                        <!-- Action 1 -->
                        <div class="col-md-4 col-sm-6">
                            <div class="item">
                                <div class="icon">
                                    <span class="flaticon-heart-2"></span>
                                </div>
                                <h3>Distribution alimentaire</h3>
                                <p>Partage de nourriture aux familles et personnes dans le besoin.</p>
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
                                <h3>Accueil d’urgence</h3>
                                <p>Hébergement temporaire et soutien aux personnes en situation de précarité.</p>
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
                                <h3>Accompagnement spirituel</h3>
                                <p>Visites et encouragements pour ceux qui traversent des moments difficiles.</p>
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
                                <h3>Projets solidaires internationaux</h3>
                                <p>Soutien à des initiatives chrétiennes et humanitaires à travers le monde.</p>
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
                                <p>Magasin participatif offrant des produits essentiels à prix réduits pour tous.</p>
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
                                <h3>Ateliers et partages</h3>
                                <p>Rencontres intergénérationnelles, activités créatives et moments de fraternité.</p>
                                <div class="link"><a href="#" class="thm-btn style-3">En savoir plus<i
                                            class="fa fa-angle-right"></i></a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--end our features-->

        <section class="verses-to-meditate">
            <div class="container">
                <div class="section-title text-center">
                    <h5>Méditer la Parole</h5>
                    <h1>Versets <span>inspirants</span></h1>
                    <p>Chaque jour, laissez la Parole de Dieu éclairer votre chemin et nourrir votre foi.</p>
                </div>

                <div class="row">
                    <!-- Verset 1 -->
                    <div class="col-md-3 col-sm-6">
                        <div class="verse-card text-center"
                            style="height: 320px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                            <div class="image-box" style="height: 100px; margin-bottom: 10px;">
                                <img src="images/verses/1.jpg" alt="Jean 3:16"
                                    style="max-height: 100%; width: auto; object-fit: contain;">
                            </div>
                            <h4>Jean 3:16</h4>
                            <p class="text-justify" style="flex-grow: 1;">« Car Dieu a tant aimé le monde qu’il a donné son Fils unique,
                                afin que quiconque croit en lui ne périsse point, mais ait la vie éternelle. »</p>
                        </div>
                    </div>

                    <!-- Verset 2 -->
                    <div class="col-md-3 col-sm-6">
                        <div class="verse-card text-center"
                            style="height: 320px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                            <div class="image-box" style="height: 100px; margin-bottom: 10px;">
                                <img src="images/verses/2.jpg" alt="Psaume 23:1"
                                    style="max-height: 100%; width: auto; object-fit: contain;">
                            </div>
                            <h4>Psaume 23:1</h4>
                            <p class="text-justify" style="flex-grow: 1;">« L’Éternel est mon berger : je ne manquerai de rien. »</p>
                        </div>
                    </div>

                    <!-- Verset 3 -->
                    <div class="col-md-3 col-sm-6">
                        <div class="verse-card text-center"
                            style="height: 320px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                            <div class="image-box" style="height: 100px; margin-bottom: 10px;">
                                <img src="images/verses/3.jpg" alt="Philippiens 4:13"
                                    style="max-height: 100%; width: auto; object-fit: contain;">
                            </div>
                            <h4>Philippiens 4:13</h4>
                            <p class="text-justify" style="flex-grow: 1;">« Je puis tout par celui qui me fortifie. »</p>
                        </div>
                    </div>

                    <!-- Verset 4 -->
                    <div class="col-md-3 col-sm-6">
                        <div class="verse-card text-center"
                            style="height: 320px; display: flex; flex-direction: column; justify-content: space-between; border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                            <div class="image-box" style="height: 100px; margin-bottom: 10px;">
                                <img src="images/verses/4.jpg" alt="Proverbes 3:5-6"
                                    style="max-height: 100%; width: auto; object-fit: contain;">
                            </div>
                            <h4>Proverbes 3:5-6</h4>
                            <p class="text-justify" style="flex-grow: 1;">« Confie-toi en l’Éternel de tout ton cœur, et ne t’appuie pas sur
                                ton intelligence ; reconnais-le dans toutes tes voies, et il dirigera tes sentiers. »
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 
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
        </section> --}}

        <footer class="main-footer">
            <!--Widgets Section-->
            <div class="widgets-section">
                <div class="container">
                    <div class="section-title text-center">
                        <div class="image-box">
                            <img src="images/footer/fl.png" alt="Logo de la communauté">
                        </div>
                        <p>Vivre et partager notre foi ensemble</p>
                    </div>
                    <div class="row">
                        <!--Big Column-->
                        <div class="col-md-6 col-sm-12 col-xs-12">
                            <div class="row clearfix">
                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget information-widget">
                                        <h3 class="footer-title">À propos</h3>
                                        <div class="widget-content">
                                            <div class="text">
                                                <p>Nous accueillons chacun pour vivre la foi, créer du lien et soutenir
                                                    ceux qui en ont besoin.</p>
                                            </div>
                                            <ul class="contact-info">
                                                <li><span class="fa fa-map-marker"></span>Place de l'Église, 75000
                                                    Paris</li>
                                                <li><span
                                                        class="fa fa-envelope-o"></span>egliseedificedechrist@gmail.com
                                                </li>
                                                <li><span class="fa fa-phone"></span>0778139539</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget activities-widget">
                                        <h3 class="footer-title">Nos dernières activités</h3>
                                        <div class="widget-content">
                                            <ul class="list">
                                                <li>
                                                    <h5>Collecte alimentaire hivernale</h5>
                                                    <p><span>15 décembre 2023</span></p>
                                                </li>
                                                <li>
                                                    <h5>Sortie communautaire à Lourdes</h5>
                                                    <p><span>5 novembre 2023</span></p>
                                                </li>
                                                <li>
                                                    <h5>Fête de la communauté</h5>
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
                                        <h3 class="footer-title">Nous écrire</h3>
                                        <div class="widget-content">
                                            <form id="contact-form2" name="contact_form"
                                                class="default-form style-two" action="sendmail.php" method="post">
                                                <div class="form-group">
                                                    <input type="text" name="form_name" class="form-control"
                                                        placeholder="Votre nom" required>
                                                </div>
                                                <div class="form-group">
                                                    <input type="email" name="form_email" class="form-control"
                                                        placeholder="Votre email" required>
                                                </div>
                                                <div class="form-group">
                                                    <textarea name="form_message" class="form-control" placeholder="Votre message..." required></textarea>
                                                </div>
                                                <div class="form-group">
                                                    <button class="thm-btn2" type="submit">Envoyer <i
                                                            class="fa fa-angle-right"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!--Footer Column-->
                                <div class="footer-column col-md-6 col-sm-6 col-xs-12">
                                    <div class="footer-widget gallery-widget">
                                        <h3 class="footer-title">Galerie</h3>
                                        <div class="widget-content">
                                            <ul class="instagram"
                                                style="display:flex; flex-wrap:wrap; gap:5px; padding:0; list-style:none;">
                                                <li style="flex:1 0 30%; max-width:30%;">
                                                    <img src="images/footer/1.jpg" alt="Événement 1"
                                                        style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
                                                </li>
                                                <li style="flex:1 0 30%; max-width:30%;">
                                                    <img src="images/footer/2.jpg" alt="Événement 2"
                                                        style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
                                                </li>
                                                <li style="flex:1 0 30%; max-width:30%;">
                                                    <img src="images/footer/3.jpg" alt="Événement 3"
                                                        style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
                                                </li>
                                                <li style="flex:1 0 30%; max-width:30%;">
                                                    <img src="images/footer/4.jpg" alt="Événement 4"
                                                        style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
                                                </li>
                                                <li style="flex:1 0 30%; max-width:30%;">
                                                    <img src="images/footer/5.jpg" alt="Événement 5"
                                                        style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
                                                </li>
                                                <li style="flex:1 0 30%; max-width:30%;">
                                                    <img src="images/footer/6.jpg" alt="Événement 6"
                                                        style="width:100%; height:100px; object-fit:cover; border-radius:4px;">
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
            <div class="footer-bottom text-center" style="padding:15px 0; background:#222; color:#fff;">
                <div class="container">
                    <p>&copy; 2023 Édifice de Christ. Tous droits réservés</p>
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
