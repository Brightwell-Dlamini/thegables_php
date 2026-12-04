<?php include_once('./include/head.php'); ?>
<title>The Gables Shopping Centre</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<meta content="" name="keywords">
<meta content="" name="description">

</head>

<?php include_once('./include/nav.php'); ?>
<style>
    .banner {
        position: relative;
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
        top: 40%;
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
        <span></span>Christmas Activation
    </h2>
</div>

<div class=" py-5 bg-white dark:bg-dark-900 text-gray-900 dark:text-white">

</div>


<?php include 'include/footer.php'; ?>

</html>