<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HydroCMMS | Coming Soon</title>
    <style>
        /* --- Theme Variables --- */
        :root {
            --primary: #0056b3;       /* Deep Ocean Blue */
            --primary-dark: #003d82;
            --accent: #00c4cc;        /* Hydro Turquoise */
            --accent-light: #e6fcfc;
            --text-main: #1a202c;
            --text-light: #4a5568;
            --radius: 12px;
            --shadow: 0 10px 30px rgba(0, 86, 179, 0.2);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: var(--text-main);
            background-color: #f0f8ff;
            height: 100vh;
            width: 100%;
            overflow: hidden; /* Hide scrollbars for the full-screen effect */
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        /* --- Background Image & Overlay --- */
        .bg-image {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: url('https://picsum.photos/seed/hydrodam/1920/1080') no-repeat center center/cover;
            filter: brightness(0.4) blur(4px);
            z-index: 1;
            transform: scale(1.1); /* Slight zoom to prevent edges on blur */
        }

        .gradient-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(180deg, rgba(0,86,179,0.8) 0%, rgba(0,60,130,0.9) 100%);
            z-index: 2;
        }

        /* --- Main Content Card --- */
        .container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            padding: 3rem;
            border-radius: 20px;
            box-shadow: var(--shadow);
            max-width: 600px;
            width: 90%;
            text-align: center;
            border-top: 5px solid var(--accent);
            animation: fadeIn 1s ease-out;
        }

        /* --- Logo --- */
        .logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1.5rem;
            color: var(--primary);
        }
        .logo svg {
            width: 50px;
            height: 50px;
            animation: spin 10s linear infinite;
        }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* --- Typography --- */
        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        p.subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
        }

        /* --- Countdown Timer --- */
        .countdown {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2.5rem;
        }

        .time-box {
            background: var(--primary);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            min-width: 70px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0,86,179,0.3);
        }

        .time-box span.number {
            font-size: 1.8rem;
            font-weight: 700;
            line-height: 1;
        }

        .time-box span.label {
            font-size: 0.7rem;
            text-transform: uppercase;
            margin-top: 5px;
            opacity: 0.8;
            letter-spacing: 1px;
        }

        /* --- Form --- */
        .notify-form {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        input[type="email"] {
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: var(--radius);
            font-size: 1rem;
            outline: none;
            transition: border-color 0.3s;
        }

        input[type="email"]:focus {
            border-color: var(--primary);
        }

        .btn {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            padding: 1rem;
            border-radius: var(--radius);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 10px rgba(0,86,179,0.3);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,86,179,0.4);
        }
        .btn:active { transform: translateY(0); }

        .success-message {
            margin-top: 1rem;
            color: var(--accent);
            font-weight: 600;
            opacity: 0;
            transition: opacity 0.5s;
            height: 0;
        }

        /* --- Wave Animation (Footer) --- */
        .waves {
            position: absolute;
            width: 100%;
            height: 100px;
            bottom: 0;
            left: 0;
            z-index: 5;
        }
        .parallax > use {
            animation: move-forever 25s cubic-bezier(.55,.5,.45,.5) infinite;
        }
        .parallax > use:nth-child(1) { animation-delay: -2s; animation-duration: 7s; fill: rgba(0,86,179,0.7); }
        .parallax > use:nth-child(2) { animation-delay: -3s; animation-duration: 10s; fill: rgba(0,86,179,0.5); }
        .parallax > use:nth-child(3) { animation-delay: -4s; animation-duration: 13s; fill: rgba(0,86,179,0.3); }
        .parallax > use:nth-child(4) { animation-delay: -5s; animation-duration: 20s; fill: rgba(0,86,179,0.1); }

        @keyframes move-forever {
            0% { transform: translate3d(-90px,0,0); }
            100% { transform: translate3d(85px,0,0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Responsive --- */
        @media (min-width: 600px) {
            .notify-form { flex-direction: row; }
            .countdown { gap: 1.5rem; }
            .time-box { min-width: 85px; }
            h1 { font-size: 3.5rem; }
        }
    </style>
</head>
<body>

    <!-- Backgrounds -->
    <div class="bg-image"></div>
    <div class="gradient-overlay"></div>

    <!-- Main Content -->
    <main class="container">
        <div class="logo">
            <!-- HydroCMMS Logo -->
            <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="50" cy="50" r="45" stroke="#0056b3" stroke-width="8" stroke-dasharray="12 8" />
                <path d="M50 15L50 25M50 75L50 85M15 50L25 50M75 50L85 50M23.5 23.5L30.5 30.5M69.5 69.5L76.5 76.5M23.5 76.5L30.5 69.5M69.5 30.5L76.5 23.5" stroke="#0056b3" stroke-width="8" stroke-linecap="round"/>
                <path d="M50 75C63.8071 75 75 63.8071 75 50C75 38.5 67 30 50 15C33 30 25 38.5 25 50C25 63.8071 36.1929 75 50 75Z" fill="#00c4cc"/>
                <circle cx="50" cy="50" r="10" fill="white"/>
            </svg>
            <span style="font-weight: 800; font-size: 1.8rem;">HydroCMMS</span>
        </div>

        <h1>We're Launching Soon</h1>
        <p class="subtitle">The future of hydropower maintenance is almost here. Automate your operations and optimize output.</p>

        <!-- Countdown -->
        <div class="countdown" id="countdown">
            <div class="time-box">
                <span class="number" id="days">00</span>
                <span class="label">Days</span>
            </div>
            <div class="time-box">
                <span class="number" id="hours">00</span>
                <span class="label">Hours</span>
            </div>
            <div class="time-box">
                <span class="number" id="minutes">00</span>
                <span class="label">Mins</span>
            </div>
            <div class="time-box">
                <span class="number" id="seconds">00</span>
                <span class="label">Secs</span>
            </div>
        </div>

        <!-- Email Form -->
        <form class="notify-form" id="notifyForm">
            <input type="email" placeholder="Enter your email address" required>
            <button type="submit" class="btn">Notify Me</button>
        </form>
        <div class="success-message" id="successMsg">Thanks! We'll be in touch.</div>

    </main>

    <!-- Animated Wave Footer -->
    <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
    viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
            <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax">
            <use xlink:href="#gentle-wave" x="48" y="0" />
            <use xlink:href="#gentle-wave" x="48" y="3" />
            <use xlink:href="#gentle-wave" x="48" y="5" />
            <use xlink:href="#gentle-wave" x="48" y="7" />
        </g>
    </svg>

    <script>
        // --- Countdown Logic ---
        // Set the date we're counting down to (e.g., 14 days from now)
        const countDownDate = new Date().getTime() + (14 * 24 * 60 * 60 * 1000);

        const x = setInterval(function() {
            const now = new Date().getTime();
            const distance = countDownDate - now;

            // Time calculations
            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Output results
            document.getElementById("days").innerText = days < 10 ? "0" + days : days;
            document.getElementById("hours").innerText = hours < 10 ? "0" + hours : hours;
            document.getElementById("minutes").innerText = minutes < 10 ? "0" + minutes : minutes;
            document.getElementById("seconds").innerText = seconds < 10 ? "0" + seconds : seconds;

            // If countdown is finished
            if (distance < 0) {
                clearInterval(x);
                document.getElementById("countdown").innerHTML = "WE ARE LIVE!";
            }
        }, 1000);

        // --- Form Logic ---
        document.getElementById('notifyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('button');
            const input = this.querySelector('input');
            const successMsg = document.getElementById('successMsg');

            // Simulate API call
            btn.innerText = "Sending...";
            setTimeout(() => {
                btn.innerText = "Subscribed!";
                btn.style.backgroundColor = "var(--success)";
                btn.style.background = "#28a745"; // Fallback green
                input.value = "";
                successMsg.style.opacity = "1";
                successMsg.style.height = "auto";
            }, 1000);
        });
    </script>
</body>
</html>
