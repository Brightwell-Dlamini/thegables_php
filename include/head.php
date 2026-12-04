<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="The Gables Shopping Centre - Your premier shopping destination in Ezulwini, Eswatini. Discover a wide range of stores, events, and services.">
    <meta name="keywords" content="The Gables, shopping centre, Ezulwini, Eswatini, stores, directory, events">
    <meta name="author" content="The Gables">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="The Gables Shopping Centre">
    <meta property="og:description" content="Your premier shopping destination in Ezulwini, Eswatini">
    <meta property="og:image" content="https://thegables.co.sz/img/the-gables-logo.png">
    <meta property="og:url" content="https://thegables.co.sz/">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="The Gables Shopping Centre">
    <meta name="twitter:description" content="Your premier shopping destination in Ezulwini, Eswatini">
    <meta name="twitter:image" content="https://thegables.co.sz/img/the-gables-logo.png">
    <title>The Gables - Your Premier Shopping Destination in Ezulwini</title>
    <link href="img/favicon.ico" rel="icon">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/dist/css/tw-elements.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.0.0/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">

    <!-- Add the slick-theme.css if you want default styling -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />

    <!-- jQuery FULL build (not Slim) — required by Slick, Magnific, MixItUp, Owl, WOW, YTPlayer -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
    <?php include_once(__DIR__ . '/cookie-consent.php'); ?>
    <!-- Slick Slider JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
    <script src="/js/lazyload.js"></script>
    <script>
        // On page load or when changing themes, best to add inline in `head` to avoid FOUC
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                fontFamily: {
                    sans: ["Roboto", "sans-serif"],
                    body: ["Roboto", "sans-serif"],
                    mono: ["ui-monospace", "monospace"],
                },
            },
            corePlugins: {
                preflight: false,
            },
        };
    </script>
</head>