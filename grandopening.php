<?php include_once('./include/head.php') ?>

<link rel="stylesheet" href="filter/css/style.css">

<body>
    <?php include_once('./include/nav.php') ?>
      <style>
        .banner {
            height: 900px;
            background-image: url('./img/thegables-entrance.jpg');
            min-width: 100vw;
            max-height: 40vh;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
        }

        h2 {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #f5f5f5;
            padding: 30px 60px;
            font-size: 30px;
            letter-spacing: 2px;
            text-transform: uppercase;
            text-decoration: none;
            box-shadow: 0 20px 50px rgba(0, 0, 0, .5);
            overflow: hidden;
        }

        h2:before {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            bottom: 2px;
            width: 50%;
            background: rgba(255, 255, 255, 0.05);
        }

        h2 span:nth-child(1) {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate1 2s linear infinite;
        }

        @keyframes animate1 {
            0% {
                transform: translateX(-100%);
            }

            100% {
                transform: translateX(100%);
            }
        }

        h2 span:nth-child(2) {
            position: absolute;
            top: 0;
            right: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate2 2s linear infinite;
            animation-delay: 1s;
        }

        @keyframes animate2 {
            0% {
                transform: translateY(-100%);
            }

            100% {
                transform: translateY(100%);
            }
        }

        h2 span:nth-child(3) {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate3 2s linear infinite;
        }

        @keyframes animate3 {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        h2 span:nth-child(4) {
            position: absolute;
            top: 0;
            left: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(to top, #85d32c, #17ff49);
            animation: animate4 2s linear infinite;
            animation-delay: 1s;
        }

        @keyframes animate4 {
            0% {
                transform: translateY(100%);
            }

            100% {
                transform: translateY(-100%);
            }
        }
    </style>
    <div class="banner relative">
        <h2 class="banner__header absolute top-1/2">
            <span></span>
            <span></span>
            <span></span>
            <span></span>Grand Opening
        </h2>
    </div>
  
  
  
  
  
  
  
  <!--our work or portfolio section start-->
   
  
  
  
  
  
  
  
  
  
  
  
  
  
  
    <main class="max-w-7xl mx-auto our-portfolio-section ptb-100">
      
      
      
       
        <div class="container">
                     <div class="row">
                <div class="col-md-12">
                  
                  <hr>
                  <br>
                    <div class="text-center pb-2">
                    
                      
                        <button type="button" class=" filter-btn " data-mixitup-control data-filter="all"><h5>
                          
                          All</h5>
                        </button>
                        <button type="button" class="filter-btn " data-mixitup-control data-filter=".furniture"><h5>Gables 
                          
                          Failte</h5>
                        </button>
                        <button type="button" class="filter-btn " data-mixitup-control data-filter=".stores"><h5>
                          
                          Discussions</h5>
                        </button>
                        <button type="button" class="filter-btn " data-mixitup-control data-filter=".food"><h5>
                          
                          Site View</h5>
                        </button>
                        <button type="button" class="filter-btn " data-mixitup-control data-filter=".banks"><h5>
                          
                          Police Post</h5>
                        </button>
                    </div>
                  <hr>
                  <br>
                    <div class="portfolio-container justify-content-center" id="MixItUp">
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/welc1.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                                
                                <div class="text-center p-4">
                                   
                                    <span></span>
                                </div>
                            </div>
                        </div>
                  
                      
                      
                      
                      
                      
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                            
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/welc2.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                             
                                <div class="text-center p-4">
                            
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/welc3.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                                  
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                           
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/welc4.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                             
                                <div class="text-center p-4">
                                  
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                        
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/welc5.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                             
                                <div class="text-center p-4">
                                 
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                        <div class="mix portfolio-item furniture" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                               
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/welc6.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                         
                                <div class="text-center p-4">
                           
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    
                  
                      
                          <div class="mix portfolio-item stores justify-content-center" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                             
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/disc1.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                                 
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                          <div class="mix portfolio-item stores justify-content-center" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                               
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/disc2.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                             
                                <div class="text-center p-4">
                               
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                          <div class="mix portfolio-item stores justify-content-center" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/disc3.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                             
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                          <div class="mix portfolio-item stores justify-content-center" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                             
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/disc5.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                                  
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                          <div class="mix portfolio-item food justify-content-center" data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                               
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/sit1.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                                    
                                    <span></span>
                                </div>
                            </div>
                            
                        </div>    <div class="mix portfolio-item food justify-content-center " data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                               
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/sit2.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                                
                                    <span></span>
                                </div>
                            </div>
                        </div>    
                      
                      <div class="mix portfolio-item food justify-content-center " data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                             
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/sit3.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                              
                                <div class="text-center p-4">
                                
                                    <span></span>
                                </div>
                            </div>
                        </div> 
                             <div class="mix portfolio-item food justify-content-center " data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                              
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/sit4.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                               
                                <div class="text-center p-4">
                                    
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                      <div class="mix portfolio-item food justify-content-center " data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                              
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/sit5.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                               
                                <div class="text-center p-4">
                                    
                                    <span></span>
                                </div>
                            </div>
                        </div>  
                      
                     
                      
                     
                      
                             <div class="mix portfolio-item banks" justify-content-center data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                             
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/po1.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                             
                                <div class="text-center p-4">
                                    
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                             <div class="mix portfolio-item banks" justify-content-center data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                               
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/po2.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                             
                                <div class="text-center p-4">
                                   
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                             <div class="mix portfolio-item banks" justify-content-center data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/po3.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                               
                                <div class="text-center p-4">
                               
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                                <div class="mix portfolio-item banks" justify-content-center data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                                
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/po4.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                               
                                <div class="text-center p-4">
                               
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                             <div class="mix portfolio-item banks" justify-content-center data-ref="mixitup-target">
                            <div class="portfolio-wrapper">
                              
                                    <div class="content-overlay"></div>
                                    <img class="img-fluid" src="img/grand/po5.jpg" alt="portfolio"/>
                                    <div class="content-details fadeIn-bottom text-white">
                                        <h5 class="text-white mb-1"></h5>
                                        <p></p>
                                    </div>
                                
                                <div class="text-center p-4">
                                  
                                    <span></span>
                                </div>
                            </div>
                        </div>
                      
                      
                      
                      
                        <div class="gap"></div>
                        <div class="gap"></div>
                        <div class="gap"></div>
                    </div>
                </div>
            </div>
        </div>
       
  
    
           
    </main>
    <?php include_once('./include/footer.php') ?>
  


<!--Magnific popup js-->
<script src="filter/js/jquery.magnific-popup.min.js"></script>
  <!--Isotope filter js-->
<script src="filter/js/mixitup.min.js"></script>
  <!--owl carousel js-->
<script src="filter/js/owl.carousel.min.js"></script>
  
  <script src="filter/js/scripts.js"></script>
  
  
  


<!--custom js-->

  
  
  

  <script src="assets/js/isotope.min.js"></script>
  <script src="assets/js/owl-carousel.js"></script>
  <script src="assets/js/wow.js"></script>
  <script src="assets/js/tabs.js"></script>
  <script src="assets/js/popup.js"></script>
  <script src="assets/js/custom.js"></script>
</body>


</html>