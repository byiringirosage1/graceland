-- ============================================================
-- Graceland Tourism - Seed Data
-- ============================================================
USE graceland_tourism;

-- Roles
INSERT INTO roles (name, slug, description) VALUES
('Super Administrator', 'super-admin', 'Full system access'),
('Administrator', 'admin', 'Administrative access'),
('Manager', 'manager', 'Operations management'),
('Accountant', 'accountant', 'Financial management'),
('Tour Guide', 'tour-guide', 'Guide portal access'),
('Content Manager', 'content-manager', 'CMS and content'),
('Customer', 'customer', 'Customer account'),
('Guest', 'guest', 'Guest access');

-- Permissions (sample core set)
INSERT INTO permissions (name, slug, module) VALUES
('View Dashboard', 'dashboard.view', 'dashboard'),
('Manage Users', 'users.manage', 'users'),
('Manage Roles', 'roles.manage', 'roles'),
('Manage Destinations', 'destinations.manage', 'destinations'),
('Manage Packages', 'packages.manage', 'packages'),
('Manage Bookings', 'bookings.manage', 'bookings'),
('Manage Payments', 'payments.manage', 'payments'),
('Manage Accommodations', 'accommodations.manage', 'accommodations'),
('Manage Blog', 'blog.manage', 'blog'),
('Manage Gallery', 'gallery.manage', 'gallery'),
('Manage FAQs', 'faqs.manage', 'faqs'),
('Manage Reviews', 'reviews.manage', 'reviews'),
('Manage Settings', 'settings.manage', 'settings'),
('Manage Coupons', 'coupons.manage', 'coupons'),
('View Reports', 'reports.view', 'reports'),
('Manage Employees', 'employees.manage', 'employees'),
('Manage Guides', 'guides.manage', 'guides'),
('Manage Fleet', 'fleet.manage', 'fleet'),
('Manage Newsletter', 'newsletter.manage', 'newsletter'),
('View Audit Logs', 'audit.view', 'audit');

-- Super admin gets all permissions
INSERT INTO role_permissions (role_id, permission_id)
SELECT 1, id FROM permissions;

-- Admin gets most
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE slug NOT IN ('roles.manage', 'audit.view');

-- Languages
INSERT INTO languages (code, name, native_name, direction, is_default, is_active, sort_order) VALUES
('en', 'English', 'English', 'ltr', 1, 1, 1),
('fr', 'French', 'Français', 'ltr', 0, 1, 2),
('rw', 'Kinyarwanda', 'Ikinyarwanda', 'ltr', 0, 1, 3),
('es', 'Spanish', 'Español', 'ltr', 0, 1, 4),
('de', 'German', 'Deutsch', 'ltr', 0, 1, 5),
('ar', 'Arabic', 'العربية', 'rtl', 0, 1, 6);

-- Currencies
INSERT INTO currencies (code, name, symbol, exchange_rate, is_default, is_active) VALUES
('USD', 'US Dollar', '$', 1.000000, 1, 1),
('EUR', 'Euro', '€', 0.920000, 0, 1),
('RWF', 'Rwandan Franc', 'FRw', 1300.000000, 0, 1),
('GBP', 'British Pound', '£', 0.790000, 0, 1),
('KES', 'Kenyan Shilling', 'KSh', 129.000000, 0, 1);

-- Super Admin user (password: password)
INSERT INTO users (uuid, role_id, first_name, last_name, email, password, email_verified_at, status, referral_code) VALUES
(UUID(), 1, 'System', 'Admin', 'admin@gracelandtourism.com', '$2y$10$mm9qiZbx.E6dNx52kOXGJOzcgIrG6quJVFLN/L6GkrH7Xd3I/BkOO', NOW(), 'active', 'ADMIN001');

