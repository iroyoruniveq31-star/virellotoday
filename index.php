<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virello Today - Fresh Flowers & Floral Arrangements | Local Florist</title>
    <meta name="description" content="Virello Today offers beautiful fresh flowers, custom floral arrangements, wedding bouquets, and seasonal decorations. Expert florists serving the community with passion and creativity since 1987.">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #2c3e50;
            background-color: #fefefe;
        }

        .vt847_header {
            background: linear-gradient(135deg, #e8f5e8 0%, #d4f1d4 100%);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .vt847_nav_container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .vt847_logo {
            font-size: 2.2rem;
            font-weight: bold;
            color: #27ae60;
            text-decoration: none;
        }

        .vt847_nav_menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .vt847_nav_link {
            text-decoration: none;
            color: #2c3e50;
            font-weight: 500;
            transition: color 0.3s ease;
            cursor: pointer;
        }

        .vt847_nav_link:hover {
            color: #27ae60;
        }

        .vt847_hero_section {
            background: linear-gradient(rgba(39, 174, 96, 0.8), rgba(46, 204, 113, 0.8)), url('https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg') center/cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px;
        }

        .vt847_hero_content {
            max-width: 800px;
            padding: 0 2rem;
        }

        .vt847_hero_title {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .vt847_hero_subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .vt847_cta_button {
            background: #e74c3c;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .vt847_cta_button:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .vt847_section_container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 2rem;
        }

        .vt847_about_section {
            background: #f8f9fa;
            padding: 5rem 0;
        }

        .vt847_section_title {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #2c3e50;
        }

        .vt847_about_grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .vt847_about_text {
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .vt847_about_image {
            text-align: center;
        }

        .vt847_about_image img {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .vt847_services_section {
            padding: 5rem 0;
            background: white;
        }

        .vt847_services_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .vt847_service_card {
            background: #fff;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .vt847_service_card:hover {
            transform: translateY(-5px);
        }

        .vt847_service_icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .vt847_service_title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #27ae60;
        }

        .vt847_history_section {
            background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            padding: 5rem 0;
        }

        .vt847_timeline {
            max-width: 800px;
            margin: 0 auto;
        }

        .vt847_timeline_item {
            background: white;
            margin: 2rem 0;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            position: relative;
        }

        .vt847_timeline_year {
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 1rem;
        }

        .vt847_gallery_section {
            padding: 5rem 0;
            background: #ecf0f1;
        }

        .vt847_gallery_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 3rem;
        }

        .vt847_gallery_item {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .vt847_gallery_item:hover {
            transform: scale(1.05);
        }

        .vt847_gallery_item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .vt847_reviews_section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #a8e6cf 0%, #dcedc8 100%);
        }

        .vt847_reviews_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .vt847_review_card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .vt847_review_stars {
            color: #f39c12;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .vt847_review_text {
            font-style: italic;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .vt847_review_author {
            font-weight: bold;
            color: #27ae60;
        }

        .vt847_specialty_section {
            padding: 5rem 0;
            background: #fff;
        }

        .vt847_specialty_grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .vt847_specialty_content {
            padding: 2rem;
        }

        .vt847_specialty_list {
            list-style: none;
            margin-top: 2rem;
        }

        .vt847_specialty_list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .vt847_specialty_list li:before {
            content: "🌸 ";
            margin-right: 0.5rem;
        }

        .vt847_contact_section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
        }

        .vt847_contact_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
            margin-top: 3rem;
        }

        .vt847_contact_card {
            background: rgba(255,255,255,0.1);
            padding: 2rem;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .vt847_contact_title {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .vt847_phone_link {
            color: white;
            text-decoration: none;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .vt847_phone_link:hover {
            text-decoration: underline;
        }

        .vt847_footer {
            background: #2c3e50;
            color: white;
            padding: 3rem 0 1rem;
        }

        .vt847_footer_content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            text-align: center;
        }

        .vt847_footer_links {
            margin: 2rem 0;
        }

        .vt847_footer_link {
            color: white;
            text-decoration: none;
            margin: 0 1rem;
            cursor: pointer;
        }

        .vt847_footer_link:hover {
            text-decoration: underline;
        }

        .vt847_modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .vt847_modal_content {
            background-color: white;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 15px;
            width: 80%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .vt847_close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .vt847_close:hover {
            color: black;
        }

        .vt847_seasonal_section {
            padding: 5rem 0;
            background: linear-gradient(135deg, #fd79a8 0%, #fdcb6e 100%);
        }

        .vt847_seasonal_grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .vt847_seasonal_card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .vt847_seasonal_card:hover {
            transform: translateY(-5px);
        }

        .vt847_seasonal_card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .vt847_seasonal_card_content {
            padding: 1.5rem;
        }

        @media (max-width: 768px) {
            .vt847_nav_menu {
                display: none;
            }
            
            .vt847_hero_title {
                font-size: 2.5rem;
            }
            
            .vt847_about_grid,
            .vt847_specialty_grid {
                grid-template-columns: 1fr;
            }
            
            .vt847_nav_container {
                padding: 0 1rem;
            }
            
            .vt847_section_container {
                padding: 3rem 1rem;
            }
        }
    </style>
</head>
<body>
    <header class="vt847_header">
        <nav class="vt847_nav_container">
            <a href="#home" class="vt847_logo">Virello Today</a>
            <ul class="vt847_nav_menu">
                <li><a href="#home" class="vt847_nav_link">Home</a></li>
                <li><a href="#about" class="vt847_nav_link">About</a></li>
                <li><a href="#services" class="vt847_nav_link">Services</a></li>
                <li><a href="#history" class="vt847_nav_link">Our Story</a></li>
                <li><a href="#gallery" class="vt847_nav_link">Gallery</a></li>
                <li><a href="#seasonal" class="vt847_nav_link">Seasonal</a></li>
                <li><a href="#specialty" class="vt847_nav_link">Specialties</a></li>
                <li><a href="#reviews" class="vt847_nav_link">Reviews</a></li>
                <li><a href="#contact" class="vt847_nav_link">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="vt847_hero_section">
        <div class="vt847_hero_content">
            <h1 class="vt847_hero_title">Virello Today</h1>
            <p class="vt847_hero_subtitle">Creating Beautiful Moments with Fresh Flowers & Artistic Arrangements</p>
            <a href="#contact" class="vt847_cta_button">Get In Touch</a>
        </div>
    </section>

    <section id="about" class="vt847_about_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Welcome to Virello Today</h2>
            <div class="vt847_about_grid">
                <div class="vt847_about_text">
                    <p>At Virello Today, we believe that flowers have the power to transform any moment into something extraordinary. Our passionate team of skilled florists has been serving the community for over three decades, creating stunning floral arrangements that capture the essence of life's most precious moments.</p>
                    <br>
                    <p>From intimate gatherings to grand celebrations, we specialize in crafting unique floral designs that reflect your personal style and vision. Our commitment to using only the freshest, highest quality flowers ensures that every arrangement we create is a masterpiece of natural beauty.</p>
                    <br>
                    <p>We source our flowers from trusted local growers and international suppliers, maintaining the highest standards of freshness and quality. Our team stays current with the latest trends in floral design while honoring traditional techniques passed down through generations.</p>
                </div>
                <div class="vt847_about_image">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Beautiful flower arrangement by Virello Today">
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="vt847_services_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Our Services</h2>
            <div class="vt847_services_grid">
                <div class="vt847_service_card">
                    <div class="vt847_service_icon">💐</div>
                    <h3 class="vt847_service_title">Wedding Florals</h3>
                    <p>Transform your special day with breathtaking bridal bouquets, ceremony decorations, and reception centerpieces that perfectly complement your wedding theme and style.</p>
                </div>
                <div class="vt847_service_card">
                    <div class="vt847_service_icon">🎉</div>
                    <h3 class="vt847_service_title">Event Arrangements</h3>
                    <p>Make your celebrations memorable with custom floral designs for birthdays, anniversaries, corporate events, and special occasions of all kinds.</p>
                </div>
                <div class="vt847_service_card">
                    <div class="vt847_service_icon">🏠</div>
                    <h3 class="vt847_service_title">Home Decorations</h3>
                    <p>Brighten your living space with fresh seasonal arrangements, weekly flower subscriptions, and custom designs that bring nature's beauty indoors.</p>
                </div>
                <div class="vt847_service_card">
                    <div class="vt847_service_icon">💝</div>
                    <h3 class="vt847_service_title">Gift Arrangements</h3>
                    <p>Express your feelings with thoughtfully crafted bouquets and arrangements perfect for birthdays, holidays, sympathy, and just because moments.</p>
                </div>
                <div class="vt847_service_card">
                    <div class="vt847_service_icon">🌱</div>
                    <h3 class="vt847_service_title">Plant Care</h3>
                    <p>Keep your green friends healthy with our plant care services, including repotting, maintenance advice, and seasonal plant selections.</p>
                </div>
                <div class="vt847_service_card">
                    <div class="vt847_service_icon">🚚</div>
                    <h3 class="vt847_service_title">Delivery Service</h3>
                    <p>Convenient same-day delivery throughout the local area ensures your flowers arrive fresh and on time for any occasion.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="history" class="vt847_history_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Our Journey Through Time</h2>
            <div class="vt847_timeline">
                <div class="vt847_timeline_item">
                    <span class="vt847_timeline_year">1987</span>
                    <h3>The Beginning</h3>
                    <p>Maria Virello opened the first small flower shop with just a handful of local flowers and a dream to bring beauty to the community. Starting with basic arrangements, she quickly gained a reputation for her artistic eye and attention to detail.</p>
                </div>
                <div class="vt847_timeline_item">
                    <span class="vt847_timeline_year">1995</span>
                    <h3>Expansion & Growth</h3>
                    <p>Due to increasing demand, we moved to a larger location and expanded our team. We began offering wedding services and established partnerships with local event planners, becoming the go-to florist for special occasions.</p>
                </div>
                <div class="vt847_timeline_item">
                    <span class="vt847_timeline_year">2003</span>
                    <h3>Innovation Era</h3>
                    <p>We introduced modern floral design techniques while maintaining our traditional craftsmanship. Our team attended international workshops and brought fresh, contemporary styles to our classic arrangements.</p>
                </div>
                <div class="vt847_timeline_item">
                    <span class="vt847_timeline_year">2012</span>
                    <h3>Digital Transformation</h3>
                    <p>Embracing technology, we launched our online presence and delivery services. This allowed us to reach more customers while maintaining the personal touch that has always defined our service.</p>
                </div>
                <div class="vt847_timeline_item">
                    <span class="vt847_timeline_year">2020</span>
                    <h3>Community Support</h3>
                    <p>During challenging times, we adapted our services to continue bringing joy to our community. We developed contactless delivery options and created special arrangements to support local healthcare workers.</p>
                </div>
                <div class="vt847_timeline_item">
                    <span class="vt847_timeline_year">2024</span>
                    <h3>Today & Tomorrow</h3>
                    <p>Now in our fourth decade, Virello Today continues to evolve while staying true to our core values of quality, creativity, and community service. We look forward to many more years of creating beautiful moments.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="vt847_gallery_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Our Floral Creations</h2>
            <div class="vt847_gallery_grid">
                <div class="vt847_gallery_item">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Elegant rose arrangement">
                </div>
                <div class="vt847_gallery_item">
                    <img src="https://images.pexels.com/photos/1375849/pexels-photo-1375849.jpeg" alt="Wedding bouquet with white flowers">
                </div>
                <div class="vt847_gallery_item">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Colorful spring arrangement">
                </div>
                <div class="vt847_gallery_item">
                    <img src="https://images.pexels.com/photos/1375849/pexels-photo-1375849.jpeg" alt="Funeral sympathy flowers">
                </div>
                <div class="vt847_gallery_item">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Birthday celebration centerpiece">
                </div>
                <div class="vt847_gallery_item">
                    <img src="https://images.pexels.com/photos/1375849/pexels-photo-1375849.jpeg" alt="Corporate event decoration">
                </div>
            </div>
        </div>
    </section>

    <section id="seasonal" class="vt847_seasonal_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Seasonal Collections</h2>
            <div class="vt847_seasonal_grid">
                <div class="vt847_seasonal_card">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Spring flower collection">
                    <div class="vt847_seasonal_card_content">
                        <h3>Spring Awakening</h3>
                        <p>Fresh tulips, daffodils, and cherry blossoms celebrate the renewal of life. Our spring collection features bright, cheerful colors that bring the joy of the season indoors.</p>
                    </div>
                </div>
                <div class="vt847_seasonal_card">
                    <img src="https://images.pexels.com/photos/1375849/pexels-photo-1375849.jpeg" alt="Summer flower arrangements">
                    <div class="vt847_seasonal_card_content">
                        <h3>Summer Radiance</h3>
                        <p>Vibrant sunflowers, roses, and peonies capture the warmth and energy of summer. Perfect for outdoor events and bringing sunshine to any space.</p>
                    </div>
                </div>
                <div class="vt847_seasonal_card">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Autumn floral designs">
                    <div class="vt847_seasonal_card_content">
                        <h3>Autumn Harvest</h3>
                        <p>Rich oranges, deep reds, and golden yellows reflect the beauty of fall. Our autumn arrangements incorporate seasonal elements like branches and berries.</p>
                    </div>
                </div>
                <div class="vt847_seasonal_card">
                    <img src="https://images.pexels.com/photos/1375849/pexels-photo-1375849.jpeg" alt="Winter holiday arrangements">
                    <div class="vt847_seasonal_card_content">
                        <h3>Winter Elegance</h3>
                        <p>Sophisticated whites, silvers, and deep greens create magical winter arrangements. Perfect for holiday celebrations and winter weddings.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="specialty" class="vt847_specialty_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Our Specialties</h2>
            <div class="vt847_specialty_grid">
                <div class="vt847_specialty_content">
                    <h3>What Makes Us Special</h3>
                    <p>At Virello Today, we pride ourselves on our unique approach to floral design. Our team combines traditional techniques with modern creativity to produce arrangements that are both timeless and contemporary.</p>
                    <ul class="vt847_specialty_list">
                        <li>Hand-selected fresh flowers from trusted suppliers</li>
                        <li>Custom color matching for any event theme</li>
                        <li>Eco-friendly packaging and sustainable practices</li>
                        <li>Same-day delivery within the local area</li>
                        <li>Consultation services for large events</li>
                        <li>Seasonal flower subscriptions</li>
                        <li>Corporate account services</li>
                        <li>Sympathy and funeral arrangements</li>
                        <li>Bridal consultation and wedding planning</li>
                        <li>Plant care and maintenance advice</li>
                    </ul>
                </div>
                <div class="vt847_about_image">
                    <img src="https://images.pexels.com/photos/1070850/pexels-photo-1070850.jpeg" alt="Florist creating custom arrangement">
                </div>
            </div>
        </div>
    </section>

    <section id="reviews" class="vt847_reviews_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">What Our Customers Say</h2>
            <div class="vt847_reviews_grid">
                <div class="vt847_review_card">
                    <div class="vt847_review_stars">★★★★★</div>
                    <p class="vt847_review_text">"Absolutely stunning arrangements! The team at Virello Today created the most beautiful wedding bouquet I could have imagined. Every detail was perfect, and the flowers stayed fresh throughout our entire celebration."</p>
                    <p class="vt847_review_author">- Sarah Mitchell</p>
                </div>
                <div class="vt847_review_card">
                    <div class="vt847_review_stars">★★★★★</div>
                    <p class="vt847_review_text">"I've been using Virello Today for all my corporate events for the past five years. Their professionalism and creativity never cease to amaze me. They always deliver exactly what we need, on time and within budget."</p>
                    <p class="vt847_review_author">- Michael Chen</p>
                </div>
                <div class="vt847_review_card">
                    <div class="vt847_review_stars">★★★★★</div>
                    <p class="vt847_review_text">"The sympathy arrangement they created for my grandmother's service was both beautiful and respectful. The team was so understanding and helped us through a difficult time with their compassionate service."</p>
                    <p class="vt847_review_author">- Jennifer Rodriguez</p>
                </div>
                <div class="vt847_review_card">
                    <div class="vt847_review_stars">★★★★★</div>
                    <p class="vt847_review_text">"Their seasonal subscription service has transformed my home! Every week I receive the most gorgeous fresh flowers that brighten up my entire living space. The variety and quality are exceptional."</p>
                    <p class="vt847_review_author">- David Thompson</p>
                </div>
                <div class="vt847_review_card">
                    <div class="vt847_review_stars">★★★★★</div>
                    <p class="vt847_review_text">"I surprised my wife with an anniversary arrangement from Virello Today, and she was absolutely thrilled! The attention to detail and artistic flair made it truly special. Will definitely order again!"</p>
                    <p class="vt847_review_author">- Robert Johnson</p>
                </div>
                <div class="vt847_review_card">
                    <div class="vt847_review_stars">★★★★★</div>
                    <p class="vt847_review_text">"As an event planner, I work with many florists, but Virello Today consistently exceeds expectations. Their creativity, reliability, and customer service make them my go-to choice for all events."</p>
                    <p class="vt847_review_author">- Amanda Foster</p>
                </div>
            </div>
        </div>
    </section>

        <section id="contact" class="vt847_contact_section">
        <div class="vt847_section_container">
            <h2 class="vt847_section_title">Get In Touch</h2>
            <div class="vt847_contact_grid">
                <div class="vt847_contact_card">
                    <h3 class="vt847_contact_title">Visit Our Shop</h3>
                    <p>1247 Blossom Avenue<br>
                    Garden District<br>
                    Springfield, IL 62701</p>
                    <p><strong>Hours:</strong><br>
                    Monday - Friday: 8:00 AM - 7:00 PM<br>
                    Saturday: 8:00 AM - 6:00 PM<br>
                    Sunday: 10:00 AM - 4:00 PM</p>
                </div>
                <div class="vt847_contact_card">
                    <h3 class="vt847_contact_title">Call Us Today</h3>
                    <p>For orders and consultations:</p>
                    <a href="tel:+15559823456" class="vt847_phone_link">(555) 982-3456</a>
                    <br><br>
                    <p>Emergency/Same Day Orders:</p>
                    <a href="tel:+15559823457" class="vt847_phone_link">(555) 982-3457</a>
                    <br><br>
                    <p>Wedding Consultations:</p>
                    <a href="tel:+15559823458" class="vt847_phone_link">(555) 982-3458</a>
                </div>
                <div class="vt847_contact_card">
                    <h3 class="vt847_contact_title">Email & Online</h3>
                    <p><strong>General Inquiries:</strong><br>
                    info@virellotoday.com</p>
                    <p><strong>Wedding Services:</strong><br>
                    weddings@virellotoday.com</p>
                    <p><strong>Corporate Events:</strong><br>
                    corporate@virellotoday.com</p>
                    <p><strong>Customer Service:</strong><br>
                    support@virellotoday.com</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="vt847_footer">
        <div class="vt847_footer_content">
            <h3>Virello Today - Fresh Flowers & Floral Arrangements</h3>
            <p>Creating beautiful moments since 1987</p>
            
            <div class="vt847_footer_links">
                <a href="#" class="vt847_footer_link" onclick="openModal('privacy')">Privacy Policy</a>
                <a href="#" class="vt847_footer_link" onclick="openModal('terms')">Terms of Service</a>
                <a href="#contact" class="vt847_footer_link">Contact Us</a>
                <a href="#about" class="vt847_footer_link">About</a>
            </div>
            
            <div class="vt847_contact_info">
                <p>📍 1247 Blossom Avenue, Garden District, Springfield, IL 62701</p>
                <p>📞 <a href="tel:+15559823456" class="vt847_phone_link">(555) 982-3456</a></p>
                <p>✉️ info@virellotoday.com</p>
            </div>
            
            <p>© 2024 Virello Today. All rights reserved.</p>
        </div>
    </footer>

    <!-- Privacy Policy Modal -->
    <div id="privacyModal" class="vt847_modal">
        <div class="vt847_modal_content">
            <span class="vt847_close" onclick="closeModal('privacy')">×</span>
            <h2>Privacy Policy</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Information We Collect</h3>
            <p>At Virello Today, we collect information you provide directly to us, such as when you place an order, create an account, or contact us for customer service. This may include your name, email address, phone number, delivery address, and payment information.</p>
            
            <h3>How We Use Your Information</h3>
            <p>We use the information we collect to:</p>
            <ul>
                <li>Process and fulfill your flower orders</li>
                <li>Communicate with you about your orders and deliveries</li>
                <li>Provide customer service and support</li>
                <li>Send you promotional materials (with your consent)</li>
                <li>Improve our services and website functionality</li>
            </ul>
            
            <h3>Information Sharing</h3>
            <p>We do not sell, trade, or otherwise transfer your personal information to third parties except as described in this policy. We may share your information with trusted service providers who assist us in operating our website and conducting our business, provided they agree to keep this information confidential.</p>
            
            <h3>Data Security</h3>
            <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.</p>
            
            <h3>Cookies</h3>
            <p>Our website may use cookies to enhance your experience. You can choose to disable cookies through your browser settings, though this may affect website functionality.</p>
            
            <h3>Contact Information</h3>
            <p>If you have questions about this Privacy Policy, please contact us at:</p>
            <p>Email: privacy@virellotoday.com<br>
            Phone: (555) 982-3456<br>
            Address: 1247 Blossom Avenue, Garden District, Springfield, IL 62701</p>
        </div>
    </div>

    <!-- Terms of Service Modal -->
    <div id="termsModal" class="vt847_modal">
        <div class="vt847_modal_content">
            <span class="vt847_close" onclick="closeModal('terms')">×</span>
            <h2>Terms of Service</h2>
            <p><strong>Effective Date:</strong> January 1, 2024</p>
            
            <h3>Acceptance of Terms</h3>
            <p>By using Virello Today's services, you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use our services.</p>
            
            <h3>Services</h3>
            <p>Virello Today provides floral arrangement services, including but not limited to wedding flowers, event decorations, sympathy arrangements, and delivery services. All services are subject to availability.</p>
            
            <h3>Orders and Payment</h3>
            <p>All orders are subject to acceptance by Virello Today. We reserve the right to refuse or cancel any order at our discretion. Payment is due at the time of order unless other arrangements have been made for corporate accounts.</p>
            
            <h3>Delivery</h3>
            <p>We make every effort to deliver orders on the requested date and time. However, delivery times are estimates and not guarantees. We are not liable for delays caused by weather, traffic, or other circumstances beyond our control.</p>
            
            <h3>Product Quality</h3>
            <p>We guarantee the freshness and quality of our flowers at the time of delivery. Due to the natural nature of flowers, some variation in appearance from photos is normal and expected.</p>
            
            <h3>Cancellations and Refunds</h3>
            <p>Orders may be cancelled up to 24 hours before the scheduled delivery date for a full refund. Same-day orders cannot be cancelled once confirmed. Refunds for quality issues will be handled on a case-by-case basis.</p>
            
            <h3>Liability</h3>
            <p>Virello Today's liability is limited to the cost of the floral arrangement. We are not responsible for consequential damages or losses resulting from delayed or failed deliveries.</p>
            
            <h3>Intellectual Property</h3>
            <p>All content on our website, including images, text, and designs, is the property of Virello Today and is protected by copyright laws.</p>
            
            <h3>Contact Information</h3>
            <p>For questions about these Terms of Service, contact us at:</p>
            <p>Email: legal@virellotoday.com<br>
            Phone: (555) 982-3456<br>
            Address: 1247 Blossom Avenue, Garden District, Springfield, IL 62701</p>
        </div>
    </div>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Modal functions
        function openModal(type) {
            const modal = document.getElementById(type + 'Modal');
            if (modal) {
                modal.style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(type) {
            const modal = document.getElementById(type + 'Modal');
            if (modal) {
                modal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modals = document.querySelectorAll('.vt847_modal');
            modals.forEach(modal => {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }

        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Fade in animation for sections
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Apply animation to service cards and review cards
            document.querySelectorAll('.vt847_service_card, .vt847_review_card, .vt847_timeline_item').forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });

            // Header background change on scroll
            window.addEventListener('scroll', function() {
                const header = document.querySelector('.vt847_header');
                if (window.scrollY > 100) {
                    header.style.background = 'rgba(232, 245, 232, 0.95)';
                    header.style.backdropFilter = 'blur(10px)';
                } else {
                    header.style.background = 'linear-gradient(135deg, #e8f5e8 0%, #d4f1d4 100%)';
                    header.style.backdropFilter = 'none';
                }
            });
        });

        // Add click tracking for Google Ads (placeholder function)
        function trackClick(element, action) {
            // This would integrate with Google Analytics or Google Ads tracking
            console.log('Tracking click:', element, action);
        }

        // Add event listeners for tracking
        document.querySelectorAll('.vt847_cta_button, .vt847_phone_link').forEach(element => {
            element.addEventListener('click', function() {
                trackClick(this, 'conversion_action');
            });
        });
    </script>
</body>
</html>

