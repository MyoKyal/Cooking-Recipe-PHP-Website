<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/headerHome.css">

    <style>
        .head {
            background: #f5f5f5;
            color: var(--white);
            padding: 3rem 0;
            text-align: center;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.3);
        }

        .head h1 {
            font-size: 3rem;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .head p {
            font-size: 1.3rem;
            margin-top: 1rem;
            font-style: italic;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section {
            padding: 4rem 0;
            text-align: center;
        }

        .section h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--orange);
            text-transform: uppercase;
        }

        .section p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            color: var(--light-color);
        }

        .team-members, .services {
            display: flex;
            gap: 5.5rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .member, .service-item {
            background: var(--white);
            padding: 2rem;
            border-radius: 10px;
            width: 30%;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .member:hover, .service-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
        }

        .member img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid var(--orange);
            object-fit: cover;
        }

        .member h3 {
            font-size: 1.6rem;
            margin: 1rem 0 0.5rem;
            color: var(--orange);
        }

        .service-item h3 {
            font-size: 1.6rem;
            margin: 1rem 0;
            color: var(--red);
        }

        .service-item p {
            color: var(--light-color);
        }

        .futuristic-border {
            width: 100px;
            height: 5px;
            background: var(--yellowish);
            margin: 1rem auto;
        }

        @media (max-width: 768px) {
            .team-members, .services {
                flex-direction: column;
                align-items: center;
            }

            .member, .service-item {
                width: 80%;
                margin: auto;
            }
        }

        @media (max-width: 480px) {
            .head h1 {
                font-size: 2rem;
            }

            .head p {
                font-size: 1rem;
            }

            .section h2 {
                font-size: 2rem;
            }

            .member, .service-item {
                width: 100%;
            }

            .section p {
                font-size: 1rem;
            }
        }
    </style>

</head>
<body>
    <?php include "header.php" ?>
    <div class="head" style="background-color: #FF4500;">
        <div class="container">
            <h1>About Us</h1>
            <p>Innovating the Future with Cutting-Edge Solutions</p>
        </div>
    </div>

    <!-- Combined Who We Are and Our Team Section -->
    <section class="section" style="background-color: #FF8c00; color: white;">
        <div class="container">
            <h2 style="color: white;">Who We Are</h2>
            <div class="futuristic-border"></div>
            <p  style="color: white;">
                We are a team of experts driven by a passion for technology and innovation. With a futuristic approach, 
                we aim to transform businesses through modern solutions and advanced technology. Meet the minds behind our success.
            </p>

            <div class="team-members">
                <div class="member">
                    <img src="https://cdn.oneesports.gg/cdn-data/2023/10/Anime_OnePiece_StrawHatPirates_Nami_PostTimeskip_Wallpaper2-1536x864.jpg" alt="Team Member">
                    <h3>Hay Thar Thae Tone</h3>
                    <p>TNT - 1932</p>
                </div>
                <div class="member">
                    <img src="https://i.pinimg.com/originals/a4/43/d2/a443d289f0e190644af0eab1ed25b72a.jpg" alt="Team Member">
                    <h3>Myo Kyal Sin Htet</h3>
                    <p>TNT - 1933</p>
                </div>
                <div class="member">
                    <img src="https://cdn.oneesports.gg/cdn-data/2023/09/Anime_OnePiece_MonkeyDLuffy_Wallpaper_Smiling_HD-1536x864.jpg" alt="Team Member">
                    <h3>Bhone Myat Htut</h3>
                    <p>TNT - 1956</p>
                </div>
                <div class="member">
                    <img src="https://cdn.oneesports.gg/cdn-data/2023/10/Anime_OnePiece_StrawHatPirates_Sanji_PostTimeskip_Wallpaper3-1536x864.jpg" alt="Team Member">
                    <h3>Zaw Lwin Htoo</h3>
                    <p>TNT - 1964</p>
                </div>
                <div class="member">
                    <img src="https://cdn.oneesports.gg/cdn-data/2023/10/Anime_OnePiece_StrawHatPirates_Brook_PostTimeskip_Wallpaper-1536x864.jpg" alt="Team Member">
                    <h3>Ye Myat Aung</h3>
                    <p>TNT - 2099</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Services Section -->
    <section class="section" style="background-color: #FFD700;">
        <div class="container">
            <h2 style="color: white;">Our Services</h2>
            <div class="futuristic-border"></div>
            <p style="color: white;">
                We provide cutting-edge services designed to accelerate your business growth. Explore how we can serve your unique needs.
            </p>

            <div class="services">
                <div class="service-item">
                    <h3>Custom Software Development</h3>
                    <p>We develop innovative software tailored to your business, using the latest technology and practices.</p>
                </div>
                <div class="service-item">
                    <h3>Digital Marketing</h3>
                    <p>Our marketing experts help you grow your brand and reach new audiences using data-driven strategies.</p>
                </div>
                <div class="service-item">
                    <h3>Consulting Services</h3>
                    <p>Our team of consultants provides insightful strategies to help navigate the challenges of your industry.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section class="section" style="background-color: #FF7F50;">
        <div class="container">
            <h2 style="color: white;">Why Us</h2>
            <div class="futuristic-border"></div>
            <p style="color: white;">
                We focus on delivering high-quality, futuristic solutions. Our team is committed to staying at the forefront of technological advancements.
            </p>

            <div class="services">
                <div class="service-item">
                    <h3>Expertise</h3>
                    <p>With years of experience, we bring in-depth knowledge and expertise to deliver exceptional results.</p>
                </div>
                <div class="service-item">
                    <h3>Client-Centric Approach</h3>
                    <p>We listen to your needs and tailor our services to ensure we meet your goals.</p>
                </div>
                <div class="service-item">
                    <h3>Proven Results</h3>
                    <p>We have helped numerous businesses achieve their objectives through our dedicated services.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Mission Section -->
    <section class="section" style="background-color: #FF7F50;">
        <div class="container">
            <h2 style="color: white;">Our Mission</h2>
            <p style="color: white;">
                At Yummify, we are committed to delivering exceptional services with innovation, quality, and dedication. 
                Our mission is to empower businesses with cutting-edge technology solutions tailored to their needs.
            </p>
        </div>
    </section>
    <script differ src="js/script.js"></script>

</body>
</html>