-- Demo customer (password: password)
INSERT INTO users (uuid, role_id, first_name, last_name, email, password, phone, country, email_verified_at, status, referral_code, loyalty_points) VALUES
(UUID(), 7, 'Jean', 'Uwimana', 'customer@example.com', '$2y$10$mm9qiZbx.E6dNx52kOXGJOzcgIrG6quJVFLN/L6GkrH7Xd3I/BkOO', '+250788123456', 'Rwanda', NOW(), 'active', 'CUST0001', 150);

-- Categories
INSERT INTO categories (type, name, slug, description, icon, sort_order) VALUES
('safari', 'Luxury Safaris', 'luxury-safaris', 'Premium safari experiences', 'fa-crown', 1),
('safari', 'Budget Safaris', 'budget-safaris', 'Affordable safari adventures', 'fa-wallet', 2),
('safari', 'Family Safaris', 'family-safaris', 'Family-friendly wildlife tours', 'fa-users', 3),
('safari', 'Adventure Tours', 'adventure-tours', 'Thrilling outdoor adventures', 'fa-mountain', 4),
('safari', 'Bird Watching', 'bird-watching', 'Ornithology tours', 'fa-dove', 5),
('safari', 'Gorilla Trekking', 'gorilla-trekking', 'Mountain gorilla encounters', 'fa-paw', 6),
('safari', 'Chimpanzee Trekking', 'chimpanzee-trekking', 'Chimpanzee tracking', 'fa-monkey', 7),
('safari', 'Hiking', 'hiking', 'Mountain and trail hiking', 'fa-person-hiking', 8),
('safari', 'Camping', 'camping', 'Wilderness camping', 'fa-campground', 9),
('safari', 'Cultural Tours', 'cultural-tours', 'Local culture immersion', 'fa-landmark', 10),
('safari', 'Photography Tours', 'photography-tours', 'Wildlife photography', 'fa-camera', 11),
('safari', 'Private Tours', 'private-tours', 'Exclusive private experiences', 'fa-user-tie', 12),
('safari', 'Group Tours', 'group-tours', 'Shared group adventures', 'fa-people-group', 13),
('experience', 'Hot Air Balloon', 'hot-air-balloon', 'Sunrise balloon safaris', 'fa-hot-air-balloon', 1),
('experience', 'Lake Kivu', 'lake-kivu', 'Lake Kivu experiences', 'fa-water', 2),
('experience', 'Volcano Hiking', 'volcano-hiking', 'Volcano National Park hikes', 'fa-volcano', 3),
('experience', 'Canopy Walk', 'canopy-walk', 'Nyungwe canopy walkway', 'fa-tree', 4),
('experience', 'Coffee Tours', 'coffee-tours', 'Rwandan coffee experiences', 'fa-mug-hot', 5),
('experience', 'Tea Plantation', 'tea-plantation', 'Tea estate visits', 'fa-leaf', 6),
('experience', 'Local Villages', 'local-villages', 'Village cultural visits', 'fa-house', 7),
('experience', 'Museums', 'museums', 'Museum and heritage', 'fa-building-columns', 8),
('experience', 'Wildlife', 'wildlife', 'Wildlife encounters', 'fa-hippo', 9),
('experience', 'Night Life', 'night-life', 'Kigali nightlife', 'fa-moon', 10),
('experience', 'Luxury Experiences', 'luxury-experiences', 'Premium luxury activities', 'fa-gem', 11),
('blog', 'Travel Tips', 'travel-tips', 'Essential travel advice', 'fa-lightbulb', 1),
('blog', 'Visa Information', 'visa-information', 'Visa and entry requirements', 'fa-passport', 2),
('blog', 'Safety', 'safety', 'Travel safety guides', 'fa-shield-halved', 3),
('blog', 'Travel News', 'travel-news', 'Latest travel news', 'fa-newspaper', 4),
('blog', 'Photography', 'photography', 'Travel photography tips', 'fa-camera', 5),
('blog', 'Food', 'food', 'Rwandan cuisine', 'fa-utensils', 6),
('blog', 'Culture', 'culture', 'Culture and traditions', 'fa-masks-theater', 7),
('blog', 'Wildlife', 'wildlife-blog', 'Wildlife stories', 'fa-paw', 8),
('blog', 'Events', 'events', 'Events and festivals', 'fa-calendar', 9),
('gallery', 'Images', 'images', 'Photo gallery', 'fa-image', 1),
('gallery', 'Videos', 'videos', 'Video gallery', 'fa-video', 2),
('gallery', 'Drone Footage', 'drone-footage', 'Aerial drone videos', 'fa-drone', 3),
('gallery', 'Virtual Tour', 'virtual-tour', '360° virtual tours', 'fa-vr-cardboard', 4),
('package', 'Day Tours', 'day-tours', 'Single day experiences', 'fa-sun', 1),
('package', 'Multi-Day Tours', 'multi-day-tours', 'Extended tour packages', 'fa-calendar-days', 2),
('package', 'Honeymoon', 'honeymoon', 'Romantic getaways', 'fa-heart', 3);

