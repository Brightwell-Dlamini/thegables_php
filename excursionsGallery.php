<?php include_once("php/db.php");
include_once('./include/head.php'); ?>
<link href="AddedCss/templatemo-first-portfolio-style.css" rel="stylesheet">


<body>
    <?php include_once('./include/nav.php'); ?>
  	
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
            <span></span> Our Loved Ones
        </h2>
    </div>
  
   
  
    <main class="max-w-7xl mx-auto">
      
      
         <!-- Icons start -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-1 items-center justify-center mt-10 mx-auto">
               <div class="flex flex-col items-center relative justify-center  cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal" >
                  <a href="./img/News/01.jpg" class="popup-image"><img src="./img/News/01.jpg" alt=""></a>
                    
                 </div>
              
                <div class="flex flex-col items-center relative justify-center  cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal">
                  <a href="./img/News/02.jpg" class="popup-image"> <img src="./img/News/02.jpg" alt=""></a>
                      
                </div>
                

                <div class="flex flex-col items-center relative justify-center  cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal">
                  <a href="./img/News/03.jpg" class="popup-image"><img src="./img/News/03.jpg" alt=""></a>
                    
                </div>
              <div class="flex flex-col items-center relative justify-center  cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal">
                  <a href="./img/News/04.jpg" class="popup-image"> <img src="./img/News/04.jpg" alt=""></a>
                    
                </div>
              
               <div class="flex flex-col items-center relative justify-center  cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal" >
                  <a href="./img/News/05.jpg" class="popup-image"><img src="./img/News/05.jpg" alt=""></a>
                    
                 </div>
              
                <div class="flex flex-col items-center relative justify-center  cursor-pointer p-2 w-full h-full" data-modal-target="default-modal" data-modal-toggle="default-modal">
                  <a href="./img/News/06.jpg" class="popup-image"> <img src="./img/News/06.jpg" alt=""></a>
                      
                </div>
              
              
            </div>
            <!-- Icons end -->
        <!-- Icons start -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-1 items-center justify-center mt-10 mx-auto">
              
                

              
              
            </div>
            <!-- Icons end -->
      
     

    </main>
  
  <!-- JAVASCRIPT FILES -->
        <script src="AddedClass/js/jquery.min.js"></script>
        <script src="AddedClass/js/bootstrap.min.js"></script>
        <script src="AddedClass/js/jquery.sticky.js"></script>
        <script src="AddedClass/js/click-scroll.js"></script>
        <script src="AddedClass/js/jquery.magnific-popup.min.js"></script>
        <script src="AddedClass/js/magnific-popup-options.js"></script>
        <script src="AddedClass/js/custom.js"></script>
  <!-- Bootstrap core JavaScript-->
  <script src="AddedClass/vendor/jquery/jquery.min.js"></script>
  <script src="AddedClass/vendor/bootstrap/js/bootstrap.min.js"></script>
  

    <?php include_once('./include/footer.php') ?>;
</body>