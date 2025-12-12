<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700;900&display=swap" rel="stylesheet">
    <style>
        /*--------------------
        Body
        --------------------*/
        html, body {
            height: 100%;
            background: linear-gradient(0, #202239, #8595AC);
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
        }

        ::selection {
            background: #CDD4DE;
        }

        /*--------------------
        Page
        --------------------*/
        .page {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 800px;
            height: 600px;
            z-index: 1;
            background: #0D0C1E;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, .3);
        }

        /*--------------------
        Header
        --------------------*/
        header {
            padding: 30px;
        }

        header .logo {
            margin: 0 auto;
            text-align: center;
            margin-bottom: -17px;
        }

        header .logo h1 {
            color: #525C7C;
            font-weight: 900;
            font-size: 28px;
            letter-spacing: 1px;
            margin: 0;
        }

        header .logo .bshop-text {
            color: #525C7C;
            font-weight: 900;
            font-size: 28px;
            letter-spacing: 1px;
        }

        header .logo svg {
            width: 61px;
            height: 14px;
        }

        header nav {
            cursor: pointer;
            width: 18px;
            height: 18px;
            position: relative;
            float: left;
        }

        header nav::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: #565c73;
            border-radius: 2px;
            box-shadow: 0 5px 0 #565c73, 0 10px 0 #565c73;
        }

        header .search {
            float: right;
            cursor: pointer;
        }

        header .search svg {
            width: 16px;
            height: 16px;
        }

        /*--------------------
        Content
        --------------------*/
        .content {
            text-align: center;
            padding-top: 118px;
            color: #CDD4DE;
        }

        .content h1 {
            font-weight: 900;
            font-size: 165px;
            line-height: 1;
            margin-bottom: -10px;
            opacity: 0.6;
            margin-top: 0;
        }

        .content h2 {
            font-weight: 700;
            font-size: 34px;
            margin-bottom: 6px;
            opacity: 0.9;
            margin-top: 0;
        }

        .content p {
            font-weight: 300;
            font-size: 14px;
            opacity: 0.7;
            margin-bottom: 140px;
        }

        .content a {
            display: inline-block;
            font-weight: 300;
            font-size: 12px;
            text-transform: uppercase;
            border: 1px solid #CDD4DE;
            padding: 8px 14px;
            border-radius: 4px;
            opacity: 0.4;
            cursor: pointer;
            color: #CDD4DE;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .content a:hover {
            opacity: 0.8;
            border-color: #8595AC;
            background: rgba(133, 149, 172, 0.1);
        }

        /*--------------------
        Image
        --------------------*/
        .page img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
            transform: scale(1.1);
        }

        /*--------------------
        Responsive
        --------------------*/
        @media (max-width: 850px) {
            .page {
                width: 90%;
                height: auto;
                min-height: 500px;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
            
            .content {
                padding-top: 80px;
            }
            
            .content h1 {
                font-size: 120px;
            }
            
            .content h2 {
                font-size: 24px;
            }
        }

        @media (max-width: 480px) {
            .page {
                width: 90%;
                height: auto;
                min-height: 400px;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
            }
            
            .content h1 {
                font-size: 80px;
            }
            
            .content h2 {
                font-size: 20px;
            }
            
            .content p {
                margin-bottom: 80px;
            }
            
            header .logo h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!--
    Follow me on
    Dribbble: https://dribbble.com/supahfunk
    Twitter: https://twitter.com/supahfunk
    Codepen: https://codepen.io/supah/

    Picture by Ales Krivec https://unsplash.com/photos/ZSI-wuA49T0
    -->

    <div class="page">
        <header>
            <div class="logo">
                <h1>BShop</h1>
            </div>
            <nav></nav>
            <div class="search">
                <svg>
                    <use xlink:href="#ico-search"></use>
                </svg>
            </div>
        </header>
        <div class="content">
            <h1>404</h1>
            <h2>Page not found</h2>
            <p>I tried to catch some fog, but I mist</p>
            <a href="{{ url('/') }}">back to home</a>
        </div>
        <img src="http://www.supah.it/dribbble/008/008.jpg" alt="404 Background" />
    </div>

    <!-- Logo SVG Definitions (Search icon အတွက်သာ လိုအပ်ပါတယ်) -->
    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="display:none;">
        <symbol id="ico-search">
            <path fill-rule="evenodd" clip-rule="evenodd" fill="#4F5269" d="M14.769,14.769c-0.342,0.342-0.896,0.342-1.237,0l-3.756-3.756
                c-2.399,1.793-5.801,1.623-7.981-0.557c-2.392-2.392-2.392-6.271,0-8.663s6.271-2.392,8.662,0c2.18,2.181,2.35,5.583,0.557,7.981
                l3.756,3.756C15.11,13.873,15.11,14.427,14.769,14.769z M9.219,3.032c-1.709-1.709-4.479-1.709-6.188,0
                c-1.708,1.708-1.708,4.479,0,6.188c1.709,1.708,4.479,1.708,6.188,0C10.927,7.51,10.927,4.74,9.219,3.032z"/>
        </symbol>
    </svg>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        var lFollowX = 0,
            lFollowY = 0,
            x = 0,
            y = 0,
            friction = 1 / 30;

        function animate() {
            x += (lFollowX - x) * friction;
            y += (lFollowY - y) * friction;
            
            var translate = 'translate(' + x + 'px, ' + y + 'px) scale(1.1)';

            $('img').css({
                '-webkit-transform': translate,
                '-moz-transform': translate,
                'transform': translate
            });

            window.requestAnimationFrame(animate);
        }

        $(window).on('mousemove click', function(e) {
            var lMouseX = Math.max(-100, Math.min(100, $(window).width() / 2 - e.clientX));
            var lMouseY = Math.max(-100, Math.min(100, $(window).height() / 2 - e.clientY));
            lFollowX = (20 * lMouseX) / 100;
            lFollowY = (10 * lMouseY) / 100;
        });

        $(document).ready(function() {
            animate();
            
            // Home button click event
            $('.content a').on('click', function(e) {
                e.preventDefault();
                window.location.href = $(this).attr('href');
            });
            
            // Navigation menu click (optional functionality)
            $('header nav').on('click', function() {
                alert('Navigation menu would open here');
            });
            
            // Search icon click (optional functionality)
            $('header .search').on('click', function() {
                alert('Search functionality would open here');
            });
        });
    </script>
</body>
</html>