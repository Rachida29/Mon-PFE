<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

    <title>Dakhla Training  </title>
<!--

TemplateMo 548 Training Studio

https://templatemo.com/tm-548-training-studio

-->
    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/templatemo-training-studio.css">


</head>
<body>
        
    <!-- ***** Preloader Start ***** -->
    <div id="js-preloader" class="js-preloader">
      <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div>
    <!-- ***** Preloader End ***** -->

        <!-- ***** Header Area Start ***** -->
        <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.html" class="logo">Dakhla<em> Training</em></a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="#features">About</a></li>
                            <li class="scroll-to-section"><a href="#schedule">Horaires</a></li>
                            <li class="scroll-to-section"><a href="#contact-us">Contact</a></li> 
                            <li class="scroll-to-section"><a href="{{route('logout')}}" onclick="event.preventDefault();document.getElementById('frmlogout').submit();" class="d-block">Logout</a>
                        <form id="frmlogout" action="{{route('logout')}}" method="POST">
                            @csrf
                        </form>
                        </li>
                        </ul>        
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->
        <!-- ***** Call to Action Start ***** -->
        <section class="section" id="call-to-action">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <h2>Ne <em>pensez</em> pas, commencez <em>aujourd'hui</em>!</h2>
                        <p>A suivre, que la peur soit la chose la plus importante au monde, car c'est la loi du mal ; Le temps morbide ne se passe pas sans deuil.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action End ***** -->

    <!-- ***** Features Item Start ***** -->
