<html>
<head>
    <title>Home Service Management</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">HomeCare</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="login_form.php">Login</a></li>
            </ul>
        </nav>
    </header>
<div id="sec1">
    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Reclaim Your home <br>Our Expert Home Services <br> Made Everything Easy For You</h1>
            <p>Experience the difference with our commitment to quality, reliability, and customer satisfaction.</p>
            <a href="#services" class="btn">Explore Services</a>
        </div>
    </section>
</div>
<div id="sec2">
    <section id="services" class="services">
        <h2>Our Services</h2>
        <div class="service-cards">
            <div class="card">
                <h3>Cleaning</h3>
                <p>Professional home cleaning services.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Electrical</h3>
                <p>Reliable electrical services and repairs.</p>
            </div> <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Plumbing</h3>
                <p>Expert plumbing solutions for your home.</p>
            </div>
            <div class="card">
                <h3>Gardening</h3>
                <p>Comprehensive gardening and landscaping services.</p>
            </div>
        </div>
    </section>
</div>
<div id="sec3">
    <section id="about" class="about">
        <h2>About Us</h2>
        <p>HomeService is dedicated to providing top-notch home services to make your life easier. With a team of experienced professionals, we ensure that all your home needs are met with the highest quality and efficiency.</p>
    </section>
</div>
<div id="sec4">
    <footer id="contact">
        <div class="footer-content">
            <h2>Contact Us</h2>
            <p>Email: info@homeservice.com</p>
            <p>Phone: (123) 456-7890</p>
        </div>
    </footer>
</div>
<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>
