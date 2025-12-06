<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/inc/prerequisites.inc.php';

// --- MAILCOW LOGIC: REDIRECT IF LOGGED IN ---
if (isset($_SESSION['mailcow_cc_role']) && isset($_SESSION['oauth2_request'])) {
  $oauth2_request = $_SESSION['oauth2_request'];
  unset($_SESSION['oauth2_request']);
  header('Location: ' . $oauth2_request);
  exit();
}
elseif (isset($_SESSION['mailcow_cc_role']) && $_SESSION['mailcow_cc_role'] == 'admin') {
  header('Location: /debug');
  exit();
}
elseif (isset($_SESSION['mailcow_cc_role']) && $_SESSION['mailcow_cc_role'] == 'domainadmin') {
  header('Location: /mailbox');
  exit();
}
elseif (isset($_SESSION['mailcow_cc_role']) && $_SESSION['mailcow_cc_role'] == 'user') {
  header('Location: /user');
  exit();
}

// --- MAILCOW LOGIC: CAPTURE ERRORS ---
$login_error = '';
if (isset($_SESSION['return'])) {
    foreach ($_SESSION['return'] as $ret) {
        if ($ret['type'] == 'danger' || $ret['type'] == 'warning') {
            $login_error .= $ret['msg'] . ' ';
        }
    }
    unset($_SESSION['return']); // Clear errors after showing
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cyber-pink': '#ff1744',
                        'cyber-purple': '#e91e63',
                        'dark-bg': '#0a0a0a',
                        'dark-card': '#1a1a1a',
                        'dark-border': '#333333',
                        'terminal-green': '#00ff88',
                        'accent': '#ff1744',
                        'border': '#333333',
                        'muted-foreground': '#6b7280'
                    },
                    fontFamily: {
                        'mono': ['Fira Code', 'Monaco', 'Consolas', 'monospace']
                    },
                    animation: {
                        'pulse-glow': 'pulse-glow 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'typing': 'typing 3.5s steps(40, end), blink-caret .75s step-end infinite'
                    },
                    keyframes: {
                        'pulse-glow': {
                            '0%, 100%': {
                                opacity: '1',
                                boxShadow: '0 0 10px rgba(255, 23, 68, 0.3)'
                            },
                            '50%': {
                                opacity: '.8',
                                boxShadow: '0 0 20px rgba(255, 23, 68, 0.5)'
                            }
                        },
                        'typing': {
                            'from': { width: '0' },
                            'to': { width: '100%' }
                        },
                        'blink-caret': {
                            'from, to': { borderColor: 'transparent' },
                            '50%': { borderColor: '#00ff88' }
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            position: relative;
            overflow-x: hidden;
        }
        
        .parallax-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .grid-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            opacity: 0.1;
            background-image: 
                linear-gradient(rgba(250, 30, 82, 0.3) 1px, transparent 1px),
                linear-gradient(90deg, rgba(250, 30, 82, 0.3) 1px, transparent 1px);
            background-size: 60px 60px;
            transform: translate3d(0, 0, 0);
        }
        
        .glow-orb-top {
            position: absolute;
            top: -10%;
            left: 50%;
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(250, 30, 82, 0.15) 0%, transparent 70%);
            transform: translate(-50%, 0);
            border-radius: 50%;
        }
        
        .glow-orb-bottom {
            position: absolute;
            bottom: -10%;
            left: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(250, 30, 82, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }
        
        .base-gradient {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(180deg, #0a0a0a 0%, #1a0a10 100%);
        }
        
        .noise-filter {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            background: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
        }
        
        .floating-particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: rgba(250, 30, 82, 0.6);
            border-radius: 50%;
            animation: float-pulse 3s ease-in-out infinite;
        }
        
        @keyframes float-pulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.8; transform: scale(1.2); }
        }
        
        .terminal-text {
            overflow: hidden;
            white-space: nowrap;
            border-right: 3px solid #00ff88;
            animation: typing 3.5s steps(40, end), blink-caret .75s step-end infinite;
        }
        
        .glow-border {
            border: 1px solid #333;
            transition: all 0.3s ease;
        }
        
        .glow-border:focus {
            border-color: #ff1744;
            box-shadow: 0 0 10px rgba(255, 23, 68, 0.3);
            outline: none;
        }
        
        .cyber-button {
            background: linear-gradient(135deg, #ff1744, #e91e63);
            transition: all 0.3s ease;
        }
        
        .cyber-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 23, 68, 0.3);
        }

        .dark-mode {
            color-scheme: dark;
        }

        /* Terminal cursor */
        @keyframes blink {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0; }
        }
        
        .cursor::after {
            content: '|';
            color: #00ff88;
            animation: blink 1s infinite;
        }
    </style>
