<!DOCTYPE html>
<html>

<head>
    <title>Navigation Bar</title>
    <style>
        .nav {
            display: flex;
            justify-content: space-between;
            background-color: #333;
            color: white;
            padding: 10px;
        }

        .nav a {
            color: white;
            text-decoration: none;
            padding: 10px;
        }

        .nav a.active {
            background-color: #3786E1;
        }
    </style>
</head>

<body>
    <div class="nav">
        <a href="#" class="active">Home</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
    </div>

    <script>
        // Get all the nav links
        const navLinks = document.querySelectorAll('.nav a');

        // Loop through the nav links and add a click event listener to each one
        navLinks.forEach(link => {
            link.addEventListener('click', function (event) {
                // Remove the active class from all the nav links
                navLinks.forEach(link => {
                    link.classList.remove('active');
                });

                // Add the active class to the clicked nav link
                this.classList.add('active');
            });
        });
    </script>
</body>

</html>