-- Destinations
INSERT INTO destinations (uuid, name, slug, country, region, short_description, description, hero_image, thumbnail, latitude, longitude, climate, best_season, weather_info, activities, is_featured, is_active, sort_order, meta_title, meta_description) VALUES
(UUID(), 'Volcanoes National Park', 'volcanoes-national-park', 'Rwanda', 'Northern Province',
 'Home to the endangered mountain gorillas and dramatic volcanic landscapes.',
 '<p>Volcanoes National Park is Rwanda''s most iconic destination, protecting five of the eight volcanoes in the Virunga Mountains. It is world-famous for mountain gorilla trekking and golden monkey tracking. The park offers spectacular hiking, rich biodiversity, and unforgettable wildlife encounters in the heart of Africa''s Great Lakes region.</p>',
 '/assets/images/destinations/volcanoes-hero.jpg', '/assets/images/destinations/volcanoes-thumb.jpg',
 -1.48000000, 29.50000000, 'Cool highland', 'June–September & December–February',
 'Temperatures range from 10°C to 20°C. Rainy seasons are March–May and October–November.',
 '["Gorilla Trekking","Golden Monkey Tracking","Volcano Hiking","Bird Watching","Cultural Village Visits"]',
 1, 1, 1, 'Volcanoes National Park Rwanda | Gorilla Trekking', 'Explore Volcanoes National Park – mountain gorilla trekking, volcano hiking, and golden monkeys in Rwanda.'),
(UUID(), 'Akagera National Park', 'akagera-national-park', 'Rwanda', 'Eastern Province',
 'Rwanda''s Big Five safari destination with savannah plains and lakes.',
 '<p>Akagera National Park is Rwanda''s only savannah park and home to the Big Five – lion, leopard, elephant, buffalo, and rhino. Stretching along the border with Tanzania, it features rolling plains, woodland, swamp, and the vast Lake Ihema. Boat safaris, game drives, and night drives make this a complete safari experience.</p>',
 '/assets/images/destinations/akagera-hero.jpg', '/assets/images/destinations/akagera-thumb.jpg',
 -1.87000000, 30.71000000, 'Warm savannah', 'June–September & December–February',
 'Warmer than the highlands, 20°C–32°C. Dry seasons offer best wildlife viewing.',
 '["Game Drives","Boat Safari","Bird Watching","Night Drives","Fishing"]',
 1, 1, 2, 'Akagera National Park | Big Five Safari Rwanda', 'Discover Akagera National Park – Big Five safaris, boat cruises on Lake Ihema, and rich birdlife.'),