<section class="section" id="features">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Choisir un <em>Program</em></h2>
                        <img src="assets/images/line-dec.png" alt="waves">
                        <p>En fonction de vos objectifs et de votre niveau actuel, vous pouvez choisir le cours qui vous convient le mieux. Bonne chance avec votre programme de sport !</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="features-items">
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="First One">
                            </div>
                            <div class="right-content">
                                <h4>Basic Fitness</h4>
                                <p>Basic Fitness est votre ticket pour atteindre de nouveaux sommets </p>
                                <a href="{{route('basic')}}" class="text-button">DÉCOUVRIR PLUS</a>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="second one">
                            </div>
                            <div class="right-content">
                                <h4>Nouvel entraînement en salle de sport</h4>
                                <p> </p>
                                <p>Nouvel entraînement en salle de sport est votre ticket pour atteindre de nouveaux sommets </p>
                                <a href="{{route('newgym')}}" class="text-button">DÉCOUVRIR PLUS</a>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="third gym training">
                            </div>
                            <div class="right-content">
                                <h4>Basic Muscle Course</h4>
                                <p>Commencez Votre Voyage en Musculation : Guide du Cours de Musculation de Base</p>
                                <a href="{{route('basicMuscle')}}" class="text-button">DÉCOUVRIR PLUS</a>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <ul class="features-items">
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="fourth muscle">
                            </div>
                            <div class="right-content">
                                <h4>Cours musculaire avancé</h4>
                                <p>Le Cours Avancé de Musculation est votre ticket pour atteindre de nouveaux sommets </p>
                                <a href="{{route('admuscle')}}" class="text-button">DÉCOUVRIR PLUS</a>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="training fifth">
                            </div>
                            <div class="right-content">
                                <h4>Formation de Yoga</h4>
                                <p>Yoga est votre ticket pour atteindre de nouveaux esprit</p>
                                <a href="{{route('yoga')}}" class="text-button">DÉCOUVRIR PLUS</a>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="gym training">
                            </div>
                            <div class="right-content">
                                <h4>Cours de musculation</h4>
                                <p>Recevez des conseils exclusifs,des programmes d'entraînement directement dans votre boîte mail.</p>
                                <a href="{{route('musculation')}}" class="text-button">DÉCOUVRIR PLUS</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Item End ***** -->

    
    
    <section class="section" id="schedule">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading dark-bg">
                        <h2><em>Horaire</em> des cours </h2>
                           <img src="assets/images/line-dec.png" alt="">
                        <p>le succès est la somme de petits efforts, répétés jours après jours   </p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="filters">
                        <ul class="schedule-filter">
                            <li class="active" data-tsfilter="lundi">Lundi</li>
                            <li data-tsfilter="mardi">Mardi</li>
                            <li data-tsfilter="mercredi">Mercredi</li>
                            <li data-tsfilter="jeudi">Jeudi</li>
                            <li data-tsfilter="vendredi">Vendredi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-10 offset-lg-1">
                    <div class="schedule-table filtering">
                        <table>
                            <tbody>
                                <tr>
                                    <td class="day-time">Fitness</td>
                                    <td class="monday ts-item show" data-tsmeta="lundi">10:00AM - 11:30AM</td>
                                    <td class="tuesday ts-item" data-tsmeta="mardi">2:00PM - 3:30PM</td>
                                    <td>Adnane</td>
                                </tr>
                                <tr>
                                    <td class="day-time">Muscle Training</td>
                                    <td class="friday ts-item" data-tsmeta="vendredi">10:00AM - 11:30AM</td>
                                    <td class="thursday friday ts-item" data-tsmeta="jeudi">2:00PM - 3:30PM</td>
                                    <td>Victoria</td>
                                </tr>
                                <tr>
                                    <td class="day-time">Coaching en Nutrition</td>
                                    <td class="tuesday ts-item" data-tsmeta="mardi">10:00AM - 11:30AM</td>
                                    <td class="monday ts-item show" data-tsmeta="lundi">2:00PM - 3:30PM</td>
                                    <td>Mourad Coach</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ***** Testimonials Starts ***** -->
    <section class="section" id="trainers">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Expert <em>Coachs</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        <p>Ce n'est pas toujours facile mais... ça en vaut la peine</p>
                    </div>
                </div>
            </div>
            <div class="row">
           
            @foreach($cotch as $e)
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                        @if ($e->photo)
                            <img style="height:330px;" src="{{ asset('storage/' . $e->photo) }}" alt="Photo du cotch">
                        @endif    
                        </div>
                        <div class="down-content">
                            <span>{{ $e->specialite }}</span>
                            <h4>{{ $e->nom }}</h4>
                            <p>{{ $e->description }}</p>
                            <ul class="social-icons">
                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                                <li><a href="#"><i class="fa fa-behance"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- ***** Testimonials Ends ***** -->
    
    <!-- ***** Contact Us Area Starts ***** -->
    <section class="section" id="contact-us">
        <div class="container-fluid">
            <div class="row">
            <div class="col-lg-6 col-md-6 col-xs-12"> 
                <div id="map"> 
                <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d29226.69814053235!2d-15.951537419858125!3d23.699647104681436!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sDakhla%20%2C%20salles%20de%20sport!5e0!3m2!1sfr!2sma!4v1717094677878!5m2!1sfr!2sma" width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
                <div class="col-lg-6 col-md-6 col-xs-12">
                    <div class="contact-form">
                    <form action="{{ route('messages.store') }}" method="POST">
                            @csrf
                          <div class="row">
                            <div class="col-md-6 col-sm-12">
                              <fieldset>
                                <input name="nom" type="text" id="nom" placeholder="Votre Nom" required="">
                              </fieldset>
                            </div>
                            <div class="col-md-6 col-sm-12">
                              <fieldset>
                                <input name="email" type="text" id="email" placeholder="Votre Email" required="">
                              </fieldset>
                            </div>
                            <div class="col-md-6 col-sm-12">
                              <fieldset>
                                <input name="telephone" type="number" id="telephone" placeholder="Votre numero de telephone" required="">
                              </fieldset>
                            </div>
                            <div class="col-md-12 col-sm-12">
                              <fieldset>
                                <input name="sujet" type="text" id="sujet" placeholder="Sujet">
                              </fieldset>
                            </div>
                            <div class="col-lg-12">
                              <fieldset>
                                <textarea name="message" rows="6" id="message" placeholder="Votre Message en detaille" required=""></textarea>
                              </fieldset>
                            </div>
                            <div class="col-lg-12">
                              <fieldset>
                                <button type="submit" id="form-submit" class="main-button">Envoyer Message</button>
                              </fieldset>
                            </div>
                          </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Contact Us Area Ends ***** -->
    
    <!-- ***** Footer Start ***** -->
    <footer>
    <section class="section" id="call-to-action">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                    <p>Copyright &copy; 2024 Dakhla Training <br>
                    
                     Développée par <a rel="nofollow" href="https://www.linkedin.com/in/rachida-habiballah" class="tm-text-link" target="_blank">Rachida habib ALLAH</a>
                    </p> 
                    <h3 style="color: white;">Prenez soin de votre corps, c'est le seul endroit où vous êtes obligés de vivre</h3>
                    </div>
                </div>
            </div>
        </div>
    </section><!--
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>Copyright &copy; 2024 Training Studio
                    
                    - Designed by <a rel="nofollow" href="https://templatemo.com" class="tm-text-link" target="_parent">TemplateMo</a><br>

                Distributed by <a rel="nofollow" href="https://themewagon.com" class="tm-text-link" target="_blank">ThemeWagon</a>                
                </p>    
                </div>
            </div>
        </div>
        -->
    </footer>
        <!-- jQuery -->
        <script src="assets/js/jquery-2.1.0.min.js"></script>

<!-- Bootstrap -->
<script src="assets/js/popper.js"></script>
<script src="assets/js/bootstrap.min.js"></script>

<!-- Plugins -->
<script src="assets/js/scrollreveal.min.js"></script>
<script src="assets/js/waypoints.min.js"></script>
<script src="assets/js/jquery.counterup.min.js"></script>
<script src="assets/js/imgfix.min.js"></script> 
<script src="assets/js/mixitup.js"></script> 
<script src="assets/js/accordions.js"></script>

<!-- Global Init -->
<script src="assets/js/custom.js"></script>

</body>
</html>

