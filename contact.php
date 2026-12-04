<?php 
require_once __DIR__ . '/php/db.php';
include_once('./include/head.php'); 
?>
<title>The Gables Shopping Centre — Contact</title>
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
        top: 0; left: 0;
        width: 100%; height: 2px;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate1 2s linear infinite;
    }
    @keyframes animate1 { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }

    h2 span:nth-child(2) {
        position: absolute;
        top: 0; right: 0;
        width: 2px; height: 100%;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate2 2s linear infinite;
        animation-delay: 1s;
    }
    @keyframes animate2 { 0% { transform: translateY(-100%); } 100% { transform: translateY(100%); } }

    h2 span:nth-child(3) {
        position: absolute;
        bottom: 0; left: 0;
        width: 100%; height: 2px;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate3 2s linear infinite;
    }
    @keyframes animate3 { 0% { transform: translateX(100%); } 100% { transform: translateX(-100%); } }

    h2 span:nth-child(4) {
        position: absolute;
        top: 0; left: 0;
        width: 2px; height: 100%;
        background: linear-gradient(to top, #85d32c, #17ff49);
        animation: animate4 2s linear infinite;
        animation-delay: 1s;
    }
    @keyframes animate4 { 0% { transform: translateY(100%); } 100% { transform: translateY(-100%); } }
</style>
<div class="banner relative">
    <h2 class="banner__header absolute top-1/2">
        <span></span>
        <span></span>
        <span></span>
        <span></span>Contact Us
    </h2>
</div>

<div class="py-5 bg-white dark:bg-gray-900 text-gray-900 dark:text-white">
    <div class="text-center">
        <h3 class="bg-clip-text text-transparent bg-gradient-to-r from-green-500 to-gray-500 text-5xl font-semibold py-4 text-center">
            Get In Touch
        </h3>
        <p class="text-gray-600 dark:text-gray-300">For more information about the shopping center</p>
    </div>
    <div class="flex flex-row items-center justify-center">
        <div class="my-24 mx-auto md:px-6">
            <section class="mb-32">
                <div class="flex flex-wrap">
                    <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:px-3 lg:mb-0 lg:w-5/12 lg:px-6">
                        <form id="contact-form" action="mail.php" method="POST" role="form">
                            <div class="relative mb-6">
                                <input type="text" class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-green-500 focus:border-green-500 dark:bg-gray-800 dark:border-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" placeholder="Full Name" name="full_name" required>
                            </div>
                            <div class="relative mb-6">
                                <input type="text" class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-green-500 focus:border-green-500 dark:bg-gray-800 dark:border-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" placeholder="Email" name="email" required>
                            </div>
                            <div class="relative mb-6">
                                <textarea class="block w-full p-4 text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:ring-green-500 focus:border-green-500 dark:bg-gray-800 dark:border-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-green-500 dark:focus:border-green-500" rows="3" placeholder="Your message" name="message" required></textarea>
                            </div>

                            <label class="font-bold dark:text-gray-200">Are you human? <span class="text-red-500">*</span></label>
                            <br>
                            <div class="g-recaptcha" name="g-recaptcha-response" data-theme="dark"
                                 data-sitekey="6LesBUIqAAAAABaY90Qg4IZ_XB6EYCzHZmrY_T-J"
                                 data-callback="onRecaptchaSuccess"
                                 data-expired-callback="onRecaptchaResponseExpiry"
                                 data-error-callback="onRecaptchaError">
                            </div>

                            <button type="submit" class="mb-6 mt-4 inline-block w-full rounded bg-green-600 px-6 pt-2.5 pb-2 text-xs font-medium uppercase leading-normal text-white shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:bg-green-700 focus:outline-none">
                                Send
                            </button>
                            <div id="form-messages" style="margin-top: 10px;"></div>
                        </form>
                    </div>
                    <div class="w-full shrink-0 grow-0 basis-auto lg:w-7/12">
                        <div class="flex flex-wrap">
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="flex items-start">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-green-800 p-4">
                                            <svg class="w-[43px] h-[43px] text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 21">
                                                <g stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                                                    <path d="M8 12a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                                                    <path d="M13.8 12.938h-.01a7 7 0 1 0-11.465.144h-.016l.141.17c.1.128.2.252.3.372L8 20l5.13-6.248c.193-.209.373-.429.54-.66l.13-.154Z" />
                                                </g>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold dark:text-gray-100">Our Address</p>
                                        <p class="text-neutral-500 dark:text-gray-300"><?= e(setting('contact_address', 'Ezulwini, Hhohho, Eswatini')) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="flex items-start">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-green-800 p-4">
                                            <svg class="w-[43px] h-[43px] text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m19 2-8.4 7.05a1 1 0 0 1-1.2 0L1 2m18 0a1 1 0 0 0-1-1H2a1 1 0 0 0-1 1m18 0v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold dark:text-gray-100">Drop an Email</p>
                                        <p class="text-neutral-500 dark:text-gray-300"><?= e(setting('contact_email_info', 'info@thegables.co.sz')) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="align-start flex">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-green-800 p-4">
                                            <svg class="w-[43px] h-[43px] text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m16.344 12.168-1.4-1.4a1.98 1.98 0 0 0-2.8 0l-.7.7a1.98 1.98 0 0 1-2.8 0l-2.1-2.1a1.98 1.98 0 0 1 0-2.8l.7-.7a1.981 1.981 0 0 0 0-2.8l-1.4-1.4a1.828 1.828 0 0 0-2.8 0C-.638 5.323 1.1 9.542 4.78 13.22c3.68 3.678 7.9 5.418 11.564 1.752a1.828 1.828 0 0 0 0-2.804Z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold dark:text-gray-100">Call us on</p>
                                        <p class="text-neutral-500 dark:text-gray-300"><?= e(setting('contact_phone_main', '+268 2417 1173')) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="align-start flex">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-green-800 p-4">
                                            <svg class="w-[43px] h-[43px] text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m16.344 12.168-1.4-1.4a1.98 1.98 0 0 0-2.8 0l-.7.7a1.98 1.98 0 0 1-2.8 0l-2.1-2.1a1.98 1.98 0 0 1 0-2.8l.7-.7a1.981 1.981 0 0 0 0-2.8l-1.4-1.4a1.828 1.828 0 0 0-2.8 0C-.638 5.323 1.1 9.542 4.78 13.22c3.68 3.678 7.9 5.418 11.564 1.752a1.828 1.828 0 0 0 0-2.804Z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold dark:text-gray-100">Marketing</p>
                                        <p class="text-neutral-500 dark:text-gray-300"><?= e(setting('contact_phone_marketing', '+268 7812 1769')) ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-12 w-full shrink-0 grow-0 basis-auto md:w-6/12 md:px-3 lg:px-6">
                                <div class="align-start flex">
                                    <div class="shrink-0">
                                        <div class="inline-block rounded-md bg-green-800 p-4">
                                            <svg class="w-[43px] h-[43px] text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                <path stroke="currentColor" stroke-linejoin="round" stroke-width="1.5" d="M10 6v4l3.276 3.276M19 10a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-6 grow">
                                        <p class="mb-2 font-bold dark:text-gray-100">Work hours</p>
                                        <p class="text-neutral-500 dark:text-gray-300"><?= e(setting('hours_weekday', 'Mon - Sun: 9am - 5pm')) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<script>
document.getElementById("contact-form").addEventListener("submit", function(event) {
    const response = grecaptcha.getResponse();
    if (response.length === 0) {
        alert("Please verify you are human!");
        event.preventDefault();
        return false;
    }

    event.preventDefault();

    const form = event.target;
    const formData = new FormData(form);
    const formMessages = document.getElementById("form-messages");

    fetch('mail.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            formMessages.innerHTML = `<div class="alert alert-success" style="color: green; padding: 10px; background: #d1fae5; border-radius: 6px;">${data.message}</div>`;
            form.reset();
            grecaptcha.reset();
            setTimeout(() => { formMessages.innerHTML = ''; }, 4000);
        } else {
            formMessages.innerHTML = `<div class="alert alert-danger" style="color: red; padding: 10px; background: #fee2e2; border-radius: 6px;">${data.message}</div>`;
        }
    })
    .catch(error => {
        formMessages.innerHTML = `<div class="alert alert-danger" style="color: red; padding: 10px; background: #fee2e2; border-radius: 6px;">There was an error sending your message. Please try again later.</div>`;
    });
});
</script>

</html>