(UUID(), 'Nyungwe Forest National Park', 'nyungwe-forest', 'Rwanda', 'Western/Southern Province',
 'Ancient rainforest with chimpanzees, canopy walkway, and 300+ bird species.',
 '<p>Nyungwe is one of Africa''s oldest and most biodiverse rainforests. Trek for chimpanzees, walk the famous canopy walkway suspended 50 meters above the forest floor, and spot colobus monkeys and rare birds. Waterfalls, hiking trails, and tea plantations surround this pristine wilderness.</p>',
 '/assets/images/destinations/nyungwe-hero.jpg', '/assets/images/destinations/nyungwe-thumb.jpg',
 -2.48000000, 29.25000000, 'Cool rainforest', 'June–September',
 'Cool and humid, 10°C–20°C year-round with frequent mist and rain.',
 '["Chimpanzee Trekking","Canopy Walk","Colobus Tracking","Bird Watching","Waterfall Hikes"]',
 1, 1, 3, 'Nyungwe Forest National Park | Chimpanzee Trekking', 'Experience Nyungwe Forest – chimpanzee trekking, canopy walkway, and pristine rainforest adventures.'),
(UUID(), 'Lake Kivu', 'lake-kivu', 'Rwanda', 'Western Province',
 'Africa''s most beautiful lake – beaches, islands, and lakeside luxury.',
 '<p>Lake Kivu, one of Africa''s Great Lakes, offers serene beaches, island hopping, kayaking, and some of Rwanda''s finest lakeside lodges. Cities like Gisenyi (Rubavu) and Kibuye (Karongi) provide water sports, fish restaurants, and spectacular sunsets over the Congo border.</p>',
 '/assets/images/destinations/kivu-hero.jpg', '/assets/images/destinations/kivu-thumb.jpg',
 -2.05000000, 29.20000000, 'Warm tropical', 'Year-round',
 'Pleasant 18°C–28°C with refreshing lake breezes.',
 '["Beach Relaxation","Kayaking","Island Hopping","Boat Cruises","Coffee Tours"]',
 1, 1, 4, 'Lake Kivu Rwanda | Beaches & Lakeside Escapes', 'Relax at Lake Kivu – beaches, island hopping, kayaking, and luxury lakeside lodges in Rwanda.'),
(UUID(), 'Kigali', 'kigali', 'Rwanda', 'Kigali City',
 'Africa''s cleanest capital – culture, cuisine, and urban experiences.',
 '<p>Kigali is Rwanda''s vibrant capital, known for its cleanliness, safety, and thriving arts scene. Visit the Kigali Genocide Memorial, explore local markets, enjoy world-class restaurants, and experience nightlife. It is the perfect gateway to all of Rwanda''s national parks.</p>',
 '/assets/images/destinations/kigali-hero.jpg', '/assets/images/destinations/kigali-thumb.jpg',
 -1.94410000, 30.06190000, 'Mild highland', 'Year-round',
 'Pleasant 15°C–28°C throughout the year.',
 '["City Tours","Museums","Markets","Nightlife","Coffee Culture"]',
 1, 1, 5, 'Kigali City Guide | Rwanda Capital Tourism', 'Explore Kigali – memorials, markets, cuisine, and urban culture in Africa''s cleanest capital.');

-- Packages
INSERT INTO packages (uuid, destination_id, category_id, title, slug, short_description, description, itinerary, accommodation, meals, transport, included, excluded, cancellation_policy, price, discount_price, discount_percent, duration_days, duration_nights, difficulty, max_guests, hero_image, thumbnail, package_type, safari_type, is_featured, is_popular, is_active, average_rating, review_count) VALUES
(UUID(), 1, 6, 'Mountain Gorilla Trekking Experience', 'mountain-gorilla-trekking',
 'Once-in-a-lifetime encounter with mountain gorillas in Volcanoes National Park.',
 '<p>Trek through bamboo forests to spend a magical hour with a family of endangered mountain gorillas. This premium experience includes permit, expert guide, and luxury lodge stay.</p>',
 '<h3>Day 1</h3><p>Arrive Kigali, transfer to Volcanoes region, lodge check-in, briefing.</p><h3>Day 2</h3><p>Gorilla trekking, golden monkey option, celebration dinner.</p><h3>Day 3</h3><p>Cultural village visit, return to Kigali.</p>',
 'Luxury lodge near Volcanoes National Park',
 'Full board (breakfast, lunch, dinner)',
 'Private 4x4 vehicle with driver-guide',
 'Gorilla permit, lodge, meals, transport, park fees, guide',
 'International flights, visa, travel insurance, tips, personal expenses',
 'Free cancellation up to 30 days before. 50% refund 15–29 days. No refund within 14 days. Permits non-refundable.',
 1899.00, 1699.00, 11, 3, 2, 'moderate', 8,
 '/assets/images/packages/gorilla-hero.jpg', '/assets/images/packages/gorilla-thumb.jpg',
 'safari', 'gorilla-trekking', 1, 1, 1, 4.95, 48),