</head>
<body class="dark-mode bg-dark-bg text-white min-h-screen flex flex-col p-0">
    <div class="parallax-bg">
        <div class="base-gradient"></div>
        
        <div class="grid-bg" id="gridBg"></div>
        
        <div class="glow-orb-top" id="glowTop"></div>
        <div class="glow-orb-bottom" id="glowBottom"></div>
        
        <div id="particles"></div>
        
        <div class="noise-filter"></div>
    </div>

    <div class="flex-1 flex items-center justify-center">
        <div class="w-full max-w-md relative z-10">
        <div class="mb-8 text-center">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold mb-4">
                    Secure <span class="text-cyber-pink">Access</span> Portal<span class="text-cyber-pink">.</span>
                </h1>
                <p class="text-gray-400 text-sm">Full-Stack Authentication & Security Gateway</p>
            </div>
        </div>

        <div class="bg-dark-card border border-dark-border rounded-xl p-8 shadow-2xl backdrop-blur-sm">
            <form id="loginForm" method="post" action="" class="space-y-6">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['CSRF']['TOKEN'] ?? '' ?>">

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-300 font-mono">
                        <span class="text-terminal-green">></span> Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center text-gray-500 z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <input 
                            type="text" 
                            name="login_user"
                            id="username"
                            class="w-full pl-12 pr-4 py-3 bg-dark-bg border glow-border rounded-lg text-white font-mono text-base placeholder-gray-500 focus:ring-2 focus:ring-cyber-pink focus:ring-opacity-50"
                            placeholder="Enter your credentials"
                            required
                        >
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-300 font-mono">
                        <span class="text-terminal-green">></span> Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-3 flex items-center text-gray-500 z-10">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input 
                            type="password" 
                            name="pass_user"
                            id="password"
                            class="w-full pl-12 pr-4 py-3 bg-dark-bg border glow-border rounded-lg text-white font-mono text-base placeholder-gray-500 focus:ring-2 focus:ring-cyber-pink focus:ring-opacity-50"
                            placeholder="••••••••••••"
                            required
                        >
                    </div>
                </div>

                <div class="space-y-4">
                    <button 
                        type="submit"
                        class="w-full cyber-button text-white font-semibold py-3 px-6 rounded-lg font-mono uppercase tracking-wide"
                    >
                        Initialize Access
                    </button>
                    
                    <button 
                        type="button"
                        class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 font-mono uppercase tracking-wide opacity-50 cursor-not-allowed"
                        title="FIDO2 not integrated in custom UI yet"
                    >
                        2FA / WebAuthn Login
                    </button>
                </div>

                <div class="text-center">
                    <a href="#" class="text-cyber-pink hover:text-cyber-purple transition duration-300 text-sm font-mono">
                        > Reset Access Credentials
                    </a>
                </div>
            </form>

            <div class="mt-6 pt-4 border-t border-dark-border">
                <div class="mb-3">
                    <h3 class="text-sm font-medium text-gray-300 font-mono mb-3">
                        <span class="text-terminal-green">></span> Apps
                    </h3>
                    <button 
                        onclick="window.location.href='/SOGo'"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 font-mono uppercase tracking-wide"
                    >
                        Webmail
                    </button>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-dark-border">
                <div class="flex items-center justify-between text-xs font-mono">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 bg-terminal-green rounded-full animate-pulse"></div>
                        <span class="text-gray-400">System Online</span>
                    </div>
                    <div class="text-gray-500">
                        <span class="text-terminal-green">SSL:</span> Enabled
                    </div>
                </div>
            </div>
        </div>
        
        </div>
    </div>

    <footer class="py-3 md:py-6 px-6 border-t border-border/30 bg-dark-card/50 backdrop-blur-sm relative z-10"><div class="max-w-6xl mx-auto"><div class="flex flex-col md:flex-row items-center justify-between gap-6"><div class="flex items-center gap-3"><div class="w-10 h-10 rounded-lg bg-accent/10 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-terminal w-5 h-5 text-accent"><polyline points="4 17 10 11 4 5"></polyline><line x1="12" x2="20" y1="19" y2="19"></line></svg></div><span class="font-mono text-sm text-muted-foreground">Built by <span class="text-accent font-medium">hcn1z1</span></span></div><div class="flex items-center gap-6"><a href="https://github.com/hcn1z1" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-muted-foreground hover:text-accent transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-github w-5 h-5"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"></path><path d="M9 18c-4.51 2-5-2-7-2"></path></svg><span class="font-mono text-sm">GitHub</span></a><a href="mailto:contact@hcn1z1.dev" class="flex items-center gap-2 text-muted-foreground hover:text-accent transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-at-sign w-5 h-5"><circle cx="12" cy="12" r="4"></circle><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"></path></svg><span class="font-mono text-sm">Contact</span></a><a href="https://t.me/tools_designer" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-muted-foreground hover:text-accent transition-colors"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-send w-5 h-5"><path d="M14.536 21.686a.5.5 0 0 0 .937-.024l6.5-19a.496.496 0 0 0-.635-.635l-19 6.5a.5.5 0 0 0-.024.937l7.93 3.18a2 2 0 0 1 1.112 1.11z"></path><path d="m21.854 2.147-10.94 10.939"></path></svg><span class="font-mono text-sm">Telegram</span></a></div><div class="flex items-center gap-2 font-mono text-xs text-muted-foreground"><span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>Available for projects</div></div>


