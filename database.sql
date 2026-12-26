SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `discover_egypt_db`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE `discover_egypt_db`;

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `categories` (`id`, `name`, `created_at`) VALUES
(1, 'Ancient Monuments', '2026-11-27 09:00:00'),
(2, 'Red Sea & Coastal Resorts', '2026-11-27 09:05:00'),
(3, 'Nile Valley & Luxor', '2026-11-27 09:10:00'),
(4, 'Desert Oases & Safari', '2026-11-27 09:15:00');

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `status` enum('published','draft') NOT NULL DEFAULT 'published',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `posts` (`id`, `title`, `content`, `image`, `category_id`, `status`, `created_at`) VALUES
(1, 'The Great Pyramids of Giza and The Sphinx', 'The Great Pyramids of Giza stand as the last remaining wonder of the ancient world. Built during Egypt Old Kingdom around 2560 BC, the complex includes the Great Pyramid of Khufu, the Pyramid of Khafre, and the Pyramid of Menkaure, guarded by the mythical Great Sphinx.\n\nVisitor Highlights:\n- Marvel at the monumental masonry of Khufu Pyramid, composed of roughly 2.3 million limestone blocks.\n- Walk up to the Great Sphinx, carved out of a single ridge of limestone with the body of a lion and the head of Pharaoh Khafre.\n- Visit the panoramic viewpoint across the Giza plateau for breathtaking desert sunset photography.\n- Explore the Solar Boat Museum exhibits and the nearby newly inaugurated Grand Egyptian Museum (GEM).\n\nPractical Travel Tips:\nBest visiting hours are early morning from 8:00 AM to 11:00 AM to avoid midday heat. Wear comfortable desert walking shoes and stay hydrated.', NULL, 1, 'published', '2026-11-27 09:30:00'),

(2, 'Karnak and Luxor Temples: The Open-Air Museum', 'Luxor represents the ancient city of Thebes, the imperial capital of the New Kingdom. Known as the largest open-air museum in the world, it is home to breathtaking monumental architecture.\n\nKey Attractions:\n- The Grand Hypostyle Hall in Karnak Temple: An awe-inspiring forest of 134 massive sandstone columns arranged in 16 rows, adorned with hieroglyphics celebrating Pharaoh Ramses II and Seti I.\n- Luxor Temple at Night: Beautifully illuminated after sunset right along the Nile riverbank, connected to Karnak via the restored 3-kilometer Avenue of Sphinxes.\n- Across the Nile: Valley of the Kings, the mortuary Temple of Hatshepsut at Deir el-Bahari, and the Colossi of Memnon.\n\nVisitor Information:\nA classic hot air balloon ride at dawn over the West Bank offers unforgettable panoramic views of ancient temples and agricultural fields bordering the desert.', NULL, 3, 'published', '2026-11-27 09:45:00'),

(3, 'Ras Mohammed National Park & Sharm El Sheikh', 'Situated at the southern tip of the Sinai Peninsula where the Gulf of Suez meets the Gulf of Aqaba, Ras Mohammed is a world-renowned marine paradise and nature reserve.\n\nAttractions & Activities:\n- World-Class Scuba Diving & Snorkeling: Explore vibrant coral reefs teeming with more than 1,000 species of fish, sea turtles, and rays at Shark Reef and Yolanda Reef.\n- The Enchanted Lake and Mangrove Forest: A stunning saltwater lagoon surrounded by rare mangrove ecosystems.\n- Sharm El Sheikh Beaches: Naama Bay and Ras Um Sid offer pristine golden sand, luxury water resorts, and lively seaside promenades.\n\nTips for Travelers:\nRespect local environmental protection guidelines by never touching or stepping on delicate living coral reefs.', NULL, 2, 'published', '2026-11-27 10:00:00'),

(4, 'Siwa Oasis: The Jewel of Egypt Western Desert', 'Siwa is an enchanting desert oasis located near Egypt western border with Libya, renowned for its unique Berber culture, natural hot springs, and ancient ruins.\n\nMust-See Wonders:\n- Shali Fortress: A dramatic 13th-century mud-brick citadel rising high in the oasis center.\n- The Cleopatras Bath: A crystal-clear natural stone pool fed by underground hot mineral springs where visitors can swim.\n- The Temple of the Oracle of Amun: Visited famously by Alexander the Great in 331 BC to consult the divine oracle.\n- Crystal Salt Lakes: Turquoise-blue hyper-saline lakes where you float effortlessly against gravity in stunning desert tranquility.\n- Great Sand Sea Safari: Dune bashing, sandboarding, and stargazing in serene desert camps.', NULL, 4, 'published', '2026-11-27 10:15:00'),

(5, 'Abu Simbel: The Monumental Sun Temples', 'Carved directly into solid sandstone cliffs overlooking Lake Nasser in Nubia, the temples of Abu Simbel are among Egypt most awe-inspiring achievements of engineering and royal grandeur.\n\nHighlights:\n- The Great Temple of Ramses II: Flanked by four colossal 20-meter seated statues of the Pharaoh gazing across the Nile waters.\n- The Solar Alignment Phenomenon: Twice every year (February 22 and October 22), the rising sun shines directly through the temple entrance to illuminate the inner sanctuary statues.\n- Temple of Queen Nefertari: Dedicated to Ramses beloved chief consort and goddess Hathor.\n- UNESCO Relocation Feat: In the 1960s, the entire mountainside was dismantled block by block and moved 65 meters higher to rescue the temples from the rising waters of the Aswan High Dam.', NULL, 3, 'published', '2026-11-27 10:30:00'),

(6, 'Khan El-Khalili & Historic Islamic Cairo', 'Historic Cairo is one of the world oldest Islamic cities, famous for its historic mosques, madrasas, and bustling medieval markets.\n\nHighlights:\n- Khan El-Khalili Bazaar: Wander winding alleys filled with spices, stained-glass lanterns, handmade copper crafts, silver jewelry, and fragrant perfume oils.\n- Al-Muizz Street: The greatest concentration of medieval architectural treasures in the Islamic world.\n- Historic Cafes: Sit down for fresh mint tea and Turkish coffee at the legendary El Fishawy cafe, operating for over two centuries.\n- Citadel of Saladin & Mosque of Muhammad Ali: Offering majestic views overlooking the skyline of Cairo and distant pyramids.', NULL, 1, 'draft', '2026-11-27 10:45:00');

ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1`
  FOREIGN KEY (`category_id`)
  REFERENCES `categories` (`id`)
  ON DELETE CASCADE
  ON UPDATE CASCADE;

COMMIT;