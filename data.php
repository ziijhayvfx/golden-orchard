<?php
if (($_GET["key"] ?? "") !== "go-data-2026") { http_response_code(403); exit("Forbidden"); }
require_once __DIR__ . "/inc/config.php";
$m = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($m->connect_errno) exit("DB connect failed");
$m->query("DELETE oi FROM order_items oi JOIN orders o ON o.id = oi.order_id WHERE o.code = 'GO-879349'");
$m->query("DELETE FROM orders WHERE code = 'GO-879349'");
$m->query("DELETE FROM wishlist WHERE user_id IN (SELECT id FROM users WHERE email = 'testuser@example.com')");
$m->query("DELETE FROM users WHERE email = 'testuser@example.com'");
$m->query("DELETE FROM subscribers WHERE email = 'newsletter-test@example.com'");
$m->query("DELETE FROM messages");
$m->query("DELETE FROM reviews");
$sql = "INSERT INTO reviews (product_id, name, rating, body, created_at) VALUES " . "(1, 'Rosa D.', 5, 'Pears arrived firm and sweetened up perfectly after two days. The basket itself is sturdy enough to reuse.', '2026-10-18 10:24:00'),
(1, 'Kevin M.', 5, 'Sent this to my in-laws for their anniversary. They called just to say how fresh everything was.', '2026-10-29 15:02:00'),
(1, 'Jocelyn T.', 4, 'Beautiful presentation. One pear had a small bruise but customer care credited me right away.', '2026-11-06 09:41:00'),
(2, 'Mark S.', 5, 'The tower looks impressive in person, even better than the photo. Great for office gifts.', '2026-10-12 13:15:00'),
(2, 'Divine P.', 5, 'Ordered three for clients. All arrived on the same day, neatly tied with the gold ribbon.', '2026-10-25 11:37:00'),
(2, 'Harold G.', 4, 'Good mix of sweet and salty snacks. Wish there were more nuts, but overall very giftable.', '2026-11-02 17:20:00'),
(3, 'Ana L.', 5, 'These taste like a high-end chocolatier. The cherry ones are my favorite.', '2026-10-09 08:52:00'),
(3, 'Paolo D.', 4, 'Rich and not too sweet. The box presentation makes it easy to give as-is.', '2026-10-21 19:05:00'),
(3, 'Grace W.', 5, 'Bought this for my sister''s birthday and ended up ordering a second box for myself.', '2026-11-08 12:44:00'),
(4, 'Tomas R.', 5, 'Fruit was crisp and cold when it arrived. The wooden crate is a nice keepsake.', '2026-10-15 10:11:00'),
(4, 'Mylene C.', 5, 'Sent this to my dad while he was recovering. He said everything tasted farm-fresh.', '2026-10-27 14:58:00'),
(4, 'Victor H.', 4, 'Generous amount of fruit for the price. Delivery took the full five days though.', '2026-11-04 16:29:00'),
(5, 'Karen T.', 5, 'Excellent cheese selection and the salami was top quality. Crackers stayed crisp.', '2026-10-11 09:03:00'),
(5, 'Ramon F.', 5, 'Brought this to a family gathering and it was gone in an hour. Worth it.', '2026-10-30 18:47:00'),
(5, 'Elaine S.', 4, 'Packed with gel packs so everything arrived cold. Portions are good for four to six people.', '2026-11-09 10:36:00'),
(6, 'Bea N.', 5, 'Cookies taste freshly baked, not factory-made. The chocolate chip ones are dangerous.', '2026-10-14 07:59:00'),
(6, 'Sam O.', 4, 'The kids loved it. Arrived a day earlier than the estimate too.', '2026-10-24 13:22:00'),
(6, 'Lorna D.', 5, 'Second time ordering this basket. Consistent quality both times.', '2026-11-01 15:51:00'),
(7, 'Christine V.', 5, 'The grandest box we have ever sent anyone. Fruit, chocolate, snacks - everything premium.', '2026-10-19 11:08:00'),
(7, 'Joseph B.', 5, 'Our client sent us a photo of it on their table. Very impressive presentation.', '2026-10-28 09:27:00'),
(7, 'Fatima R.', 4, 'Huge box with generous portions. One bag of popcorn was slightly stale, the rest was great.', '2026-11-07 17:33:00'),
(8, 'Nora Q.', 5, 'The raw honey is floral and thick. The jams taste homemade, not overly sweet.', '2026-10-16 12:19:00'),
(8, 'Peter L.', 4, 'Small jars but high quality. A nice add-on gift alongside flowers.', '2026-10-26 08:40:00'),
(8, 'Divina S.', 5, 'Ordered for my grandmother who bakes bread daily. She asked where I got the jam.', '2026-11-03 14:14:00'),
(9, 'Oscar M.', 5, 'Brought this to a wake and the family appreciated it. Keeps well and is easy to serve.', '2026-10-13 16:56:00'),
(9, 'Rhea C.', 4, 'Good variety - mango, apricots, two kinds of nuts. The tray was fuller than expected.', '2026-10-23 10:48:00'),
(9, 'Alvin T.', 5, 'We keep one in the office pantry. Fresh-tasting and not too sugary.', '2026-11-05 09:31:00'),
(10, 'Marco S.', 5, 'The coffee beans smelled amazing the moment I opened the basket. Great gift for coffee people.', '2026-10-17 13:37:00'),
(10, 'Janet P.', 4, 'The teas are whole-leaf and fragrant. The biscotti pairs perfectly.', '2026-10-31 11:26:00'),
(10, 'Rudy A.', 5, 'Sent this to my team lead as a thank-you. He raved about the honey sticks.', '2026-11-10 15:09:00'),
(11, 'Katrina V.', 5, 'Perfect for a promotion celebration. The sparkling juice tastes premium, not like soda.', '2026-10-20 17:42:00'),
(11, 'Dennis R.', 4, 'Fun box for parties. The included glasses are a nice touch.', '2026-10-29 12:57:00'),
(11, 'Shaira M.', 5, 'Ordered ahead for the holidays. The packaging looks festive straight out of the box.', '2026-11-11 10:05:00'),
(12, 'Miguel A.', 5, 'Brownies were fudgy and fresh. The blondies surprised me - buttery and chewy.', '2026-10-10 14:47:00'),
(12, 'Camille R.', 5, 'A dozen pieces disappeared in one evening at home. Ordering the bigger basket next.', '2026-10-22 18:21:00'),
(12, 'Jonas F.', 4, 'Rich and chocolatey. Best warmed for ten seconds in the microwave.', '2026-11-12 09:58:00')";
if (!$m->query($sql)) exit("Review seed failed: " . $m->error);
foreach (["orders","users","subscribers","messages","reviews","products"] as $t) {
    $r = $m->query("SELECT COUNT(*) c FROM " . $t)->fetch_assoc();
    echo $t . "=" . $r["c"] . " ";
}
echo "DATA OK";
