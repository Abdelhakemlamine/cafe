<?php
// ملف: index.php
// قهوة سيرسيف - موقع متعدد اللغات (عربي/فرنسي)

// جلسة لتخزين اللغة المختارة
session_start();

// تحديد اللغة الافتراضية (العربية)
$default_lang = 'ar';

// اللغات المدعومة
$supported_langs = ['ar', 'fr'];

// الحصول على اللغة من الجلسة أو من الرابط أو استخدام الافتراضية
if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_langs)) {
    $current_lang = $_GET['lang'];
    $_SESSION['lang'] = $current_lang;
} elseif (isset($_SESSION['lang']) && in_array($_SESSION['lang'], $supported_langs)) {
    $current_lang = $_SESSION['lang'];
} else {
    $current_lang = $default_lang;
}

// حفظ اللغة الحالية في الجلسة
$_SESSION['lang'] = $current_lang;

// ترجمة النصوص الأساسية
$translations = [
    'ar' => [
        // عام
        'site_title' => 'كافيه سيرسيف - قهوة جزائرية أصيلة',
        'brand_name' => 'قهوة سيرسيف',
        'brand_name_alt' => 'سيرسيف',
        
        // القائمة
        'nav_home' => 'الرئيسية',
        'nav_about' => 'حكايتنا',
        'nav_services' => 'خدماتنا',
        'nav_products' => 'المنتوجات',
        'nav_contact' => 'اتصل بنا',
        
        // الهيدر
        'hero_title' => 'قهوة سيرسيف',
        'hero_subtitle' => 'اكتشف النكهة الجزائرية الأصيلة في قهوتنا، وأجواء دافئة ترحب بيك في وسط مدينة غرداية',
        'hero_btn' => 'شوف منتوجاتنا',
        
        // قسم حكايتنا
        'about_title' => 'حكايتنا',
        'about_lead' => 'سيرسيف تولد من شغف فن القهوة والضيافة الجزائرية التقليدية.',
        'about_text' => 'منذ الافتتاح، حنا نديرو كل جهد باش كل كاس قهوة تحكي قصة، وكل زبون يولي جزء من العائلة. القهوة ديالنا محمصة بالحب، والخدمة ديالنا تعكس قيم الترحيب والكرم تاع الصحراء الجزائرية.',
        'about_feature1_title' => 'جودة أولى',
        'about_feature1_text' => 'حبوب مختارة بعناية من أفضل المزارع',
        'about_feature2_title' => 'مصنوع بالحب',
        'about_feature2_text' => 'كل كاس تحضيرها بشغف على الطريقة الجزائرية',
        
        // قسم الخدمات
        'services_title' => 'الخدمات ديالنا',
        'service1_title' => 'قهوة تقليدية',
        'service1_text' => 'تحميص حرفي لأجود الحبوب من مزارع اليمن وإفريقيا، باش تاخد الطعم الأصيل.',
        'service2_title' => 'حلويات ومرطبات',
        'service2_text' => 'كوك وأ sweets جزائرية، مقروط ولقيمات، كامل تحضير نهارية في دارنا.',
        'service3_title' => 'فضاء للشغل والاجتماعات',
        'service3_text' => 'مكان مريح بوايفي مجاني، تنجم تشتغل أو تجتمع مع صحابك.',
        'service4_title' => 'توصيل سريع',
        'service4_text' => 'نوصلو ليك القهوة والحلويات للدار أو للمكتب في اقرب وقت.',
        'service5_title' => 'مناسبات خاصة',
        'service5_text' => 'ننظمو لك حفلات خاصة، اجتماعات عمل، وأعياد ميلاد في قهوتنا.',
        'service6_title' => 'دروس باريستا',
        'service6_text' => 'تعلم فن تحضير القهوة مع الباريستا المحترفين في دورات مخصصة.',
        
        // قسم المنتوجات
        'products_title' => 'منتوجاتنا',
        'product1_title' => 'اسبريسو كلاسيك',
        'product1_text' => 'اسبريسو غني وقوي، محضر من حبوبنا المميزة محمصة تمام.',
        'product2_title' => 'كابوتشينو سيرسيف',
        'product2_text' => 'كابوتشينو مميز مع رغوة حليب ناعمة ورشة قرفة.',
        'product3_title' => 'لاتيه فاني',
        'product3_text' => 'لاتيه كريمي مع نكهة الفانيليا الطبيعية من مدغشقر.',
        'product4_title' => 'كرواسان تقليدي',
        'product4_text' => 'كرواسان فرنسي مقرمش من برة وناعم من جوة، على حساب الأصول.',
        'product5_title' => 'مافين توت أزرق',
        'product5_text' => 'مافين هش بالتوت الطازج، مكمل مثالي لقهوتك الصباحية.',
        'product6_title' => 'شاي بالنعناع',
        'product6_text' => 'شاي أخضر مغربي تقليدي بالنعناع الطازج، محضر بالطريقة الصحراوية.',
        'order_btn' => 'طلب',
        
        // قسم الاتصال
        'contact_title' => 'تواصل معانا',
        'contact_subtitle' => 'تعال زورنا أو اتصل بينا على خاطر أي استفسار',
        'contact_address_title' => 'العنوان',
        'contact_address_text' => 'ولاية غرداية، وسط المدينة، الجزائر',
        'contact_phone_title' => 'رقم الهاتف',
        'contact_hours_title' => 'مواقيت العمل',
        'contact_hours_text' => 'من السبت الى الخميس: 07:00 - 20:00 بدون انقطاع إن شاء الله',
        
        // الفوتر
        'footer_desc' => 'قهوة جزائرية أصيلة في أجواء دافئة وترحيب صحراوي.',
        'footer_quick_links' => 'روابط سريعة',
        'footer_follow_us' => 'تابعنا',
        'footer_rights' => 'جميع الحقوق محفوظة',
    ],
    'fr' => [
        // عام
        'site_title' => 'Café Circé - Café Algérien Authentique',
        'brand_name' => 'Café Circé',
        'brand_name_alt' => 'Circé',
        
        // القائمة
        'nav_home' => 'Accueil',
        'nav_about' => 'Notre histoire',
        'nav_services' => 'Services',
        'nav_products' => 'Produits',
        'nav_contact' => 'Contact',
        
        // الهيدر
        'hero_title' => 'Café Circé',
        'hero_subtitle' => 'Découvrez la saveur algérienne authentique de notre café, une ambiance chaleureuse vous accueille au centre de Ghardaïa',
        'hero_btn' => 'Voir nos produits',
        
        // قسم حكايتنا
        'about_title' => 'Notre histoire',
        'about_lead' => 'Circé est née de la passion pour l\'art du café et l\'hospitalité algérienne traditionnelle.',
        'about_text' => 'Depuis l\'ouverture, nous mettons tout en œuvre pour que chaque tasse de café raconte une histoire, et chaque client devienne un membre de la famille. Notre café est torréfié avec amour, et notre service reflète les valeurs d\'accueil et de générosité du désert algérien.',
        'about_feature1_title' => 'Qualité premium',
        'about_feature1_text' => 'Grains soigneusement sélectionnés des meilleures plantations',
        'about_feature2_title' => 'Fait avec amour',
        'about_feature2_text' => 'Chaque tasse est préparée avec passion à la manière algérienne',
        
        // قسم الخدمات
        'services_title' => 'Nos services',
        'service1_title' => 'Café traditionnel',
        'service1_text' => 'Torréfaction artisanale des meilleurs grains du Yémen et d\'Afrique, pour une saveur authentique.',
        'service2_title' => 'Pâtisseries et douceurs',
        'service2_text' => 'Gâteaux et douceurs algériens, makrout, lokma, tout est préparé maison chaque jour.',
        'service3_title' => 'Espace travail et réunions',
        'service3_text' => 'Espace confortable avec Wi-Fi gratuit, pour travailler ou se réunir entre amis.',
        'service4_title' => 'Livraison rapide',
        'service4_text' => 'Nous livrons café et pâtisseries à domicile ou au bureau rapidement.',
        'service5_title' => 'Événements privés',
        'service5_text' => 'Organisation de fêtes privées, réunions d\'affaires et anniversaires dans notre café.',
        'service6_title' => 'Cours de barista',
        'service6_text' => 'Apprenez l\'art du café avec nos baristas professionnels lors de cours dédiés.',
        
        // قسم المنتوجات
        'products_title' => 'Nos produits',
        'product1_title' => 'Espresso classique',
        'product1_text' => 'Espresso riche et puissant, préparé à partir de nos grains signatures parfaitement torréfiés.',
        'product2_title' => 'Cappuccino Circé',
        'product2_text' => 'Cappuccino signature avec une mousse de lait onctueuse et une pincée de cannelle.',
        'product3_title' => 'Latte vanille',
        'product3_text' => 'Latte crémeux à la vanille naturelle de Madagascar.',
        'product4_title' => 'Croissant traditionnel',
        'product4_text' => 'Croissant français croustillant à l\'extérieur et moelleux à l\'intérieur, fait selon les règles de l\'art.',
        'product5_title' => 'Muffin aux myrtilles',
        'product5_text' => 'Muffin moelleux aux myrtilles fraîches, parfait pour accompagner votre café matinal.',
        'product6_title' => 'Thé à la menthe',
        'product6_text' => 'Thé vert marocain traditionnel à la menthe fraîche, préparé à la manière saharienne.',
        'order_btn' => 'Commander',
        
        // قسم الاتصال
        'contact_title' => 'Contactez-nous',
        'contact_subtitle' => 'Venez nous rendre visite ou appelez-nous pour toute question',
        'contact_address_title' => 'Adresse',
        'contact_address_text' => 'Wilaya de Ghardaïa, centre-ville, Algérie',
        'contact_phone_title' => 'Téléphone',
        'contact_hours_title' => 'Horaires',
        'contact_hours_text' => 'Samedi à jeudi : 07h00 - 20h00 sans interruption',
        
        // الفوتر
        'footer_desc' => 'Café algérien authentique dans une ambiance chaleureuse et un accueil saharien.',
        'footer_quick_links' => 'Liens rapides',
        'footer_follow_us' => 'Suivez-nous',
        'footer_rights' => 'Tous droits réservés',
    ]
];