(UUID(), 2, 1, 'Akagera Big Five Luxury Safari', 'akagera-big-five-safari',
 'Three-day luxury safari to see Rwanda''s Big Five in Akagera National Park.',
 '<p>Game drives, boat safari on Lake Ihema, and night drives in search of lions, elephants, rhinos, and more. Stay in a luxury tented camp overlooking the park.</p>',
 '<h3>Day 1</h3><p>Kigali to Akagera, afternoon game drive.</p><h3>Day 2</h3><p>Full-day game drive, boat safari, night drive.</p><h3>Day 3</h3><p>Morning game drive, return to Kigali.</p>',
 'Luxury tented camp inside/near Akagera',
 'Full board',
 'Private safari vehicle',
 'Park fees, accommodation, meals, game drives, boat safari',
 'Flights, visa, insurance, drinks, tips',
 'Free cancellation 21+ days before. 50% within 7–20 days.',
 1299.00, NULL, NULL, 3, 2, 'easy', 6,
 '/assets/images/packages/akagera-safari-hero.jpg', '/assets/images/packages/akagera-safari-thumb.jpg',
 'safari', 'luxury-safaris', 1, 1, 1, 4.88, 32),
(UUID(), 3, 7, 'Nyungwe Chimpanzee & Canopy Adventure', 'nyungwe-chimpanzee-canopy',
 'Track chimpanzees and walk the famous Nyungwe canopy walkway.',
 '<p>An unforgettable rainforest adventure combining chimpanzee trekking with the 160-meter canopy walkway suspended above the forest.</p>',
 '<h3>Day 1</h3><p>Transfer to Nyungwe, evening nature walk.</p><h3>Day 2</h3><p>Chimpanzee trekking, canopy walk, colobus monkeys.</p><h3>Day 3</h3><p>Waterfall hike or tea plantation, return.</p>',
 'Forest lodge near Nyungwe',
 'Full board',
 'Private vehicle',
 'Chimp permit, canopy walk, lodge, meals, transport',
 'Flights, visa, insurance, tips',
 'Standard 21-day cancellation policy applies.',
 999.00, 899.00, 10, 3, 2, 'moderate', 10,
 '/assets/images/packages/nyungwe-hero.jpg', '/assets/images/packages/nyungwe-thumb.jpg',
 'safari', 'chimpanzee-trekking', 1, 1, 1, 4.82, 27),
(UUID(), 4, 15, 'Lake Kivu Weekend Escape', 'lake-kivu-weekend',
 'Relaxing lakeside getaway with beaches, kayaking, and island hopping.',
 '<p>Unwind on the shores of Lake Kivu with water activities, coffee tours, and stunning sunsets.</p>',
 '<h3>Day 1</h3><p>Arrive Rubavu, beach time, sunset cruise.</p><h3>Day 2</h3><p>Kayaking, island visit, coffee cooperative.</p>',
 'Lakeside boutique hotel',
 'Breakfast and dinner',
 'Private transfer',
 'Accommodation, transfers, activities as listed',
 'Lunch, drinks, personal expenses',
 'Free cancellation 7+ days before.',
 449.00, NULL, NULL, 2, 1, 'easy', 12,
 '/assets/images/packages/kivu-hero.jpg', '/assets/images/packages/kivu-thumb.jpg',
 'experience', 'lake-kivu', 1, 0, 1, 4.75, 19),
