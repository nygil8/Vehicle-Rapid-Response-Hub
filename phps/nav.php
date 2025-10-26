
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Title</title> <!-- Change this title to match the specific page -->

    <style>
        @import url('https://fonts.googleapis.com/css?family=Open+Sans');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: #222;
            padding-bottom: 0px;
            overflow: auto;
        }

        /* Navigation bar styles */
        .contain {
            max-width: 1200px;
            margin: 0 auto;
        }

        .nav {
            position: static;
            background-color: #222;
            top: 0;
            left: 0;
            right: 0;
            transition: all 0.3s ease-in-out;
        }

        .nav .contain {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            transition: all 0.3s ease-in-out;
        }

        .nav ul {
            display: flex;
            list-style-type: none;
            align-items: center;
            justify-content: center;
        }

        .nav a {
            color: #fff;
            text-decoration: none;
            padding: 7px 15px;
            transition: all 0.3s ease-in-out;
        }

        .nav.active {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .nav.active a {
            color: #000;
        }

        .nav.active .contain {
            padding: 10px 0;
        }

        .nav a.current,
        .nav a:hover {
            color: #c0392b;
            font-weight: bold;
        }

        /* Media Query to Hide Navbar when width is less than 1047px */
        @media (max-width: 1047px) {
            .nav {
                display: none;
            }
        }
    </style>
</head>
<body class="no-nav">

    <!-- Main content of the page goes here -->
    
    <script>
        // JavaScript to handle the scroll effect
        const nav = document.querySelector('.nav');
        if (nav) { // Check if the nav exists before adding the event listener
            window.addEventListener('scroll', fixNav);

            function fixNav() {
                if (window.scrollY > nav.offsetHeight + 150) {
                    nav.classList.add('active');
                } else {
                    nav.classList.remove('active');
                }
            }
        }
    </script>
</body>
</html>
