-- بيانات تجريبية حتى لا يبدو الموقع فارغاً. كل الأسماء والمشاتل والحملات هنا خيالية.
-- التواريخ محسوبة من يوم التشغيل. كلمة مرور كل الحسابات: demo1234
-- لتشغيل الموقع بدونها اجعل demo_data في config.php تساوي false قبل أول تشغيل.

INSERT INTO users (id, full_name, email, password, city, water_drops, created_at) VALUES
(1, 'حساب تجريبي',  'demo@example.com',  '$2y$10$uW5yZuZZljQ3ImSwNDlQGODWqpp.4q6pftTD1/wsERgLMOKl/e.fq', 'كربلاء',   45, NOW() - INTERVAL 40 DAY),
(2, 'سارة محمد',    'sara@example.com',  '$2y$10$uW5yZuZZljQ3ImSwNDlQGODWqpp.4q6pftTD1/wsERgLMOKl/e.fq', 'بغداد',    75, NOW() - INTERVAL 38 DAY),
(3, 'مصطفى كريم',   'mustafa@example.com', '$2y$10$uW5yZuZZljQ3ImSwNDlQGODWqpp.4q6pftTD1/wsERgLMOKl/e.fq', 'البصرة',  60, NOW() - INTERVAL 30 DAY),
(4, 'نور حسين',     'noor@example.com',  '$2y$10$uW5yZuZZljQ3ImSwNDlQGODWqpp.4q6pftTD1/wsERgLMOKl/e.fq', 'الناصرية', 85, NOW() - INTERVAL 21 DAY),
(5, 'يوسف سالم',    'yousif@example.com', '$2y$10$uW5yZuZZljQ3ImSwNDlQGODWqpp.4q6pftTD1/wsERgLMOKl/e.fq', 'الحلة',    35, NOW() - INTERVAL 12 DAY),
(6, 'هدى جاسم',     'huda@example.com',  '$2y$10$uW5yZuZZljQ3ImSwNDlQGODWqpp.4q6pftTD1/wsERgLMOKl/e.fq', 'كربلاء',   50, NOW() - INTERVAL 9 DAY);

INSERT INTO campaigns (id, user_id, title, description, city, area, starts_on, lat, lng, image_path, created_at) VALUES
(1, 6, 'ظل لطريق المدرسة', 'نزرع 60 شتلة سدر على جانبي الطريق المؤدي إلى المدرسة حتى يمشي الطلاب في الظل. الشتلات والماء متوفرة، أحضر معك قفازات وقبعة.', 'كربلاء', 'حي الحسين', CURDATE() + INTERVAL 5 DAY, 32.601800, 44.012600, 'assets/img/demo/campaign-1.jpg', NOW() - INTERVAL 8 DAY),
(2, 2, 'رصيف أخضر', 'نستبدل الأشجار اليابسة في أحواض الرصيف بشتلات نارنج وزيتون، ثم نوزّع سقايتها على أهل الشارع بجدول أسبوعي.', 'بغداد', 'الكرادة', CURDATE() + INTERVAL 9 DAY, 33.300600, 44.424500, 'assets/img/demo/campaign-2.jpg', NOW() - INTERVAL 6 DAY),
(3, 3, 'نخلة لكل بيت', 'نزرع فسائل نخيل التمر أمام البيوت التي سجّلت معنا. نحتاج إلى متطوعين للحفر ونقل الفسائل من الصباح حتى الظهر.', 'البصرة', 'أبو الخصيب', CURDATE() + INTERVAL 13 DAY, 30.452000, 47.985000, 'assets/img/demo/campaign-3.jpg', NOW() - INTERVAL 5 DAY),
(4, 4, 'حديقة الحي', 'قطعة أرض متروكة وسط الحي نحوّلها إلى حديقة صغيرة: تنظيف، ثم زراعة رمان وتين، ثم وضع مقاعد من الخشب المعاد استخدامه.', 'الناصرية', 'حي الشهداء', CURDATE() + INTERVAL 18 DAY, 31.052800, 46.264400, 'assets/img/demo/campaign-4.jpg', NOW() - INTERVAL 4 DAY),
(5, 5, 'حزام أخضر حول الملعب', 'صفّان من أشجار اليوكالبتوس حول ملعب الشباب لصد الغبار. الزراعة على يومين، ويمكنك المشاركة في يوم واحد.', 'الحلة', 'حي الجمعية', CURDATE() + INTERVAL 24 DAY, 32.476200, 44.431900, 'assets/img/demo/campaign-5.jpg', NOW() - INTERVAL 3 DAY),
(6, 1, 'سدرة في كل ساحة', 'نزرع أشجار السدر في خمس ساحات عامة ونضع لوحة صغيرة باسم الشارع المسؤول عن سقاية كل شجرة.', 'الديوانية', 'حي الجزائر', CURDATE() + INTERVAL 31 DAY, 31.985400, 44.917800, 'assets/img/demo/campaign-6.jpg', NOW() - INTERVAL 2 DAY),
(7, 6, 'زيتون على الضفة', 'زرعنا 40 شتلة زيتون على ضفة النهر. شكراً لكل من شارك، ونلتقي في حملة السقاية القادمة.', 'كربلاء', 'حي العباس', CURDATE() - INTERVAL 7 DAY, 32.624900, 44.036200, 'assets/img/demo/campaign-7.jpg', NOW() - INTERVAL 26 DAY);