(UUID(), 5, 38, 'Kigali City & Cultural Tour', 'kigali-city-cultural-tour',
 'Discover Kigali''s history, markets, memorials, and culinary scene in one day.',
 '<p>A thoughtfully curated city tour covering the Genocide Memorial, local markets, craft centers, and a tasting of Rwandan cuisine.</p>',
 '<h3>Morning</h3><p>Kigali Genocide Memorial, craft village.</p><h3>Afternoon</h3><p>Kimironko Market, lunch, Inema Arts Center.</p>',
 'N/A – day tour',
 'Lunch included',
 'Private vehicle with guide',
 'Guide, transport, lunch, entrance fees',
 'Personal shopping, tips',
 'Free cancellation 48 hours before.',
 89.00, NULL, NULL, 1, 0, 'easy', 15,
 '/assets/images/packages/kigali-tour-hero.jpg', '/assets/images/packages/kigali-tour-thumb.jpg',
 'tour', NULL, 0, 1, 1, 4.90, 56);

-- Accommodations
INSERT INTO accommodations (uuid, destination_id, name, slug, type, star_rating, short_description, description, amenities, address, latitude, longitude, price_from, hero_image, thumbnail, is_featured, is_active, average_rating) VALUES
(UUID(), 1, 'Virunga Lodge', 'virunga-lodge', 'lodge', 5,
 'Eco-luxury lodge with volcano views near gorilla trekking.',
 '<p>Perched on a ridge overlooking lakes and volcanoes, Virunga Lodge offers unmatched views and refined eco-luxury accommodation.</p>',
 '["WiFi","Restaurant","Bar","Spa","Fireplace","Game Viewing","Laundry"]',
 'Burera District, Northern Province', -1.45000000, 29.68000000, 650.00,
 '/assets/images/hotels/virunga-lodge.jpg', '/assets/images/hotels/virunga-thumb.jpg', 1, 1, 4.92),
(UUID(), 2, 'Magashi Camp', 'magashi-camp', 'lodge', 5,
 'Exclusive Wilderness Safaris camp inside Akagera National Park.',
 '<p>Intimate luxury tented camp on the shores of Lake Rwanyakazingain Akagera with outstanding wildlife viewing.</p>',
 '["WiFi","Restaurant","Bar","Game Drives","Boat Safari","Pool"]',
 'Akagera National Park', -1.75000000, 30.65000000, 580.00,
 '/assets/images/hotels/magashi.jpg', '/assets/images/hotels/magashi-thumb.jpg', 1, 1, 4.95),
(UUID(), 4, 'Lake Kivu Serena Hotel', 'lake-kivu-serena', 'resort', 4,
 'Lakeside resort with private beach in Rubavu.',
 '<p>Comfortable resort hotel on the shores of Lake Kivu with pool, spa, and water sports.</p>',
 '["WiFi","Pool","Spa","Restaurant","Beach","Conference"]',
 'Gisenyi, Rubavu', -1.70000000, 29.26000000, 180.00,
 '/assets/images/hotels/serena-kivu.jpg', '/assets/images/hotels/serena-thumb.jpg', 1, 1, 4.60);

-- FAQs
INSERT INTO faqs (category, question, answer, sort_order) VALUES
('general', 'Do I need a visa to visit Rwanda?', 'Most nationalities can obtain a visa on arrival or apply for an e-visa online at www.migration.gov.rw. An East Africa Tourist Visa is also available covering Rwanda, Kenya, and Uganda.', 1),
('general', 'When is the best time to visit Rwanda?', 'The dry seasons (June–September and December–February) are ideal for gorilla trekking and safari. Rwanda is a year-round destination with a mild climate.', 2),
('booking', 'How do I book a tour with Graceland Tourism?', 'You can book online through our website, contact us via WhatsApp, email, or phone. Our booking wizard guides you step by step.', 3),
('booking', 'What is your cancellation policy?', 'Policies vary by package. Generally, free cancellation is available 21–30 days before travel. Gorilla and chimpanzee permits are non-refundable.', 4),
('safaris', 'Are gorilla trekking permits included?', 'Yes, our gorilla trekking packages include the official Rwanda Development Board (RDB) permit unless stated otherwise.', 5),
('safaris', 'What fitness level is required for gorilla trekking?', 'Treks can last 2–8 hours on steep, muddy trails. Moderate fitness is recommended. Porters are available for hire.', 6),
('payments', 'What payment methods do you accept?', 'We accept Stripe, PayPal, Visa, Mastercard, MTN Mobile Money, Airtel Money, bank transfer, and cash.', 7),
('safety', 'Is Rwanda safe for tourists?', 'Rwanda is one of Africa''s safest countries with low crime rates and excellent tourism infrastructure. Always follow your guide''s instructions in parks.', 8);

