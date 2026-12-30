<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Page Not Found | CoreUnity Solutions</title>
<meta name="robots" content="noindex, follow">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif}
body{background:#0a0a0e;color:#fff;min-height:100vh;display:flex;flex-direction:column}
header{display:flex;justify-content:space-between;align-items:center;padding:18px 40px;border-bottom:1px solid #26262e;flex-wrap:wrap;gap:12px}
.logo{font-weight:800;font-size:20px;color:#fff;text-decoration:none}
.logo span{color:#e5322d}
.logo small{font-weight:400;color:#c9c9d1}
nav a{color:#c9c9d1;text-decoration:none;margin-left:24px;font-size:14px}
nav a.cta{background:#e5322d;color:#fff;padding:10px 18px;border-radius:6px;font-weight:700}
main{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:70px 24px}
.code{font-size:130px;font-weight:800;line-height:1;color:#e5322d}
h1{font-size:38px;margin-top:16px}
p{color:#b9b9c4;font-size:17px;max-width:540px;margin:16px auto 34px;line-height:1.6}
.buttons{display:flex;gap:14px;flex-wrap:wrap;justify-content:center}
.buttons a{text-decoration:none;padding:14px 28px;border-radius:8px;font-weight:700;font-size:15px}
.primary{background:#e5322d;color:#fff}
.secondary{border:1px solid #44444f;color:#fff}
footer{border-top:1px solid #26262e;padding:18px 40px;font-size:13px;color:#8b8b96;display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px}
@media(max-width:640px){.code{font-size:88px}h1{font-size:28px}nav{display:none}}
</style>
</head>
<body>
<header>
<a class="logo" href="{{ url('/') }}">Core<span>Unity</span> <small>Solutions</small></a>
<nav>
<a href="{{ url('/') }}">Home</a>
<a href="{{ url('/services') }}">Services</a>
<a href="{{ url('/industries') }}">Industries</a>
<a href="{{ url('/case-study') }}">Case Studies</a>
<a href="{{ url('/blog') }}">Blog</a>
<a class="cta" href="{{ url('/contact') }}">Schedule a Call</a>
</nav>
</header>
<main>
<div class="code">404</div>
<h1>Page Not Found</h1>
<p>The page you are looking for does not exist or has been moved. Let us take you back to the right place.</p>
<div class="buttons">
<a class="primary" href="{{ url('/') }}">Go to Homepage</a>
<a class="secondary" href="{{ url('/services') }}">View Services</a>
<a class="secondary" href="{{ url('/contact') }}">Contact Us</a>
</div>
</main>
<footer>
<span>© {{ date('Y') }} CoreUnity Solutions</span>
<span>Churchill Tower, Business Bay, Dubai, UAE</span>
<span>+971 50 555 9646</span>
</footer>
</body>
</html>