</div></footer>

    <script>
        // Dark mode detection
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            document.documentElement.classList.add('dark');
        }
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
            if (event.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        });

        // Custom alert function (replacing browser alert)
        function showAlert(message) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4';
            modal.innerHTML = `
                <div class="bg-dark-card border border-cyber-pink rounded-lg shadow-2xl max-w-sm w-full mx-4 p-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-6 h-6 bg-cyber-pink rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold">!</span>
                        </div>
                        <h3 class="text-white font-semibold font-mono">System Alert</h3>
                    </div>
                    <p class="text-gray-300 mb-6 font-mono text-sm">${message}</p>
                    <button onclick="this.closest('.fixed').remove()" class="w-full cyber-button text-white font-semibold py-2 px-4 rounded font-mono">
                        Acknowledge
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        // --- ERROR HANDLING INJECTION ---
        // This takes the PHP error string and shows it using your custom alert
        const serverError = "<?= addslashes($login_error) ?>";
        if(serverError.trim() !== "") {
            showAlert(serverError);
        }

        // Form submission logic
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            // NOTE: preventDefault() is REMOVED so the form actually submits to PHP!
            
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (!username || !password) {
                e.preventDefault(); // Only prevent if empty
                showAlert('Please enter both username and password');
                return;
            }
            
            // Visual feedback
            const button = e.target.querySelector('button[type="submit"]');
            button.textContent = 'Authenticating...';
            // Form proceeds to submit to server now...
        });

        // Enhanced input effects
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('animate-pulse-glow');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('animate-pulse-glow');
            });
        });

        // Initialize parallax background system
        let scrollY = 0;
        
        // Create floating particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            
            // Make sure the particles container covers the full viewport
            particlesContainer.style.position = 'absolute';
            particlesContainer.style.top = '0';
            particlesContainer.style.left = '0';
            particlesContainer.style.width = '100%';
            particlesContainer.style.height = '100vh';
            particlesContainer.style.pointerEvents = 'none';
            
            for (let i = 0; i < 25; i++) {
                const particle = document.createElement('div');
                particle.className = 'floating-particle';
                
                // Random position across the entire viewport
                const x = Math.random() * window.innerWidth;
                const y = Math.random() * window.innerHeight;
                
                particle.style.left = x + 'px';
                particle.style.top = y + 'px';
                
                // Random animation duration and delay
                const duration = 2 + Math.random() * 3; // 2-5 seconds
                const delay = Math.random() * 3; // 0-3 seconds delay
                
                particle.style.animationDuration = duration + 's';
                particle.style.animationDelay = delay + 's';
                
                particlesContainer.appendChild(particle);
            }
        }
        
        // Parallax effect on scroll
        function updateParallax() {
            const gridBg = document.getElementById('gridBg');
            const glowTop = document.getElementById('glowTop');
            const glowBottom = document.getElementById('glowBottom');
            const particles = document.getElementById('particles');
            
            if (gridBg) {
                // Grid moves at 50% speed
                gridBg.style.transform = `translate3d(0, ${scrollY * 0.5}px, 0)`;
            }
            
            if (particles) {
                // Particles move at 40% speed
                particles.style.transform = `translate3d(0, ${scrollY * 0.4}px, 0)`;
            }
            
            if (glowTop) {
                // Top glow moves at 20% speed
                glowTop.style.transform = `translate(-50%, ${scrollY * 0.2}px)`;
            }
            
            if (glowBottom) {
                // Bottom glow moves in reverse at -10% speed
                glowBottom.style.transform = `translate(0, ${scrollY * -0.1}px)`;
            }
        }
        
        // Handle scroll events
        let ticking = false;
        function handleScroll() {
            scrollY = window.pageYOffset || document.documentElement.scrollTop;
            
            if (!ticking) {
                requestAnimationFrame(() => {
                    updateParallax();
                    ticking = false;
                });
                ticking = true;
            }
        }
        
        // Initialize everything when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            updateParallax();
            
            // Add scroll listener
            window.addEventListener('scroll', handleScroll, { passive: true });
        });
        
        // Call immediately if DOM is already loaded
        if (document.readyState === 'loading') {
            // DOM not ready yet
        } else {
            createParticles();
            updateParallax();
            window.addEventListener('scroll', handleScroll, { passive: true });
        }
    </script>
</body>
</html>