-- Testimonials
INSERT INTO testimonials (name, title, country, content, rating, package_name, is_featured, is_active, sort_order) VALUES
('Sarah Mitchell', 'Travel Blogger', 'United States', 'Our gorilla trekking with Graceland was absolutely life-changing. The guides were exceptional, the lodge breathtaking, and every detail perfectly arranged.', 5, 'Mountain Gorilla Trekking Experience', 1, 1, 1),
('James Okafor', 'Photographer', 'Nigeria', 'Akagera exceeded all expectations. We saw all Big Five in two days. Professional, luxurious, and deeply memorable.', 5, 'Akagera Big Five Luxury Safari', 1, 1, 2),
('Marie Dubois', 'CEO', 'France', 'From the moment we landed in Kigali to our final sunset on Lake Kivu, Graceland made everything seamless. True luxury travel.', 5, 'Lake Kivu Weekend Escape', 1, 1, 3),
('Hans Weber', 'Retiree', 'Germany', 'Nyungwe''s canopy walk and chimpanzees were incredible. Excellent organization and caring staff throughout.', 5, 'Nyungwe Chimpanzee & Canopy Adventure', 1, 1, 4);

-- Statistics
INSERT INTO site_statistics (label, value, icon, sort_order) VALUES
('Happy Travelers', '12,500+', 'fa-face-smile', 1),
('Tour Packages', '85+', 'fa-map', 2),
('Destinations', '25+', 'fa-location-dot', 3),
('Years Experience', '15+', 'fa-award', 4);

-- Team
INSERT INTO team_members (name, position, bio, sort_order) VALUES
('Patrick Habimana', 'Founder & CEO', 'Passionate about sharing Rwanda''s beauty with the world for over 15 years.', 1),
('Grace Uwase', 'Head of Operations', 'Ensures every journey runs flawlessly from booking to farewell.', 2),
('Eric Niyonsenga', 'Lead Safari Guide', 'RDB-certified guide with 12 years of gorilla and wildlife expertise.', 3),
('Diane Mukamana', 'Guest Experience Manager', 'Dedicated to creating unforgettable moments for every guest.', 4);

-- Partners
INSERT INTO partners (name, logo, website, sort_order) VALUES
('Rwanda Development Board', '/assets/images/partners/rdb.png', 'https://rdb.rw', 1),
('Visit Rwanda', '/assets/images/partners/visit-rwanda.png', 'https://www.visitrwanda.com', 2),
('African Parks', '/assets/images/partners/african-parks.png', 'https://www.africanparks.org', 3);

-- Tax
INSERT INTO taxes (name, rate, type, is_active) VALUES
('VAT', 18.00, 'exclusive', 1);