INSERT INTO volunteers (campaign_id, user_id, joined_at) VALUES
(1, 6, NOW() - INTERVAL 8 DAY), (1, 5, NOW() - INTERVAL 7 DAY), (1, 2, NOW() - INTERVAL 5 DAY), (1, 4, NOW() - INTERVAL 2 DAY),
(2, 2, NOW() - INTERVAL 6 DAY), (2, 3, NOW() - INTERVAL 4 DAY), (2, 5, NOW() - INTERVAL 3 DAY),
(3, 3, NOW() - INTERVAL 5 DAY), (3, 4, NOW() - INTERVAL 3 DAY), (3, 2, NOW() - INTERVAL 1 DAY),
(4, 4, NOW() - INTERVAL 4 DAY), (4, 6, NOW() - INTERVAL 1 DAY),
(5, 5, NOW() - INTERVAL 3 DAY),
(6, 1, NOW() - INTERVAL 2 DAY), (6, 6, NOW() - INTERVAL 1 DAY),
(7, 6, NOW() - INTERVAL 26 DAY), (7, 1, NOW() - INTERVAL 20 DAY), (7, 5, NOW() - INTERVAL 11 DAY);

INSERT INTO nurseries (id, name, city, image_path) VALUES
(1,  'مشتل كربلاء الأول',    'كربلاء',    'assets/img/demo/nursery-1.jpg'),
(2,  'مشتل كربلاء الثاني',   'كربلاء',    'assets/img/demo/nursery-3.jpg'),
(3,  'مشتل كربلاء للأشجار',  'كربلاء',    'assets/img/demo/nursery-2.jpg'),
(4,  'مشتل الحلة',           'الحلة',     'assets/img/demo/nursery-3.jpg'),
(5,  'مشتل الحلة للزهور',    'الحلة',     'assets/img/demo/nursery-2.jpg'),
(6,  'مشتل الديوانية',       'الديوانية', 'assets/img/demo/nursery-1.jpg'),
(7,  'مشتل الناصرية',        'الناصرية',  'assets/img/demo/nursery-4.jpg'),
(8,  'مشتل البصرة للنخيل',   'البصرة',    'assets/img/demo/nursery-3.jpg'),
(9,  'مشتل البصرة',          'البصرة',    'assets/img/demo/nursery-1.jpg'),
(10, 'مشتل بغداد الأول',     'بغداد',     'assets/img/demo/nursery-2.jpg'),
(11, 'مشتل بغداد الثاني',    'بغداد',     'assets/img/demo/nursery-4.jpg'),
(12, 'مشتل النجف',           'النجف',     'assets/img/demo/nursery-1.jpg'),
(13, 'مشتل الموصل',          'الموصل',    'assets/img/demo/nursery-4.jpg');

