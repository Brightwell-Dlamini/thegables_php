<?php
// Cookie consent functions
function setCookieConsent($value = 'accepted') {
    setcookie('cookie_consent', $value, time() + (86400 * 30), '/'); // 30 days
}

function hasCookieConsent() {
    return isset($_COOKIE['cookie_consent']);
}

// Add cookie consent script to header
?>
<style>
    .cookie-banner {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        background: #22c55e;
        color: white;
        padding: 1rem;
        z-index: 9999;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
    }
    .cookie-banner a {
        color: white;
        text-decoration: underline;
    }
    .cookie-banner button {
        background: white;
        color: #22c55e;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .cookie-banner button:hover {
        background: #e5f3e8;
    }
    .cookie-banner.hidden {
        display: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    function setCookieConsent() {
        document.cookie = 'cookie_consent=accepted; path=/; max-age=2592000';
        document.querySelector('.cookie-banner').classList.add('hidden');
    }

    document.querySelector('.cookie-banner button').addEventListener('click', setCookieConsent);
    document.querySelector('.cookie-banner a').addEventListener('click', function(e) {
        e.preventDefault();
        window.location.href = '/privacy-policy.php';
    });
});
</script>

<!-- Cookie Consent Banner -->
<div class="cookie-banner <?php echo hasCookieConsent() ? 'hidden' : ''; ?>">
    <div>
        This website uses cookies to enhance your experience. By continuing to use our site, you consent to our cookie policy. 
        <a href="/privacy-policy.php">Learn more</a>
    </div>
    <button>Accept Cookies</button>
</div>