-- Settings
INSERT INTO settings (`group`, `key`, `value`, type) VALUES
('general', 'site_name', 'Graceland Tourism', 'string'),
('general', 'site_tagline', 'Discover the Land of a Thousand Hills', 'string'),
('general', 'site_email', 'info@gracelandtourism.com', 'string'),
('general', 'site_phone', '+250 788 000 000', 'string'),
('general', 'site_whatsapp', '+250788000000', 'string'),
('general', 'site_address', 'KN 4 Ave, Kigali, Rwanda', 'string'),
('general', 'working_hours', 'Mon–Sat: 8:00 AM – 6:00 PM', 'string'),
('seo', 'meta_title', 'Graceland Tourism | Premium Rwanda Safaris & Tours', 'string'),
('seo', 'meta_description', 'Experience Rwanda with Graceland Tourism – gorilla trekking, Big Five safaris, Lake Kivu, and luxury adventures in the Land of a Thousand Hills.', 'string'),
('social', 'facebook', 'https://facebook.com/gracelandtourism', 'string'),
('social', 'instagram', 'https://instagram.com/gracelandtourism', 'string'),
('social', 'twitter', 'https://twitter.com/gracelandtour', 'string'),
('social', 'youtube', 'https://youtube.com/@gracelandtourism', 'string'),
('payment', 'stripe_enabled', '1', 'boolean'),
('payment', 'paypal_enabled', '1', 'boolean'),
('payment', 'mtn_momo_enabled', '1', 'boolean'),
('payment', 'airtel_money_enabled', '1', 'boolean'),
('booking', 'deposit_percent', '30', 'number'),
('email', 'from_name', 'Graceland Tourism', 'string'),
('email', 'from_email', 'noreply@gracelandtourism.com', 'string');

-- Email templates
INSERT INTO email_templates (slug, name, subject, body, variables) VALUES
('booking-confirmation', 'Booking Confirmation', 'Your Booking {{booking_number}} is Confirmed',
 '<h1>Thank you, {{guest_name}}!</h1><p>Your booking <strong>{{booking_number}}</strong> for {{package_title}} on {{travel_date}} has been confirmed.</p><p>Total: {{total_amount}}</p>',
 '["booking_number","guest_name","package_title","travel_date","total_amount"]'),
('password-reset', 'Password Reset', 'Reset Your Password – Graceland Tourism',
 '<p>Click the link below to reset your password:</p><p><a href="{{reset_url}}">Reset Password</a></p><p>This link expires in 1 hour.</p>',
 '["reset_url","user_name"]'),
('invoice', 'Invoice', 'Invoice {{invoice_number}} from Graceland Tourism',
 '<p>Please find your invoice {{invoice_number}} for booking {{booking_number}}.</p><p>Amount due: {{total_amount}}</p>',
 '["invoice_number","booking_number","total_amount"]'),
('welcome', 'Welcome Email', 'Welcome to Graceland Tourism!',
 '<h1>Welcome, {{user_name}}!</h1><p>Thank you for joining Graceland Tourism. Start exploring Rwanda''s wonders today.</p>',
 '["user_name"]');

-- Package availability (next 6 months sample)
INSERT INTO package_availability (package_id, start_date, end_date, available_slots, status)
SELECT p.id, DATE_ADD(CURDATE(), INTERVAL n DAY), DATE_ADD(CURDATE(), INTERVAL n + p.duration_days - 1 DAY), p.max_guests, 'available'
FROM packages p
CROSS JOIN (
  SELECT 7 AS n UNION SELECT 14 UNION SELECT 21 UNION SELECT 30 UNION SELECT 45 UNION SELECT 60
  UNION SELECT 75 UNION SELECT 90 UNION SELECT 105 UNION SELECT 120
) dates;

-- Package extras
INSERT INTO package_extras (package_id, name, description, price, price_type) VALUES
(1, 'Private Porter', 'Personal porter for gorilla trek', 20.00, 'per_person'),
(1, 'Golden Monkey Tracking', 'Add golden monkey permit & trek', 100.00, 'per_person'),
(2, 'Night Game Drive', 'Additional night drive', 50.00, 'per_person'),
(3, 'Tea Plantation Tour', 'Visit a local tea estate', 35.00, 'per_person'),
(NULL, 'Travel Insurance', 'Comprehensive travel insurance', 45.00, 'per_person'),
(NULL, 'Airport Meet & Greet', 'VIP airport reception', 30.00, 'per_booking');