// دالة مساعدة للترجمة
function __($key) {
    global $translations, $current_lang;
    return isset($translations[$current_lang][$key]) ? $translations[$current_lang][$key] : $key;
}

// تحديد اتجاه الصفحة
$dir = $current_lang === 'ar' ? 'rtl' : 'ltr';
$text_align = $current_lang === 'ar' ? 'right' : 'left';
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang === 'ar' ? 'ar' : 'fr'; ?>" dir="<?php echo $dir; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo __('site_title'); ?></title>
    <!-- Bootstrap & Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="https://up6.cc/2025/10/175992032090811.jpg">
    <style>
        * {
            font-family: 'Tajawal', sans-serif;
            box-sizing: border-box;
        }
        :root {
            --coffee-brown: #6B4423;
            --coffee-dark: #4A2C17;
            --coffee-light: #D2B48C;
            --cream: #F5F5DC;
            --gold: #DAA520;
            --dza-green: #006C35;
        }
        body {
            overflow-x: hidden;
            direction: <?php echo $dir; ?>;
            text-align: <?php echo $text_align; ?>;
            transition: opacity 0.2s ease;
        }
        /* منع القائمة عند الضغط على الزر الأيمن */
        body {
            -webkit-touch-callout: none;
            -webkit-user-select: none;
            -khtml-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        /* Hero section */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('https://images.unsplash.com/photo-1447933601403-0c6688de566e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2061&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            display: flex;
            align-items: center;
            color: white;
            position: relative;
        }
        .hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
        }
        .hero-content p {
            font-size: 1.4rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
        }
        .btn-coffee {
            background: var(--gold);
            color: white;
            border: none;
            padding: 12px 35px;
            font-size: 1.2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(218, 165, 32, 0.4);
            font-weight: 500;
        }
        .btn-coffee:hover {
            background: var(--coffee-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(218, 165, 32, 0.6);
        }
        /* Navbar */
        .navbar {
            background: rgba(0,0,0,0.9) !important;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .navbar.scrolled {
            background: var(--coffee-dark) !important;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gold) !important;
        }
        .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s ease;
        }
        .nav-link:hover {
            color: var(--gold) !important;
        }
        /* زر اللغة المبدع - مدمج مع شكل الموقع */
        .lang-switch {
            display: inline-flex;
            align-items: center;
            background: rgba(218, 165, 32, 0.15);
            backdrop-filter: blur(5px);
            border: 2px solid var(--gold);
            border-radius: 40px;
            padding: 5px 5px;
            margin-left: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(218,165,32,0.3);
        }
        .lang-switch:hover {
            background: rgba(218, 165, 32, 0.3);
            transform: scale(1.05);
            box-shadow: 0 0 20px var(--gold);
        }
        .lang-option {
            padding: 6px 18px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            color: white;
            letter-spacing: 0.5px;
            text-decoration: none;
        }
        .lang-option i {
            font-size: 1.1rem;
        }
        .lang-option.active {
            background: var(--gold);
            color: #1a1a1a;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .lang-option:not(.active) {
            opacity: 0.8;
        }
        .lang-option:not(.active):hover {
            opacity: 1;
            background: rgba(255,255,255,0.1);
        }
        /* تعديل موضع القائمة مع وجود زر اللغة */
        .navbar .container-fluid, .navbar .container {
            position: relative;
        }
        .navbar-collapse {
            flex-grow: 0;
        }
        .section-title {
            font-size: 2.8rem;
            font-weight: 700;
            color: var(--coffee-dark);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--gold);
            border-radius: 2px;
        }
        .service-card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            height: 100%;
            border: none;
            text-align: center;
        }
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .service-icon {
            font-size: 3.5rem;
            color: var(--gold);
            margin-bottom: 1rem;
        }
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            border: none;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }
        .product-img {
            height: 250px;
            object-fit: cover;
        }
        .product-price {
            color: var(--gold);
            font-size: 1.5rem;
            font-weight: 700;
        }
        .about-section {
            background: linear-gradient(135deg, var(--cream) 0%, #f8f9fa 100%);
            padding: 80px 0;
        }
        .services-section {
            background: white;
            padding: 80px 0;
        }
        .products-section {
            background: linear-gradient(135deg, #f8f9fa 0%, var(--cream) 100%);
            padding: 80px 0;
        }
        .contact-section {
            background: var(--coffee-dark);
            color: white;
            padding: 80px 0;
        }
        .footer {
            background: #1a1a1a;
            color: white;
            padding: 40px 0 20px;
        }
        .social-icons a {
            color: white;
            font-size: 1.8rem;
            margin: 0 12px;
            transition: color 0.3s ease;
        }
        .social-icons a:hover {
            color: var(--gold);
        }
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }
        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
        .floating-coffee {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: var(--gold);
            color: white;
            width: 65px;
            height: 65px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 4px 20px rgba(218, 165, 32, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .floating-coffee:hover {
            background: var(--coffee-dark);
            transform: scale(1.1) rotate(5deg);
        }
        .copyright a {
            color: var(--gold);
            text-decoration: none;
            font-weight: 700;
            transition: color 0.3s;
        }
        .copyright a:hover {
            color: white;
            text-decoration: underline;
        }
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 3rem;
            }
            .hero-content p {
                font-size: 1.2rem;
            }
            .section-title {
                font-size: 2.2rem;
            }
            .lang-switch {
                margin-right: 10px;
                margin-left: 0;
            }
        }
    </style>
</head>
<body oncontextmenu="return false;">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home"><i class="fas fa-coffee"></i> <span class="brand-text"><?php echo __('brand_name'); ?></span></a>
            <!-- زر اللغة المبدع والمطابق لشكل الموقع مع روابط لتغيير اللغة -->
            <div class="lang-switch order-lg-2">
                <a href="?lang=ar" class="lang-option <?php echo $current_lang === 'ar' ? 'active' : ''; ?>" data-lang="ar"><i class="fas fa-mug-hot"></i> AR</a>
                <a href="?lang=fr" class="lang-option <?php echo $current_lang === 'fr' ? 'active' : ''; ?>" data-lang="fr"><i class="fas fa-flag"></i> FR</a>
            </div>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home"><?php echo __('nav_home'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#about"><?php echo __('nav_about'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#services"><?php echo __('nav_services'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#products"><?php echo __('nav_products'); ?></a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact"><?php echo __('nav_contact'); ?></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="hero-content animate-on-scroll">
                        <h1 class="hero-title"><?php echo __('hero_title'); ?></h1>
                        <p class="hero-subtitle"><?php echo __('hero_subtitle'); ?></p>
                        <a href="#products" class="btn btn-coffee"><?php echo __('hero_btn'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 animate-on-scroll <?php echo $current_lang === 'ar' ? 'order-lg-2' : ''; ?>">
                    <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                         alt="داخل مقهى سيرسيف" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6 animate-on-scroll <?php echo $current_lang === 'ar' ? 'order-lg-1' : ''; ?>">
                    <h2 class="section-title text-<?php echo $current_lang === 'ar' ? 'start' : 'start'; ?>"><?php echo __('about_title'); ?></h2>
                    <p class="lead"><?php echo __('about_lead'); ?></p>
                    <p><?php echo __('about_text'); ?></p>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5><i class="fas fa-award text-warning me-2"></i><?php echo __('about_feature1_title'); ?></h5>
                            <p><?php echo __('about_feature1_text'); ?></p>
                        </div>
                        <div class="col-md-6">
                            <h5><i class="fas fa-heart text-warning me-2"></i><?php echo __('about_feature2_title'); ?></h5>
                            <p><?php echo __('about_feature2_text'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="section-title animate-on-scroll"><?php echo __('services_title'); ?></h2>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-coffee"></i></div>
                        <h4><?php echo __('service1_title'); ?></h4>
                        <p><?php echo __('service1_text'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-birthday-cake"></i></div>
                        <h4><?php echo __('service2_title'); ?></h4>
                        <p><?php echo __('service2_text'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-users"></i></div>
                        <h4><?php echo __('service3_title'); ?></h4>
                        <p><?php echo __('service3_text'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-shipping-fast"></i></div>
                        <h4><?php echo __('service4_title'); ?></h4>
                        <p><?php echo __('service4_text'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-calendar-alt"></i></div>
                        <h4><?php echo __('service5_title'); ?></h4>
                        <p><?php echo __('service5_text'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon"><i class="fas fa-graduation-cap"></i></div>
                        <h4><?php echo __('service6_title'); ?></h4>
                        <p><?php echo __('service6_text'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products-section">
        <div class="container">
            <h2 class="section-title animate-on-scroll"><?php echo __('products_title'); ?></h2>
            <div class="row g-4">
                <!-- المنتوجات -->
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="card-img-top product-img" alt="اسبريسو">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo __('product1_title'); ?></h5>
                            <p class="card-text"><?php echo __('product1_text'); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">250 دج</span>
                                <button class="btn btn-coffee btn-sm commander-btn"><?php echo __('order_btn'); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="card-img-top product-img" alt="كابوتشينو">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo __('product2_title'); ?></h5>
                            <p class="card-text"><?php echo __('product2_text'); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">350 دج</span>
                                <button class="btn btn-coffee btn-sm commander-btn"><?php echo __('order_btn'); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1570197788417-0e82375c9371?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="card-img-top product-img" alt="لاتيه فاني">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo __('product3_title'); ?></h5>
                            <p class="card-text"><?php echo __('product3_text'); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">400 دج</span>
                                <button class="btn btn-coffee btn-sm commander-btn"><?php echo __('order_btn'); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="card-img-top product-img" alt="كرواسان">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo __('product4_title'); ?></h5>
                            <p class="card-text"><?php echo __('product4_text'); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">180 دج</span>
                                <button class="btn btn-coffee btn-sm commander-btn"><?php echo __('order_btn'); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="card-img-top product-img" alt="مافين توت">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo __('product5_title'); ?></h5>
                            <p class="card-text"><?php echo __('product5_text'); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">220 دج</span>
                                <button class="btn btn-coffee btn-sm commander-btn"><?php echo __('order_btn'); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 animate-on-scroll">
                    <div class="card product-card">
                        <img src="https://images.unsplash.com/photo-1551024601-bec78aea704b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" class="card-img-top product-img" alt="شاي نعناع">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo __('product6_title'); ?></h5>
                            <p class="card-text"><?php echo __('product6_text'); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-price">200 دج</span>
                                <button class="btn btn-coffee btn-sm commander-btn"><?php echo __('order_btn'); ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center animate-on-scroll">
                    <h2 class="section-title text-white"><?php echo __('contact_title'); ?></h2>
                    <p class="lead mb-5"><?php echo __('contact_subtitle'); ?></p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="text-center">
                        <div class="service-icon text-white"><i class="fas fa-map-marker-alt"></i></div>
                        <h5><?php echo __('contact_address_title'); ?></h5>
                        <p><?php echo __('contact_address_text'); ?></p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="text-center">
                        <div class="service-icon text-white"><i class="fas fa-phone"></i></div>
                        <h5><?php echo __('contact_phone_title'); ?></h5>
                        <p dir="ltr">+213 550 70 61 91</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="text-center">
                        <div class="service-icon text-white"><i class="fas fa-clock"></i></div>
                        <h5><?php echo __('contact_hours_title'); ?></h5>
                        <p><?php echo __('contact_hours_text'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-3">
                    <h5><i class="fas fa-coffee"></i> <?php echo __('brand_name'); ?></h5>
                    <p><?php echo __('footer_desc'); ?></p>
                </div>
                <div class="col-lg-4 mb-3">
                    <h5><?php echo __('footer_quick_links'); ?></h5>
                    <ul class="list-unstyled">
                        <li><a href="#home" class="text-light"><?php echo __('nav_home'); ?></a></li>
                        <li><a href="#about" class="text-light"><?php echo __('nav_about'); ?></a></li>
                        <li><a href="#services" class="text-light"><?php echo __('nav_services'); ?></a></li>
                        <li><a href="#products" class="text-light"><?php echo __('nav_products'); ?></a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-3">
                    <h5><?php echo __('footer_follow_us'); ?></h5>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/abdelhakem.amine/"><i class="fab fa-facebook"></i></a>
                        <a href="https://www.instagram.com/amineabdelhakem?igsh=MWtoMnFtNW1ieHdlcQ=="><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/in/lamine-abdelhakem-6a78a03aa/" target="_blank"><i class="fab fa-linkedin"></i></a>
                        <a href="https://github.com/Abdelhakemlamine" target="_blank"><i class="fab fa-github"></i></a>
                        <a href="https://wa.me/+213550706191"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center copyright">
                <p><?php echo __('footer_rights'); ?> <a href="https://www.abdelhakem-lamine.com" id="hakemLink" onclick="window.open('https://www.abdelhakem-lamine.com', '_blank'); return false;">عبد الحاكم الأمين</a> © 2025</p>
            </div>
        </div>
    </footer>

    <!-- Floating Coffee Button -->
    <div class="floating-coffee" onclick="scrollToTop()">
        <i class="fas fa-coffee"></i>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
        // منع كليك اليمين
        document.addEventListener('contextmenu', e => e.preventDefault());

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        // Animation on scroll
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('animated'); });
        }, observerOptions);
        document.querySelectorAll('.animate-on-scroll').forEach(el => observer.observe(el));

        function scrollToTop() { window.scrollTo({ top: 0, behavior: 'smooth' }); }

        // Commander buttons -> open contact page
        document.querySelectorAll('.commander-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                window.open('https://www.abdelhakem-lamine.com/contact/index.php', '_blank');
            });
        });

        // رابط المحفوظات
        document.getElementById('hakemLink')?.addEventListener('click', function(e) {
            e.preventDefault();
            window.open('https://www.abdelhakem-lamine.com', '_blank');
        });

        // خفوت ظهور سلس
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.3s';
            setTimeout(() => document.body.style.opacity = '1', 50);
        });
    </script>
</body>
</html>