INSERT INTO nursery_trees (nursery_id, tree_type) VALUES
(1, 'نخيل التمر'), (1, 'السدر'), (1, 'الرمان'), (1, 'الزيتون'),
(2, 'السدر'), (2, 'النارنج'), (2, 'اليوكالبتوس'),
(3, 'الزيتون'), (3, 'السدر'), (3, 'التين'), (3, 'التوت'),
(4, 'السدر'), (4, 'الرمان'), (4, 'اليوكالبتوس'), (4, 'نخيل التمر'),
(5, 'النارنج'), (5, 'التين'), (5, 'الرمان'),
(6, 'نخيل التمر'), (6, 'السدر'), (6, 'الزيتون'), (6, 'التين'),
(7, 'نخيل التمر'), (7, 'الرمان'), (7, 'السدر'), (7, 'اليوكالبتوس'),
(8, 'نخيل التمر'),
(9, 'نخيل التمر'), (9, 'السدر'), (9, 'النارنج'), (9, 'التين'),
(10, 'النارنج'), (10, 'الزيتون'), (10, 'التوت'), (10, 'الرمان'),
(11, 'الزيتون'), (11, 'السدر'), (11, 'اليوكالبتوس'), (11, 'نخيل التمر'),
(12, 'السدر'), (12, 'نخيل التمر'), (12, 'الزيتون'),
(13, 'الزيتون'), (13, 'الرمان'), (13, 'التوت'), (13, 'التين');

INSERT INTO donations (user_id, nursery_id, tree_type, quantity, donated_at) VALUES
(1, 1, 'السدر', 3, NOW() - INTERVAL 22 DAY),
(1, 3, 'الزيتون', 2, NOW() - INTERVAL 6 DAY),
(2, 10, 'النارنج', 5, NOW() - INTERVAL 15 DAY),
(2, 11, 'الزيتون', 4, NOW() - INTERVAL 5 DAY),
(3, 8, 'نخيل التمر', 10, NOW() - INTERVAL 12 DAY),
(4, 7, 'الرمان', 6, NOW() - INTERVAL 4 DAY),
(5, 4, 'اليوكالبتوس', 12, NOW() - INTERVAL 3 DAY),
(6, 2, 'السدر', 8, NOW() - INTERVAL 2 DAY);

INSERT INTO posts (id, user_id, image_path, description, created_at) VALUES
(1, 6, 'assets/img/demo/post-2.jpg', 'قطعوا الشجرة القديمة، فزرعنا مكانها. أول ورقة طلعت اليوم.', NOW() - INTERVAL 6 DAY),
(2, 3, 'assets/img/demo/post-4.jpg', 'صباح الجمعة: ثلاث ساعات عمل وعشرون شتلة ثابتة في الأرض.', NOW() - INTERVAL 5 DAY),
(3, 4, 'assets/img/demo/post-3.jpg', 'حتى الأرض المتشققة تعطي فرصة لمن يسقيها.', NOW() - INTERVAL 3 DAY),
(4, 2, 'assets/img/demo/post-5.jpg', 'السقاية بعد الغروب أفضل في الصيف، الماء لا يتبخر بسرعة.', NOW() - INTERVAL 2 DAY),
(5, 5, 'assets/img/demo/post-1.jpg', 'شتلتي الأولى عمرها أسبوعان الآن 🌱', NOW() - INTERVAL 7 HOUR);

INSERT INTO likes (post_id, user_id, liked_at) VALUES
(1, 2, NOW() - INTERVAL 6 DAY), (1, 3, NOW() - INTERVAL 5 DAY), (1, 4, NOW() - INTERVAL 5 DAY),
(2, 4, NOW() - INTERVAL 4 DAY), (2, 6, NOW() - INTERVAL 4 DAY),
(3, 2, NOW() - INTERVAL 3 DAY), (3, 3, NOW() - INTERVAL 2 DAY), (3, 5, NOW() - INTERVAL 2 DAY), (3, 6, NOW() - INTERVAL 1 DAY),
(4, 4, NOW() - INTERVAL 1 DAY), (4, 5, NOW() - INTERVAL 1 DAY),
(5, 6, NOW() - INTERVAL 3 HOUR);

INSERT INTO comments (post_id, user_id, comment, commented_at) VALUES
(1, 4, 'أجمل رد على قطع الأشجار!', NOW() - INTERVAL 5 DAY),
(1, 5, 'كم مرة تسقونها في الأسبوع؟', NOW() - INTERVAL 5 DAY),
(1, 6, 'مرتين، وفي الأيام الحارة يومياً.', NOW() - INTERVAL 4 DAY),
(3, 2, 'سأشارك معكم في الحملة القادمة.', NOW() - INTERVAL 2 DAY),
(4, 3, 'نصيحة مفيدة، شكراً سارة.', NOW() - INTERVAL 1 DAY),
(5, 2, 'مبارك! أي نوع هي؟', NOW() - INTERVAL 4 HOUR),
(5, 5, 'نارنج، من مشتل قريب.', NOW() - INTERVAL 2 HOUR);
