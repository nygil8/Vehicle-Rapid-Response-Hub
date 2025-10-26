<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        body {
            padding: 0;
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        header {
            background-color: black;
            color: orangered;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 10px 0;
            font-size: large;
        }

        #content-layout {
            display: flex;
            flex: 1;
            overflow: hidden;
            min-height: 100%;
            min-width: 80%;
            flex-direction: row;
    
        }


        .sidebar {
            width: 20%;
            background-color: gainsboro;
            padding: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }

        .sidebar-list {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-list li {
            text-align: center;
            padding: 10px;
            background-color: #fff;
            border-radius: 10px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .sidebar-list li:hover {
            background-color: #e0e0e0;
            cursor: pointer;
        }

        .sidebar-list li a {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .sidebar-list .side {
            list-style-type: none;
            padding-left: 20px;
            margin-top: 10px;
        }

        .sidebar-list .side li {
            text-align: left;
            background-color: #e8e8e8;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .main-content {
            flex: 1;
            padding: 0px;
            background-color: #f9f9f9;
            overflow-y: auto;
        }

        footer {
            text-align: center;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            background-color: #f1f1f1;
        }

        footer img {
            width: 50px;
            height: auto;
        }

        footer a {
            color: inherit;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <header>
        <div class="logo">VRR HUB</div>
        <div class="tagline">#1 automotive online service</div>
    </header>

    <div id="content-layout">
        <aside class="sidebar">
            <ul class="sidebar-list">
                <li data-target="Home">Home</li>
                <li data-target="Service">Services</li>
                <li data-target="request">
                    Request
                    <ul class="side">
                        <li data-target="pending">Pending</li>
                        <li data-target="cancelled">Cancelled</li>
                        <li data-target="completed">Completed</li>
                    </ul>
                </li>
                <li data-target="Profile">Profile</li>
                <li data-target="feedback">Feedback</li>
                  <li id="logout-link">Logout</li>
            </ul>
        </aside>

        <main id="content-container" class="main-content">
        </main>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-list li');
            const contentContainer = document.getElementById('content-container');

            function loadContent(target) {
                fetch(`../phps/${target}.php`)
                    .then(response => response.text())
                    .then(data => {
                        contentContainer.innerHTML = data;
                    })
                    .catch(error => {
                        console.error('Error loading content:', error);
                        contentContainer.innerHTML = '<p>Sorry, an error occurred.</p>';
                    });
            }

            sidebarLinks.forEach(link => {
                link.addEventListener('click', () => {
                    const target = link.dataset.target;
                    loadContent(target);
                });
            });


            loadContent('home');
        });
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-list li');
            const contentContainer = document.getElementById('content-container');

            function loadContent(target) {
                fetch(`../phps/${target}.php`)
                    .then(response => response.text())
                    .then(data => {
                        contentContainer.innerHTML = data;
                    })
                    .catch(error => {
                        console.error('Error loading content:', error);
                        contentContainer.innerHTML = '<p>Sorry, an error occurred.</p>';
                    });
            }

            sidebarLinks.forEach(link => {
                link.addEventListener('click', () => {
                    const target = link.dataset.target;
                    if (target === 'logout') {
                        if (confirm("Are you sure you want to log out?")) {
                            // Redirect to the logout handler
                            window.location.href = '../phps/logout.php?logoutConfirmed=1';
                        }
                    } else {
                        loadContent(target);
                    }
                });
            });

            loadContent('home');
        });
    </script>
</body>

</html>