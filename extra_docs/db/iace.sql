-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: iace.c810cjknobct.ap-south-1.rds.amazonaws.com:3306
-- Generation Time: Jul 21, 2023 at 04:00 PM
-- Server version: 8.0.33
-- PHP Version: 8.1.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `iace`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_size` int UNSIGNED NOT NULL COMMENT 'In bytes',
  `meta_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_tags` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '1.news, 2.acamedic',
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '1.active, 2.not active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `title`, `slug`, `author`, `image`, `image_size`, `meta_title`, `meta_tags`, `meta_description`, `start_date`, `end_date`, `type`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(30, 'History of shipping Containers', 'history-of-shipping-containers', 'ashutosh kumar', 'gKAeahJY2fvNz1KE84KJC67KIz8WMgK3CjohXdPu.jpg', 61008, 'History of shipping Containers', 'Container', 'History of shipping Containers', NULL, NULL, 1, 2, 1, '2022-07-14 14:08:58', '2022-07-19 12:07:47'),
(32, 'A guide to shipping containers', 'a-guide-to-shipping-containers', 'ashutosh kumar', 'xpFkNnsTGmCmRyLP5nuLkYE8dC8fIlwk37jTQgLS.jpg', 116467, 'A guide to shipping containers', 'A guide to shipping containers', 'A guide to shipping containers', NULL, NULL, 1, 2, 1, '2022-07-15 17:11:34', '2022-07-18 15:10:51'),
(33, 'Emerging trends of container leasing', 'emerging-trends-of-container-leasing', 'ashutosh kumar', 'JJSBV0fP3BENh8JbDiSFp9gUbAudFEk8svUZqJaO.jpg', 59007, 'Emerging trends of container leasing', 'Container leasing', 'Emerging trends of container leasing', NULL, NULL, 1, 2, 2, '2022-07-18 15:54:37', '2022-11-25 12:36:34'),
(35, 'Post Graduate Program', 'post-graduate-program', '', '4EQFESsGmX6wRG5cqW5SdEbi7DqzVOg4eGegxlYz.jpg', 316535, 'Post Graduate Program', 'Post Graduate Program', 'Post Graduate Program', '2023-07-18', '2023-07-26', 2, 1, 1, '2023-07-19 12:37:02', '2023-07-20 07:30:01'),
(40, 'Advance Certificate Programme', 'advance-certificate-programme', NULL, 'p0kBZv7aHX8hV3T2X9LtoID35mBySjh7hJuLhkfp.jpg', 290651, 'Advance Certificate Programme', 'Advance Certificate Programme', 'Advance Certificate Programme', '2023-08-01', '2023-08-31', 2, 1, 1, '2023-07-20 07:49:49', '2023-07-20 07:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `article_content`
--

CREATE TABLE `article_content` (
  `id` bigint UNSIGNED NOT NULL,
  `description` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_size` int UNSIGNED DEFAULT NULL COMMENT 'In bytes',
  `type` tinyint NOT NULL DEFAULT '1' COMMENT '1: text, 2: image, 3: video, 4: pdf',
  `article_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article_content`
--

INSERT INTO `article_content` (`id`, `description`, `title`, `media_size`, `type`, `article_id`, `created_at`, `updated_at`) VALUES
(157, '<p>&nbsp;</p><p>While driving on highways or near ports, you must have seen trucks loaded with Containers of different types, sizes, colours and brands. Have this question ever crossed your mind that how many such sizes and types of containers do exist? Let’s clear this out in today’s blog.</p><p>&nbsp;</p><p><img src=\"https://www.gannett-cdn.com/experiments/usatoday/responsive/2017/05-truckers/assets/images/share-2.jpg\"></p><p>&nbsp;</p><p>In 1956, Malcom Mclean, a US trucker, first designed and patented the idea. These newly invented containers opened a flurry of opportunities for logistics due to less turnaround time, reduced operational cost, smoother cargo handling and theft- proof mechanism.</p><p>&nbsp;</p><p>Until McLean’s idea hit the deck, the cargo was transported around the world in all sorts of shapes and sizes such as in barrels, boxes, bags, crates and drums making it extremely difficult to transport efficiently in terms of space as well as to load and unload.&nbsp;</p><p>In 1958, <strong>IMO</strong> (International Maritime Organization) was set-up with a vision to streamline, standardize the global shipping in context of international framework.</p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\"><strong>ISO</strong> (</span><span style=\"background-color:white;color:#4E4E4E;\">International Organization for Standardization</span><span style=\"background-color:white;color:#202122;\">) standards for containers were published between 1968 and 1970 by the IMO which laid strict policies for uniformity in the size, shapes, materials, and safety norms, structure of the container to smoothly transport and handle them between different modes of transport: rail, road and sea.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">95% of global container fleet are ISO Containers and hence in the rest of the blog, we will be talking about the ISO containers only.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>So, what all sizes containers are available in?</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">In terms of <strong>length</strong> there are usually 3 types of containers:</span></p><p>&nbsp;</p><figure class=\"table\"><table><tbody><tr><td><span style=\"background-color:white;color:#202122;\">20 Feet Containers</span></td></tr><tr><td><span style=\"background-color:white;color:#202122;\">40 Feet Containers</span></td></tr><tr><td><span style=\"background-color:white;color:#202122;\">45 Feet Containers</span></td></tr></tbody></table></figure><p>&nbsp;</p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">As per industry nomenclature, 20 Fts=1 TEU (</span><span style=\"background-color:white;color:#4D5156;\">Twenty-foot equivalent unit</span>) which makes 40 Fts= 2 TEUs.</p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">Standardization of lengths made containers easy to stack on the top of each other in the depot, port, deck, rail etc. If you go into stats then 20&amp; 40 Fts. constitute roughly more than 97% of global container fleet.&nbsp;</span></p><p><span style=\"background-color:white;color:#202122;\">Similar to the length, the width and the height of the containers are also standard. All the ISO containers come 8 Fts. Wide and 8.5 feet tall. However, for height there are 9.5 ft. tall containers as well to accommodate extra volume.</span></p><p>&nbsp;</p><figure class=\"table\"><table><tbody><tr><td>Length Options</td><td><span style=\"background-color:white;color:#202122;\">20 Fts, 40 Fts, 45 Fts.</span></td></tr><tr><td>Width Options</td><td><span style=\"background-color:white;color:#202122;\">8 Fts</span></td></tr><tr><td>Height Options</td><td><span style=\"background-color:white;color:#202122;\">8.5 Fts, 9.5 Fts.</span></td></tr></tbody></table></figure><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">So, by now, we are well acquainted with the outer structure of the containers but as per the usage again there are distinct containers which could be broadly divided into 14 types.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>General Purpose Containers</strong></span></p><p>&nbsp;</p><p>These are the most commonly used containers for the cargo which is dry and does not need any insulation, refrigeration.&nbsp;</p><p>These types of containers are usually made of steel or aluminum with rigid walls from all sides having one wall used for ease of access.</p><p>&nbsp;</p><p><span style=\"color:black;\"><i><strong>Available sizes (length x width x height)</strong></i><strong>:</strong></span><br><span style=\"color:black;\">– 20’ x 8’ x 8’6”</span><br><span style=\"color:black;\">– 40’ x 8’ x 8’6”</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>High Cubes</strong></span></p><p>&nbsp;</p><p>Just like General purpose containers commonly known as GP or DRY VANS, the High cubes are closed from all end with a closed access from front side.</p><p>High Cube Containers are having same dimension as the GPs apart from 1 ft. additional Height which gives flexibility for the additional volume of cargo to be stored.</p><p>&nbsp;</p><p><span style=\"color:black;\"><i><strong>Available sizes (length x width x height)</strong></i><strong>:</strong></span><br><span style=\"color:black;\">– 20’ x 8’ x 9’6”</span><br><span style=\"color:black;\">– 40’ x 8’ x 9’6”</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Open Top</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\">Heavier and over height cargo needs special attention in terms of loading and unloading. Open top containers are having open roofs which makes ease of packing. The open roofs later are closed with tarpaulin hence giving extra head room for the cargo.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">In case of the extra high cargo, the cargo is lashed to the inner walls of the cargo for secure movement.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes (length x width x height)</strong></i></span><span style=\"background-color:white;\"><strong>:</strong></span><br><span style=\"background-color:white;color:black;\">– 20’ x 8’ x 8’6”</span><br><span style=\"background-color:white;color:black;\">– 40’ x 8’ x 8’6”</span><br><span style=\"background-color:white;color:black;\">– 40’ x 8’ x 9’6” (high cube)</span></p><p>&nbsp;</p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Hard Top</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">Consider them as the Open tops with sliding roof, in which the top can be removed, good loaded and then the sliding roof can be packed in. This is a specialized variant of OPEN TOP meant for heavy cargo which finds it hard to be stored from the front door of the container.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes (length x width x height)</strong></i></span><span style=\"background-color:white;\"><strong>:</strong></span><br><span style=\"background-color:white;color:black;\">– 20’ x 8’ x 8’6”</span><br><span style=\"background-color:white;color:black;\">– 40’ x 8’ x 8’6”</span><br><span style=\"background-color:white;color:black;\">– 40’ x 8’ x 9’6” (high cube)</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Flat Rack</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">Beyond Dimension cargo require beyond dimension containers. Remove the side walls, replace the wooden floor board with steel and replace the front and rear sides with bed posts which may or may not collapse as per the requirement and the flat racks are ready for you. Some call it platform containers as well.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\"><strong>Flat Rack, Flat Bed, Super Rack</strong> etc. are essentially the variants of FLAT RACKs which are meant to carry heavy commercial cargo which may be over height, over length, over width and requires strong lashing and choking to make sure the cargo remains steady during voyage.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes (length x width x height)</strong></i></span><span style=\"background-color:white;\"><strong>:</strong></span><br><span style=\"background-color:white;color:black;\">– 20’ x 8’ x As per requirement</span><br><span style=\"background-color:white;color:black;\">– 40’ x 8’ x As per requirement</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Reefer</strong></span></p><p>&nbsp;</p><p>“Refrigerated container,” commonly called as reefers are thermal, insulated units with compressors to heat/cool the container’s packaged cargo.&nbsp;</p><p>Consider it as a big mobile freeze which will keep your perishable, degradable, and temperature-sensitive cargo safe while they sail over sea, land and rail.</p><p>The walls of reefers usually contain polyurethane foam for efficient insulation. Many reefer containers also boast adjustable ventilation, allowing for better internal airflow.</p><p>These containers require to be stored near the electrical socket on/below the deck.</p><p>These containers are able to maintain the temperature in range of -35 degree Celsius to +35 degree Celsius irrespective of outside temperature.</p><p>These containers are used to carry meat, dairy products, fresh fruits, vegetables, medicines or any items whose lifespan is less and is temperature sensitive.</p><p>&nbsp;</p><p><i><strong>Available sizes (length x width x height)</strong></i><strong>:</strong><br>– 20’ x 8’ x 8’6”<br>– 40’ x 8’ x 8’6”<br>– 40’ x 8’ x 9’6” (high cube)</p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>ISO Tank</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">An ISO tank container is a cylindrical-shaped container used for storing and shipping hazardous and non-hazardous cargo e.g. Chemicals, gases, liquids. These are made out of stainless steel with insulation and a protective layer of aluminum or polyurethane.&nbsp;</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">A tank container can accommodate max of 28,000 liters and to make the thermo-expansion balance it should be filled somewhere between 80-95% for optimal handling.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">To make the stacking easy, the cylindrical tanks are supported by steel frames and usually have a life span of 20-30 Years.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes&nbsp;</strong></i></span><br><span style=\"background-color:white;color:black;\">– 20’, 40’, 45’</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Drums</strong></span></p><p>&nbsp;</p><p>As the name suggests, circular shipping containers, made from a choice of materials like steel, lightweight metals, fibre, hard plastic etc. are most suitable for bulk transport of liquid materials.</p><p>They are smaller in size but due to their shape, may need extra space on deck. Most of petro chemical products are shipped in drums.</p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes&nbsp;</strong></i></span><br><span style=\"background-color:white;color:black;\">– Custom</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Insulated Containers</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">The thin wall of a standard dry container may be effected with external climate severely in hot summer days due to a lot of heat and severe cold in winter season.&nbsp;</span></p><p><span style=\"background-color:white;color:black;\">An insulated container also prevent rainwater getting inside the container and minimize condensation especially at door opening area.</span></p><p>Insulated Containers are the shipping storage units that come with a regulated temperature control allowing them to maintain a higher temperature.</p><p>Usually Retail industry uses these sort of containers to ship materials like medicine, cereals and food items with relatively longer life span.</p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes&nbsp;</strong></i></span><br><span style=\"background-color:white;color:black;\">– 20’, 40’, Customized sizes</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Swap Bodies</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">A swap body is a type of freight container used for road and rail transport. Folding legs under their frame is a typical characteristic of swap bodies. The size of these containers is standardized but they cannot be stacked which makes it difficult to be used for ocean transport. The swap body is also known as an interchangeable unit or exchangeable container.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\"><i><strong>Available sizes</strong></i></span></p><p><br><span style=\"background-color:white;color:black;\">–Class A: 40’/ 45’ long (maximum gross mass 34 tons)</span></p><p>- <span style=\"background-color:white;color:black;\">Class B: 30’ long</span></p><p><span style=\"background-color:white;color:black;\">- Class C: 23’-25’ long (maximum gross mass 16 tons)</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Tunnel Containers</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">Consider a general purpose container or a high cube with 2 way access i.e. front and rear both doors can be opened and cargo can be loaded/unloaded from them quickly.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">These container provide ease of access, more convenient stuffing and destuffing and are suitable for the companies who have their cargo stored in small/mid-sized boxes or pallets.</span></p><p>&nbsp;</p><p><i><strong>Available sizes (length x width x height)</strong></i><strong>:</strong><br>– 20’ x 8’ x 8’6”<br>– 40’ x 8’ x 8’6”<br>– 40’ x 8’ x 9’6” (high cubes)</p><p>&nbsp;</p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Half Height Containers</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">When the cargo is very heavy, bulky but having a relatively shorter height, their center of mass and center of gravity tends to stay lower and hence Half Height containers are used to transport them, which are half the height of Open tops/ General purpose containers.</span></p><p>&nbsp;</p><p>Certified to DNV 2.7-1 standards, these unit are designed with a door for easy access as well as internal lashing points, it can also be fitted with a tarpaulin to keep cargo immobile, secure and resistant to water and moisture.</p><p>&nbsp;</p><p>These come with standard dimension along with some customized builds. Usually 10T and 13T payload options have a swing door, whereas the 16T payload option has a full-length removable side wall for ease of stuffing and destuffing.</p><p>&nbsp;</p><p><i><strong>Available sizes (length x width x height)</strong></i><strong>:</strong><br>– 20’ x 8’ x 4’2”</p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Car Carriers</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">As the name suggests, these containers are used to transport Cars over long distances over rail and road. Usually 4-6 cars could fit in a 40ft container depending on the actual sizes of the cars.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:black;\">However in exceptional cases, the car carrier containers are used to ship by sea also.&nbsp; Generally, RORO (Role on Roll off) shipping arrangements is made to move cars and other automobiles via sea route.&nbsp; Under a RORO shipping,&nbsp;vehicles are directly driven on to RORO vessel.&nbsp;</span>RORO vessel saves time, cost and relatively easy from point of view of operations.</p><p>&nbsp;</p><p><i><strong>Available sizes</strong></i><strong>:&nbsp;20 Fts, 40 Fts</strong></p><p>&nbsp;</p><p><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Special purpose Containers</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202122;\">As the name suggests, these containers are meant to serve the special purposes e.g. Military grade equipment carriage, security projects etc.</span></p><p><span style=\"background-color:white;color:#202122;\">These containers are highly customized and have their materials, shapes designed as per their specific requirements.</span></p><p>&nbsp;</p><p>&nbsp;</p>', NULL, NULL, 1, 32, '2022-07-18 15:10:51', '2022-07-18 15:10:51'),
(165, '<h4><strong>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</strong></h4><p><strong>26th April 1956 Port Newark, New Jersey</strong></p><p>&nbsp;</p><p><strong>SS Ideal X</strong>, formerly a World War II tanker and now a modified container-ship, first of its kind, is getting ready for its maiden voyage on the Newark port, New Jersey to Port of Houston, Texas.&nbsp;</p><p>&nbsp;</p><p>There is something different about this ship as there are no bulky bags, barrels, crates or drums stored but there are 58 metal boxes 35ft long, 8ft high and 8ft high stored on the deck.</p><p>&nbsp;</p><p>The whole loading of those boxes were done in 8 hrs. only than usual wait time of weeks.&nbsp;</p><p>&nbsp;</p><p>What these <strong>metal boxes</strong> are? What do they contain?</p><p>&nbsp;</p><p>Well, most of you in 2022 will not be as amazed as those who were at the port that day. Many still were not convinced that it will work but only future will tell them the truth.</p><p>Reading this in 2022, most of you know that those Metal boxes, which we call Shipping Containers today, have not only worked but revolutionized the entire Global trade, it brought down the borders and truly connected the world.</p><p>&nbsp;</p><p>Want to know the interesting story of <span style=\"color:hsl(30,75%,60%);\"><strong>how, who, when and where</strong></span> that revolutionary idea shaped up?</p><p>&nbsp;</p><p>Well, it all started with Malcom Mclean, a US trucking magnate who, <span style=\"background-color:white;\">in 1937, while delivering cotton bales from North Carolina to New York Harbour, McLean was forced to wait several days while longshoremen manually loaded the cargo.&nbsp;</span></p><p>&nbsp;</p><p>The cargo was unloaded piece-by-piece, stowed into wooden boxes and then stored on the deck. The whole time, the trucks were waiting for the unloading to happen.</p><p>&nbsp;</p><p>The unpleasant wait was killing his trucking business and he was getting anxious on “why cannot there be a more efficient way to load/unload the cargo”? The first ever idea which hit this gentleman was:</p><p>&nbsp;</p><p>&nbsp;<span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>“Would it not be great if my trailer could simply be lifted up and placed on the ship without its contents being touched?”</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">The idea was niche but needed an overhaul of the infra and an ecosystem which could embrace it. </span>Necessity is the mother of invention. &nbsp;<span style=\"background-color:white;\">Mr. Mclean started working with engineer Keith Tantlinger to engineer the world’s first shipping container. &nbsp;</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">With innovative thinking and all hard work, first shipping container was invented and patented by Malcom Mclean in 1956. This incredible invention eliminated wasted space, mishandling and theft of cargo, quick load and unload and hence achieving a sustainable &amp; cost effective way of logistics.&nbsp;</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">The time and cost intensiveness of standard break bulk cargo operations, an impediment to trade and shipping would be said adieu with this new invention: </span><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Containers</strong></span><span style=\"background-color:white;\">.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">Mclean forgo the business of trucking, secured a loan worth $22 Million dollars and under the banner of his new company&nbsp;</span><span style=\"background-color:white;color:#202122;\"><strong>Pan-Atlantic Steamship Corporation</strong></span><span style=\"background-color:white;\"> bought 2 WWII tankers later to be converted into ships designed to hold the newly invented containers called as <strong>trailer vans</strong> at that time.&nbsp;The company </span><span style=\"background-color:white;color:#202122;\">officially changed its name from Pan-Atlantic Steamship Corporation to&nbsp;<strong>Sea-Land Service</strong>, Inc.&nbsp;in April <strong>1960</strong>.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\"><strong>How these containers will change the world?</strong></span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">McLean calculated that in 1956 loading a medium-sized ship the conventional way was costing $5.83 a ton. Comparatively, loading containers (Considering Ideal-X as pivot) would cost less than $0.16 a ton.</span></p><p><span style=\"background-color:white;\"><img src=\"https://ichef.bbci.co.uk/news/640/cpsprodpb/46D7/production/_92953181_sealand_maersk.jpg\">&nbsp;</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">The <i>economic advantages</i> of <strong>such</strong> a mode of</span><span style=\"background-color:white;color:hsl(120,75%,60%);\"> </span><span style=\"background-color:white;color:hsl(0,0%,0%);\">transportation became clear to the shipping industry.</span></p><p><span style=\"background-color:white;\">These Containers in future would connect manufacturer directly with the consumer. Manufactures would load their produce directly in those container in their factory, load onto trucks, trucks would reach the port and would be directly hook lifted onto deck.&nbsp;</span></p><p>&nbsp;</p><p><span style=\"background-color:white;\">At the destination, they would again be loaded on a trailer and would reach the factory.</span><span style=\"color:hsl(150,75%,60%);\"> </span><span style=\"color:hsl(0,0%,0%);\">Nowhere between</span><span style=\"color:hsl(150,75%,60%);\"> </span><span style=\"background-color:white;\">the source and destination, would no hand ever touch what’s within those closed walls of containers.</span></p><p>&nbsp;</p><p><span style=\"color:hsl(30,75%,60%);\"><strong>In 2022</strong></span></p><p><span style=\"background-color:white;\">With </span><span style=\"background-color:white;color:hsl(0,0%,0%);\">better infra</span><span style=\"background-color:white;color:hsl(270,75%,60%);\">,</span><span style=\"background-color:white;\"> expansion of connected rail-industry networks, advanced mechanical devices in port containerization in just 66 years have seen an exponential surge.&nbsp;</span></p><p>&nbsp;</p><p>The shipping industry which was mostly about transporting luxurious goods, lifestyle products, and industrial products would now be so embedded in everyone’s life that you never know that the cloth you wear has its raw material brought from India, manufactured in Bangladesh, buttons made in Germany, labels printed in US, assembled in China and finally shipped back to different parts of globe.&nbsp;</p><p>&nbsp;</p><p>Today more than 90% of global trade volume is through sea route in those containerized vessels. The cost effectiveness, lower turnaround time, the visibility of supply chain management and digital transformation has increased the global trade volume to hit a massive scale. Just to give you an idea, <span style=\"background-color:white;color:#202124;\">The value of global trade rose to a record&nbsp;<strong>$7.7 trillion</strong>&nbsp;in Q1 2022, an increase of about $1 trillion relative to Q1 2021, according to UNCTAD\'s Global Trade Update published on 7 July.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202124;\">At any time, there are roughly 20 million containers sailing afloat which could be carrying trivial products as meat, egg, banana, to lifestyle products as clothes, shoes computers to giant industrial stuffs such as choppers, wind mills, cars.</span></p><p>&nbsp;</p><p>With advancement in technology, this world is rapidly evolving. The shipping industry is slowly but steadily catching up with the digital transformations happening across different verticals.&nbsp;</p><p>&nbsp;</p><p>This growth would not stop here but would scale itself to new horizons. <span style=\"background-color:white;color:#202124;\">The scale is so much that one-player alone cannot bring substantial changes. It\'s high time for all of us to start <strong>reimagining container logistics</strong>: to innovate and realign the efficiency even further.</span></p><p>&nbsp;</p><p><span style=\"background-color:white;color:#202124;\">Time is suitable to collectively leverage the power of technology, do</span><span style=\"background-color:white;color:hsl(30,75%,60%);\"> <strong>sustainable</strong> <strong>innovations</strong></span><span style=\"background-color:white;color:#202124;\"> and add a </span><span style=\"background-color:white;color:hsl(30,75%,60%);\"><strong>Phygital</strong></span><span style=\"background-color:white;color:#202124;\"> touch to the services to ride the growth opportunities present.</span></p>', NULL, NULL, 1, 30, '2022-07-19 12:07:47', '2022-07-19 12:07:47'),
(166, '<p><span style=\"color:hsl(30,75%,60%);\"><strong>Change is the only constant.&nbsp;</strong></span></p><p>&nbsp;</p><p>Living in a world which is changing rapidly, only option left to fight and win is to adapt to the ever-evolving market dynamics.</p><p>&nbsp;</p><p>End of 2019 brought with it COVID-19, which for once, have halted the global trade and life in general.&nbsp;</p><p>&nbsp;</p><p>Control of COVID-19 spread brought back normalcy in business with economies opening and imports/exports of goods rising and hence demand for containers increasing but there are yet not enough containers in circulation due to congestion in ports, depots, lockdown in China and Russia- Ukraine conflict.</p><p>&nbsp;</p><p>2021-22 marked the boom in e-commerce &amp; digital portals, which brought with it huge supply chain mismatches.&nbsp;</p><p>&nbsp;</p><p><span style=\"background-color:rgb(255,255,255);color:rgb(55,55,55);\">As per the latest market report by Technavio, The global container leasing market size is expected to grow by </span><strong>22.22 million TEU</strong><span style=\"background-color:rgb(255,255,255);color:rgb(55,55,55);\">&nbsp;from 2020 to 2025, at a </span><strong>CAGR of 14.92%</strong></p><p>&nbsp;</p>', NULL, NULL, 1, 33, '2022-07-19 15:56:24', '2022-07-19 15:56:24'),
(175, '<p><span style=\"color:hsl(30,75%,60%);\"><strong>ARCON’s</strong></span><strong> &nbsp;</strong><span style=\"color:hsl(30,75%,60%);\"><strong>ONE-WAY container movement&nbsp;</strong></span><strong> </strong>paving the way to bringing operational efficiency in container management. Containerization as an industry has rapidly evolved since its inception. Constant fluctuations and technological advancements in global supply trade has underscored the need to redefine container solutions.</p><p>&nbsp;</p><p>ARCON was born out of a growing need to use technology and solutions to increase operational efficiency and enhance sustainability, while creating an enriching workspace to reimagine the global logistics landscape.</p><p>&nbsp;</p><p><span style=\"color:hsl(30,75%,60%);\"><strong>One-Way</strong></span> container movement, one of ARCON’s core services, empowers its stakeholders/partners to freely exchange containers, thus lowering logistics costs, reducing overall empty repositioning and improving the environment by reducing carbon emissions, whilst addressing their pain points. By developing a strong infrastructure and network, through the power of technology, ARCON has been able to unlock this blazing new way for its partners. Key benefits, among others, include:</p><p>&nbsp;</p><p>* Zero capital investment, in-built insurance and damage protection</p><p>* Hassle-free depot management, storage and repairs</p><p>* No inventory repositioning and long-term commitment</p><p>* Demand fluctuation and flexibility</p><p>* Tech-driven solutions</p><p>&nbsp;</p><p>Top to benefit would be the NVOCCs, shipping lines, freight forwarders, container trading companies, container depot operators, multinational transport operators, leasing companies, exporters and importers.</p><p>&nbsp;</p><p>Among other benefits, One-Way container movement helps shipping lines and NVOCCs reduce empty repositioning, thereby saving on operational efforts and on empty movement costs. Also, it enables shipping lines to supply their surplus fleet to create new resources of revenue and save on storage costs due to idling assets.</p><p>&nbsp;</p><p>For exporters and importers, one of the biggest pain areas is high detention and demurrage costs. Shipping lines charge detention and demurrage for using containers beyond the agreed free time at both load ports and destination ports.&nbsp;</p><p>&nbsp;</p><p>One-Way container movement of ARCON offers flexible options, where an exporter or importer can either book a container directly with ARCON or with a shipping line as Shipper’s Own Container (SOC) and can then simply return the container at ARCON’s yard at the destination, thus saving high costs otherwise paid to the shipping lines or NVOCC. Being an SOC, the container can also be used as a temporary storage at a fraction of the cost.&nbsp;</p><p>&nbsp;</p><p>So, for your next container movement ,<span style=\"color:hsl(30,75%,60%);\"><strong> ARCON’s ONE WAY IS THE NEW WAY.</strong></span></p><p>&nbsp;</p><p><span style=\"color:hsl(30,75%,60%);\"><strong>ARCON</strong></span> is a part of the <span style=\"color:hsl(30,75%,60%);\"><strong>Saksham</strong></span> Group of Companies, one among the largest global conglomerates in logistics spanning project logistics, chemical transportation, container trading, custom broking and IT solutions, highlighted a release.</p>', NULL, NULL, 1, NULL, '2023-07-12 09:58:07', '2023-07-12 09:58:07'),
(181, '<p>The 1 Year PGP course is aimed at students who have completed their BE/ B.Tech and/or have working experience and wants to up-skill their Engineering skill by adding industry-relevant knowledge.</p><h4>Sailent Feature :</h4><ul><li>Industry designed curriculum and state of the art learning resources exposing participants to the latest technologies &amp; methods in the automotive ecosystems</li><li>Integrated internship opportunities and emphasis on employability.</li><li>Fully computerised learning modules of automotive systems, imported from Germany.</li><li>Hybrid &amp; Electric Vehicle technology is key part of the learning program.</li></ul><h4>Key Domains :</h4><ul><li>Advanced Automotive System (EV/HV/ Autotronics)</li><li>EV/HV systems</li><li>Convetional Drive Train</li></ul>', NULL, NULL, 1, 35, '2023-07-20 07:30:01', '2023-07-20 07:30:01'),
(182, 'QCoWBxTGVNQoUgkfVivxNOYnst44p17zlGzZnbdL.pdf', 'PGP Automobile Manufacturing.pdf', 3997723, 4, 35, '2023-07-20 07:30:01', '2023-07-20 07:30:01'),
(183, '<p>The 5 + 3 Months ACP course is aimed at the students who have pursuing/completed their Diploma/ BE/ B.Tech and/or have working experience, who wants to up-skill their Engineering skill by adding industry-relevant knowledge.</p><h4>Sailent Feature :</h4><ul><li>Integrated internship opportunities and emphasis on employability.</li><li>Fully computerised learning modules of automotive systems, imported from Germany.</li><li>Hybrid &amp; Electric Vehicle technology is key part of the learning program.</li></ul><h4>Key Domains :</h4><ul><li>Advanced Automotive System (EV/HV/ Autotronics)</li><li>EV/HV systems</li><li>Convetional Drive Train</li></ul>', NULL, NULL, 1, 40, '2023-07-20 07:49:49', '2023-07-20 07:49:49'),
(184, 'VRUrLdY3RUXfQTjvPyWscrH9rBcWQNlvo8aFgPYd.pdf', 'ACP Plastics & Machining.pdf', 3982242, 4, 40, '2023-07-20 07:49:49', '2023-07-20 07:49:49');

-- --------------------------------------------------------

--
-- Table structure for table `article_resources_mapping`
--

CREATE TABLE `article_resources_mapping` (
  `id` bigint UNSIGNED NOT NULL,
  `article_id` bigint UNSIGNED DEFAULT NULL,
  `resource_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `article_tags_mapping`
--

CREATE TABLE `article_tags_mapping` (
  `id` bigint UNSIGNED NOT NULL,
  `article_id` bigint UNSIGNED DEFAULT NULL,
  `tag_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medias`
--

CREATE TABLE `medias` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `size` int UNSIGNED NOT NULL COMMENT 'In bytes',
  `models` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `medias`
--

INSERT INTO `medias` (`id`, `name`, `original_name`, `mime_type`, `size`, `models`, `created_at`, `updated_at`) VALUES
(1, 'Grm6ymURWgqXRhiczHqvTHBv9ogxwX1AQjhTStFI.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 02:27:24', '2022-06-09 02:27:24'),
(2, 'PH9enR1zD5I5zqcTB1rHVztGV8g1EoIMhrw02Ibc.png.png', 'Screenshot (3).png', 'image/png', 267704, 'articles', '2022-06-09 02:28:49', '2022-06-09 02:28:49'),
(3, 'BeobFhehcRU25IlVQOJA45S2mhcZwR9lb4GnmLDN.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 02:32:35', '2022-06-09 02:32:35'),
(4, 'Jmwa7pgEX1W8Ee8CQ0oeAUG39Np70PJ8HFZ20g5t.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 02:38:51', '2022-06-09 02:38:51'),
(5, 'vZgQhloTS650WLAlZ0xRcBjVC9Rp3yYGdEALlR0U.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 02:48:29', '2022-06-09 02:48:29'),
(6, 'iwgZxNXzs4wtxfNNeh0kOoZz3MEZN9ZLMU1mofO0.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 02:53:06', '2022-06-09 02:53:06'),
(7, 'oShpxyrpCmC1tWu5p6B6He34DxUqQ3Z1e7jhXwAE.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 05:18:39', '2022-06-09 05:18:39'),
(8, 'D1cyqa3rOlUGJTvAjSzoufGkqBLXlBEGM7jZqjdh.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 05:47:13', '2022-06-09 05:47:13'),
(9, 'INC1Om9EeCmHkcnf5sAd9NuhSCpxDnO3AST7O7RY.png.png', 'Screenshot (1).png', 'image/png', 1688370, 'articles', '2022-06-09 13:01:18', '2022-06-09 13:01:18'),
(10, 't7pTv9dfllvViwWhOPOoieUECE8eRJqUukWNslZU.png.png', 'Screenshot (1).png', 'image/png', 1688370, 'articles', '2022-06-09 13:04:44', '2022-06-09 13:04:44'),
(11, '8t55eLwzLoBz43UHxt1pxCJKgaSUjAKB3dZb2pHu.png.png', 'Screenshot (1).png', 'image/png', 1688370, 'articles', '2022-06-09 13:12:48', '2022-06-09 13:12:48'),
(12, 'lhsrfmX7cHRkkuvJNs2obUgMEvd4xgud3MJq203W.png.png', 'Screenshot (2).png', 'image/png', 1504188, 'articles', '2022-06-09 13:13:25', '2022-06-09 13:13:25'),
(13, 'SIaTIh048hVmLAeHY2t1ah847Cb9mNhpiwdDbmMr.jpg.jpg', '33_1_B747-400.jpg', 'image/jpeg', 30249, 'articles', '2022-06-09 13:26:38', '2022-06-09 13:26:38'),
(14, 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'bajaj-chetak-electric-scooter-new-plant-launch-4-747x420.jpg', 'image/jpeg', 92763, 'articles', '2022-06-13 11:04:54', '2022-06-13 11:04:54'),
(15, 'vbvJt39a3nKjWh7a3oa9QyDORqAhAvQKiGKaE5lx.png.png', 'google-contacts-hero.png', 'image/png', 153698, 'articles', '2022-06-13 11:12:20', '2022-06-13 11:12:20'),
(16, 'tHXZRP3h47abx2f7qIT8WfpiMXSq9ibNkGy5E6LM.jpg.jpg', 'Google-Talk.jpg', 'image/jpeg', 38382, 'articles', '2022-06-13 11:19:30', '2022-06-13 11:19:30'),
(17, '4nj8Y8WHsVwGZfTlGykOjoM5rFfIOok4410WgCSU.jpg.jpg', 'Google-Talk.jpg', 'image/jpeg', 38382, 'articles', '2022-06-13 11:20:32', '2022-06-13 11:20:32'),
(18, 'H5jd4UcC5zJ6BOjwcNZJS8CahqwWlipgNJ0cRlKv.jpg', '33_1_B747-400.jpg', 'image/jpeg', 30249, 'articles', '2022-06-20 16:11:47', '2022-06-20 16:11:47'),
(19, 'i1dPm3CjAAiXKocLpQdPqXlF3Pwmb9nAw4XBZiDY.jpg', '1556263682019.jpg', 'image/jpeg', 5095, 'articles', '2022-06-20 17:51:56', '2022-06-20 17:51:56'),
(20, 'AquZulKnHfSuQ0DwsWYCloH5SWkFwxaIaCv4TXry.jpg', '33_1_B747-400.jpg', 'image/jpeg', 30249, 'articles', '2022-06-20 17:52:22', '2022-06-20 17:52:22'),
(21, 'Na225iRj2TvX16AMtBvTyt0UZSqeHWYESr19K0FE.jpg', 'tHXZRP3h47abx2f7qIT8WfpiMXSq9ibNkGy5E6LM.jpg.jpg', 'image/jpeg', 38382, 'articles', '2022-06-20 17:53:49', '2022-06-20 17:53:49'),
(22, 'ERef9JjdrAJhADrdplhiiby7KIsNRoObfkjFKLfU.png', 'vbvJt39a3nKjWh7a3oa9QyDORqAhAvQKiGKaE5lx.png.png', 'image/png', 153698, 'articles', '2022-06-20 17:54:22', '2022-06-20 17:54:22'),
(23, 'JdUko6WROr1L22K6jZsfONy9CaV8i9Skh3EfwokR.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-20 17:55:07', '2022-06-20 17:55:07'),
(24, 'UKBJi9S2gvjfGMFm427558dgaslR5gGfCwp7PNKP.jpg', '1556263682019.jpg', 'image/jpeg', 5095, 'articles', '2022-06-20 17:56:27', '2022-06-20 17:56:27'),
(25, 'dJeWwhlMR7g65WLCgATORsAxTTWv3QBqVCmZNgAy.jpg', '33_1_B747-400.jpg', 'image/jpeg', 30249, 'articles', '2022-06-20 17:56:45', '2022-06-20 17:56:45'),
(26, '96Tnd0MG8ryD0Kb6dKT9KXmE5ZHsEtUmWAZjl6Ya.jpg', '33_1_B747-400.jpg', 'image/jpeg', 30249, 'articles', '2022-06-20 18:03:12', '2022-06-20 18:03:12'),
(27, 'VM5ZQN6cNh2fFh3BUFdaJQDYEIdOZRzhE3F9ws6C.jpg', '1.jpg', 'image/jpeg', 64452, 'articles', '2022-06-20 19:53:03', '2022-06-20 19:53:03'),
(28, 'JDjEge2d5PgLvocgU5f9C5ex4z6ehJJQUwSZElTc.jpg', '2.jpg', 'image/jpeg', 63255, 'articles', '2022-06-20 19:53:24', '2022-06-20 19:53:24'),
(29, '9MgQlH3morGL97uceDhHaff06LlB7jWXVllgkmMx.jpg', '3.jpg', 'image/jpeg', 71381, 'articles', '2022-06-20 19:53:44', '2022-06-20 19:53:44'),
(30, 'xOekmbGg9DRCzWEX8LBv9bnJIciwzKsCrLiu9379.jpg', 'article-2.jpg', 'image/jpeg', 45985, 'articles', '2022-06-20 19:55:41', '2022-06-20 19:55:41'),
(31, 'KQyWcEGtF49XKBYFqX16GDlTVqINFWhzUsY6QXxI.jpg', '2.jpg', 'image/jpeg', 63255, 'articles', '2022-06-20 19:56:15', '2022-06-20 19:56:15'),
(32, 'sN2s1wcR9HfLyl9SYhBsLRsNJNKuwQYTWAkBdNn6.jpg', 'article-1.jpg', 'image/jpeg', 48360, 'articles', '2022-06-20 19:57:55', '2022-06-20 19:57:55'),
(33, 'qT45EeLmQ5lN6EgFny6tchxVwBNDDJceUTzUz2Lm.jpg', 'article-3.jpg', 'image/jpeg', 78726, 'articles', '2022-06-20 19:58:21', '2022-06-20 19:58:21'),
(34, 'h1CiUsSlAc33Lwq1JwwkKtRfyQygBulOHSBPGhJD.jpg', '1655049799304.jpg', 'image/jpeg', 840522, 'articles', '2022-06-21 12:10:13', '2022-06-21 12:10:13'),
(35, 'QIIB6nyUWrmp3QjVBjVm453R1LjzZuiRpEmXZR3r.jpg', 'international-yoga-day-2022-141655784632702.jpg', 'image/jpeg', 154148, 'articles', '2022-06-21 12:11:30', '2022-06-21 12:11:30'),
(36, 'JguqD5k01ABcDyn7lPc2v6UCspAgxblafOYSme9f.jpg', 'international-yoga-day-2022-141655784632702.jpg', 'image/jpeg', 154148, 'articles', '2022-06-21 12:30:56', '2022-06-21 12:30:56'),
(37, 'HJKicpJtWqTO13QSHLxrryfFFDH6Kj2rN7oKofdv.jpg', 'anirain (2)1655791457632.jpg', 'image/jpeg', 198351, 'articles', '2022-06-21 12:31:28', '2022-06-21 12:31:28'),
(38, 'Cnp3t52LSGs7qMDQGa5AmTf5SYf9oY5XYTTIHnOm.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-21 18:21:11', '2022-06-21 18:21:11'),
(39, 'YuX7Nxh5Tbox5tUT2YNjOwgN8N2RpQkFxSkrnvbM.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 13:11:30', '2022-06-22 13:11:30'),
(40, 'WTweaBsepB78xsdbtqNd4hUjJYiNawRJJZNhrVhM.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 13:48:10', '2022-06-22 13:48:10'),
(41, 'sbt0H50ELsUqifAro3IAWYwS3rPk28WQkAg2ru6k.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 13:50:05', '2022-06-22 13:50:05'),
(42, 'IUnavvlTx0WPxsUn4CEJoFzWflAjqpyCz7jN6m2i.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 13:50:48', '2022-06-22 13:50:48'),
(43, 'VZ73aAPMU3YJf3ayML7h4k2yGdtVa5InnWSSL2RZ.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 13:50:57', '2022-06-22 13:50:57'),
(44, '1LKhLDW1QgjxEeKOlULXtXVRP9YX8dV7xIfamHwk.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 13:59:47', '2022-06-22 13:59:47'),
(45, 'ydIjVE6rOKQzQanrBazNESkkcbUxg6X9FTbpzPiP.png', 'vbvJt39a3nKjWh7a3oa9QyDORqAhAvQKiGKaE5lx.png.png', 'image/png', 153698, 'articles', '2022-06-22 14:00:03', '2022-06-22 14:00:03'),
(46, 'X3Cpb5vpclyl2LdwQdMJaaLb5fOxxpumhrbHdFo2.jpg', 'international-yoga-day-2022-141655784632702.jpg', 'image/jpeg', 154148, 'articles', '2022-06-22 15:01:47', '2022-06-22 15:01:47'),
(47, 'dEKegIYZjDY5x4pH0thcpXkD0Bnhw5Ggt4gn8tkM.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 16:31:22', '2022-06-22 16:31:22'),
(48, 'bVKl77nyIb9qotCzb7YY0vkCQ6R1bTvvWrSTZZXU.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 16:42:56', '2022-06-22 16:42:56'),
(49, 'mTuAq5V25w2xeZFZPsoiZvRnyIwDVcUZmRwaRg0b.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 16:43:19', '2022-06-22 16:43:19'),
(50, 'hCErEXme03vw32OK4S4i3EZiTV2yk77J5kwQrxx8.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 17:15:29', '2022-06-22 17:15:29'),
(51, 'tp96Cizdk9ycZLxhgiCc6McEe03bbUmM0pUcAmzB.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 17:15:59', '2022-06-22 17:15:59'),
(52, '9xEnQDXAUOjdDBT0wpBg3NNJI7jtuP69nlf0Fb87.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 17:19:03', '2022-06-22 17:19:03'),
(53, 'QOjXJiMxtjDqpDZCraVmdmI1IUmfcY2ljjA5OXVo.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 17:20:27', '2022-06-22 17:20:27'),
(54, 'eKw06AIufW5wvhBz75K0ZW1MIs07SkNnMghfiapS.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 17:55:55', '2022-06-22 17:55:55'),
(55, 'CSTfAjxggNajlg6bmOkOn7jGrgpsfABm5VnIJGU8.jpg', '1556263682019.jpg', 'image/jpeg', 5095, 'articles', '2022-06-22 17:56:01', '2022-06-22 17:56:01'),
(56, 'MhXGYI0c2zUHT1suRecUy0VSMY2Lv2jv08A7bjVi.jpg', 'tHXZRP3h47abx2f7qIT8WfpiMXSq9ibNkGy5E6LM.jpg.jpg', 'image/jpeg', 38382, 'articles', '2022-06-22 17:56:13', '2022-06-22 17:56:13'),
(57, 'oPcSjbBCj1QNdSv6L33Slxe3pBCTXcKeO4kvwq4s.jpg', 'ZEyivWPOhopEfHqdjqBUWNFxNvWGnxttPq44R1Nc.jpg.jpg', 'image/jpeg', 92763, 'articles', '2022-06-22 17:56:17', '2022-06-22 17:56:17'),
(58, 'CbhOK2rO6svXGWYr9whdr3TMRBVKO5l1Jsnk6wnf.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-22 19:28:15', '2022-06-22 19:28:15'),
(59, 'wo2ijlOIYGND7ROdka1jvtdrpREiXsknbEy2risR.jpg', 'logistics-management.jpg', 'image/jpeg', 20671, 'articles', '2022-06-23 11:02:23', '2022-06-23 11:02:23'),
(60, 'XqBgjU5Buv7q7dsMgl0bZSWcWmCtgfwzFSTWft8V.png', 'images.png', 'image/png', 7697, 'articles', '2022-06-23 12:39:44', '2022-06-23 12:39:44'),
(61, 'INsXK0I5kY7M6XC20sEK3PhcFvPeDmntISGCaMyG.jpg', 'OnTheDraw (1).jpg', 'image/jpeg', 10537, 'articles', '2022-06-23 12:51:41', '2022-06-23 12:51:41'),
(62, '2dd5vS6yHMx7KhCqI10i4TRkAiHunlS0xf1TX16X.jpg', '18hyngg_Agnipath scheme 23.jpg', 'image/jpeg', 194892, 'articles', '2022-06-23 13:49:36', '2022-06-23 13:49:36'),
(63, 'dWGmR63yq5bKiJ6hUqJXd3CXVBE2czwjsEqW7vKp.jpg', 'seaco-global-containers-1-2048x1639.jpg', 'image/jpeg', 542040, 'articles', '2022-06-23 16:47:33', '2022-06-23 16:47:33'),
(64, 'c7xy3uY6ac7Re9FRzXhVfPesSaNLiXgENb8HEBdT.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-23 18:32:30', '2022-06-23 18:32:30'),
(65, 'J9Soxq738kBTCdvuFyIKjc3IB227V9zwDzsG7pTB.jpg', 'ARCON_Logo-01.jpg', 'image/jpeg', 195307, 'articles', '2022-06-24 10:20:50', '2022-06-24 10:20:50'),
(66, 'lhfvEcURowZGaPDpHDmQopXkrpX09nxFLQjfAbqY.jpg', 'ARCON_Logo-01.jpg', 'image/jpeg', 195307, 'articles', '2022-06-24 10:24:48', '2022-06-24 10:24:48'),
(67, 't106iUyducfeoXL4APQ6RjSGDx17SOKR7dvOotCR.jpg', 'logistics-management.jpg', 'image/jpeg', 20671, 'articles', '2022-06-27 12:11:21', '2022-06-27 12:11:21'),
(68, 'y7JQCycAThSU0B175l0ZWrUb16aiZ3JaCbmFRe5a.jpg', 'logistics-management.jpg', 'image/jpeg', 20671, 'articles', '2022-06-27 12:59:36', '2022-06-27 12:59:36'),
(69, 'avzD7W6OqYBShSjBexglbYjMLKLLykqeM1pRoimg.jpg', 'logistics-management.jpg', 'image/jpeg', 20671, 'articles', '2022-06-27 13:02:25', '2022-06-27 13:02:25'),
(70, 'A9HOq39ZT4I6FWgE46d1EcpdH0j72P7TiXGRV0T9.png', 'images.png', 'image/png', 7697, 'articles', '2022-06-27 16:01:05', '2022-06-27 16:01:05'),
(71, 'yT6bzw6IlEF6NNHiWB0YNFceUArY3Bf4A4nJDiJd.jpg', 'OnTheDraw.jpg', 'image/jpeg', 42983, 'articles', '2022-06-27 16:15:58', '2022-06-27 16:15:58'),
(72, 'smTvFZeDpnY6Ebzrl5aPRKZsp9BOSGm7TtdHMurS.jpg', 'ARCON_Logo-01.jpg', 'image/jpeg', 195307, 'articles', '2022-06-29 11:21:59', '2022-06-29 11:21:59'),
(73, 'Gv2aLvcgcwHirRRfcibJNAujSkoqhUvRIYIw8rqO.png', 'images.png', 'image/png', 7697, 'articles', '2022-06-30 18:00:57', '2022-06-30 18:00:57'),
(74, '2fiMG8PixwLLDBOlnuQ0m8g5W6fxeEIh1FV09kBP.png', 'images.png', 'image/png', 7697, 'articles', '2022-06-30 18:04:37', '2022-06-30 18:04:37'),
(75, 'lgO0f2ILD5eLiCVlpCHip5lHDtneQenU5dpUfFDl.png', '29.06 (2).png', 'image/png', 825699, 'articles', '2022-07-05 09:40:46', '2022-07-05 09:40:46'),
(76, 'u22fxTR59MBQ3M7M8D1I1nygSlWaKeRVkwkCGv9j.png', '1111111111111.png', 'image/png', 827720, 'articles', '2022-07-05 15:59:16', '2022-07-05 15:59:16'),
(77, 'ZtE78Ly3XXDASmz6k1a4ABdmiitz7a42ZcfMgQYb.jpg', '20-steel-dry-cargo-container-500x500.jpg', 'image/jpeg', 46329, 'articles', '2022-07-06 18:11:05', '2022-07-06 18:11:05'),
(78, 'NnqFswz9BkyisGOTN4Z9lrQW73LXImWzcqGUEWCe.jpg', 'banner2a.jpg', 'image/jpeg', 272533, 'articles', '2022-07-06 18:20:20', '2022-07-06 18:20:20'),
(79, 'EuILxeRVHKikmRjt3IsVCdSHm7cHTKXfMAstPuOQ.png', '06.07 (2).png', 'image/png', 225687, 'articles', '2022-07-07 15:42:53', '2022-07-07 15:42:53'),
(80, 'cxQeSmnxVOMrFG3HJmOSZsyKLjVzhqPcVaZJ4YcO.png', '06.07 (2).png', 'image/png', 225687, 'articles', '2022-07-07 15:44:36', '2022-07-07 15:44:36'),
(81, 'd3bfuXekQ8ayztWB6D6qjt3ollVQm8M0YoaD3DR1.png', '07.07 2022(3).png', 'image/png', 409327, 'articles', '2022-07-11 09:40:19', '2022-07-11 09:40:19'),
(82, 'tLg3ytp4VFu60maQOheEpoOIqceShJzsXdUMeDNz.png', '07.07 2022 (6).png', 'image/png', 247312, 'articles', '2022-07-11 11:21:52', '2022-07-11 11:21:52'),
(83, 'bhwdHEX73JWj4Zg3pLPGYNuGfju37tiWXxlV5cr4.jpg', 'logistics-management.jpg', 'image/jpeg', 20671, 'articles', '2022-07-12 17:30:35', '2022-07-12 17:30:35'),
(84, 'V32CX4gKiPDUEFxfNffIczRHZXUZ4M5oT6xtZMsr.png', 'ARCON_Logo_SG-01.png', 'image/png', 50303, 'articles', '2022-07-13 10:54:04', '2022-07-13 10:54:04'),
(85, '2m77uOFRtPwPbjfOTAkTYHyv0dNCTm20qbGeLeaq.jpg', 'photo-1537531579368-1af433cf6f06.jpg', 'image/jpeg', 112214, 'articles', '2022-07-13 15:13:33', '2022-07-13 15:13:33'),
(86, 'gKAeahJY2fvNz1KE84KJC67KIz8WMgK3CjohXdPu.jpg', 'Malcolm-McLean.jpg', 'image/jpeg', 61008, 'articles', '2022-07-14 14:04:56', '2022-07-14 14:04:56'),
(87, 'nyIUAClcGHgCH7KhjG15e8syOymUpPUsJW2ZQ5mP.png', 'Tumbler 2 (2).png', 'image/png', 1023256, 'articles', '2022-07-15 09:20:06', '2022-07-15 09:20:06'),
(88, 'v0NnBFOAryoB5uvJYl8tiI8QbOqilgAtS33rJvYZ.jpg', 'Capture.JPG', 'image/jpeg', 117710, 'articles', '2022-07-15 15:32:14', '2022-07-15 15:32:14'),
(89, 'WFjBMXyB2w6GYTVONmblsL0bJbbMgvaen4hR8nPJ.png', 'Group 101280.png', 'image/png', 79027, 'articles', '2022-07-15 15:32:45', '2022-07-15 15:32:45'),
(90, '86PYvv2tcNu8UiMQ5yrS0mME616UugserA3JyLVa.jpg', 'Capture.JPG', 'image/jpeg', 117710, 'articles', '2022-07-15 15:34:03', '2022-07-15 15:34:03'),
(91, 'xpFkNnsTGmCmRyLP5nuLkYE8dC8fIlwk37jTQgLS.jpg', 'containership-preprod-landing-page-1900x809-lazy-load (1).jpg', 'image/jpeg', 116467, 'articles', '2022-07-15 17:11:32', '2022-07-15 17:11:32'),
(92, 'JJSBV0fP3BENh8JbDiSFp9gUbAudFEk8svUZqJaO.jpg', 'istockphoto-479431970-612x612.jpg', 'image/jpeg', 59007, 'articles', '2022-07-18 15:54:22', '2022-07-18 15:54:22'),
(93, 'w7kQ2AyhHCpxuJ4zwv9ri7JX886lAVpUaHoUaSDi.jpg', 'ARCON_Logo-01.jpg', 'image/jpeg', 195307, 'articles', '2022-09-28 11:27:06', '2022-09-28 11:27:06'),
(94, 'XnVa8R2X23l3pxFj4Q8VaN2pAKeEwMz82Fxx7q7i.jpg', 'shutterstock_2151657351.jpg', 'image/jpeg', 311800, 'articles', '2022-09-28 11:31:35', '2022-09-28 11:31:35'),
(95, 'IVt1AW7Hzei1ghr3HYMPnOLPZR9Mj0pMmkZGw4mu.jpg', 'One Way Container Movement.jpg', 'image/jpeg', 408010, 'articles', '2022-09-28 12:18:48', '2022-09-28 12:18:48'),
(96, 'w2xwmqcm1Oami1QJUBBxV2PzNc4y04AsY454Skou.jpg', 'pg.jpg', 'image/jpeg', 316535, 'academics', '2023-07-19 12:36:02', '2023-07-19 12:36:02'),
(97, '4EQFESsGmX6wRG5cqW5SdEbi7DqzVOg4eGegxlYz.jpg', 'pg.jpg', 'image/jpeg', 316535, 'academics', '2023-07-19 12:36:48', '2023-07-19 12:36:48'),
(98, 'H3mCLKhwO2IWzO675ZB1tcAt4jRa48OxP2qH40zs.jpg', 'pg.jpg', 'image/jpeg', 316535, 'academics', '2023-07-19 13:09:13', '2023-07-19 13:09:13'),
(99, '3iyUEwVbkTFYs01inEP33tiuOvAFUF5PBMrCr8fk.jpg', 'pg.jpg', 'image/jpeg', 316535, 'academics', '2023-07-19 13:11:33', '2023-07-19 13:11:33'),
(100, 'eA9ZRHyl70Ha38HVmBKsNJqPquQaQMB6MTapKJH4.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-19 13:59:36', '2023-07-19 13:59:36'),
(101, 'ML3Nxds5iKUKaNzzTFpNl9IysjUX6QHBMxgX5kPh.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-19 14:02:17', '2023-07-19 14:02:17'),
(102, 'bnZdTXkX40rpkQIPEQHB98wWV9aFpF7hhpeD96tf.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-20 06:08:06', '2023-07-20 06:08:06'),
(103, 'cxNTt9BBJkpGOGBRVmdFj4vf0FMVKVgpQ8N8t9WI.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-20 06:13:26', '2023-07-20 06:13:26'),
(104, '4YzlrgCrnGVrI1DkSoGA1ARx2JbbPyQawV3abv6M.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-20 06:58:01', '2023-07-20 06:58:01'),
(105, 'yRB5pM93ENLztfYPjVZJlXLWgDX67tBH6rAPNbHm.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-20 06:59:33', '2023-07-20 06:59:33'),
(106, 'Ub0A3KoJFlhVG2cPJey5bnTDiO9BizUbu4ThwvwS.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-20 07:01:16', '2023-07-20 07:01:16'),
(107, '17UnjA2ZtpqfSOlVYGWfgzeBXyHaj2uN5SCLVX0Z.pdf', 'PGP Automobile Systems.pdf', 'application/pdf', 3988787, 'academics', '2023-07-20 07:04:41', '2023-07-20 07:04:41'),
(108, 'QCoWBxTGVNQoUgkfVivxNOYnst44p17zlGzZnbdL.pdf', 'PGP Automobile Manufacturing.pdf', 'application/pdf', 3997723, 'academics', '2023-07-20 07:23:47', '2023-07-20 07:23:47'),
(109, 'p0kBZv7aHX8hV3T2X9LtoID35mBySjh7hJuLhkfp.jpg', 'skills.jpg', 'image/jpeg', 290651, 'academics', '2023-07-20 07:45:44', '2023-07-20 07:45:44'),
(110, 'VRUrLdY3RUXfQTjvPyWscrH9rBcWQNlvo8aFgPYd.pdf', 'ACP Plastics & Machining.pdf', 'application/pdf', 3982242, 'academics', '2023-07-20 07:46:08', '2023-07-20 07:46:08');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2022_06_06_101611_create_sessions_table', 1),
(7, '2022_06_06_132526_create_article_table', 1),
(8, '2022_06_06_133755_create_article_content_table', 1),
(9, '2022_06_06_134107_create_tags_table', 1),
(10, '2022_06_06_134137_create_category_table', 1),
(11, '2022_06_06_134235_create_article_category_mapping_table', 1),
(12, '2022_06_06_134247_create_article_tags_mapping_table', 1),
(13, '2022_06_07_124600_add_slug_in_tags_table', 2),
(14, '2022_06_08_112633_remove_foreign_relationship_in_article_categories_mapping_table', 3),
(15, '2022_06_08_112938_remove_article_foreign_relationship_in_article_categories_mapping_table', 4),
(16, '2022_06_08_113059_rename_column_category_id_to_resource_id_in_article_categories_mapping_table', 5),
(17, '2022_06_08_113342_rename_article_categories_mapping_and_categories_table', 6),
(18, '2022_06_08_113552_add_foreign_relationship_in_article_resources_mapping_table', 7),
(19, '2022_06_08_120426_add_meta_tags_column_in_article_table', 8),
(20, '2022_06_08_122740_remove_article_foreign_relationship_in_article_content_table', 9),
(21, '2022_06_08_122826_remove_article_foreign_relationship_in_article_resources_mapping_table', 9),
(22, '2022_06_08_122857_remove_article_foreign_relationship_in_article_tags_mapping_table', 9),
(23, '2022_06_08_123101_rename_article_to_articles_table', 10),
(24, '2022_06_08_123224_add_article_foreign_relationship_in_article_resources_mapping_table', 11),
(25, '2022_06_08_123258_add_article_foreign_relationship_in_article_tags_mapping_table', 11),
(26, '2022_06_08_123325_add_article_foreign_relationship_in_article_content_table', 11),
(27, '2022_06_09_062810_create_medias_table', 12),
(28, '2022_06_09_125606_add_image_size_in_articles_table', 13),
(29, '2022_06_13_154459_create_topics__table', 14),
(31, '2022_06_21_110027_add_from_email_in_topics_table', 15),
(32, '2022_06_21_112236_add_requestor_email_subject_in_topics_table', 16),
(33, '2022_06_21_115705_add_requestor_emails_in_topics_table', 17),
(34, '2022_06_28_154751_add_email_template_in_topics_table', 18),
(35, '2022_07_01_115929_add_from_email_password_in_topics_table', 19),
(36, '2022_07_11_124226_add_status_in_articles_table', 20),
(38, '2023_07_18_173204_create_submissions_table', 21),
(39, '2023_07_19_171533_add_type_in_articles_table', 22),
(40, '2023_07_19_181402_add_start_end_date_in_articles_table', 23),
(41, '2023_07_19_190809_add_title_media_id_in_article_content_table', 24);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `resources`
--

INSERT INTO `resources` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'case studies', 'case-studies', '2022-06-07 09:59:35', '2022-06-07 09:59:35'),
(2, 'articles', 'articles', '2022-06-07 09:59:35', '2022-06-07 09:59:35'),
(3, 'Expert Roundups', 'expert-roundups', '2022-06-09 13:24:08', '2022-06-09 13:24:08');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('aRAcegOyxMrkkbtB5s94yOaOwS217i8MxUDYmrdc', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36 Edg/114.0.1823.82', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiTHpYU1ZpVVp5dU5Sa2ZBZHFweFd5WFI4VTFtOFc1RnluUWhIaThkcSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjMxOiJodHRwOi8vbG9jYWxob3N0L2lhY2UvZGFzaGJvYXJkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMCQzRGJMa2REU0dlWTJ0TVU1dG85WjYuM1VieXFjaENHYmYuYXRtODFoLkRNWEE4QVJqaWsyMiI7fQ==', 1689840531),
('VO5AA5xBaJNGRMtJEtJ6mM2He2o8TbTlAOEwdVIA', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36 Edg/114.0.1823.82', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiUWdFZGxIUVVWb1lCMXNrNUgwNjNaaHV4amVYRkNmWER3bUZTNEtwUiI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjUwOiJodHRwOi8vbG9jYWxob3N0L2lhY2UtYWRtaW4vc3VibWlzc2lvbnMvYm9vay12aXNpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czoyMToicGFzc3dvcmRfaGFzaF9zYW5jdHVtIjtzOjYwOiIkMnkkMTAkM0RiTGtkRFNHZVkydE1VNXRvOVo2LjNVYnlxY2hDR2JmLmF0bTgxaC5ETVhBOEFSamlrMjIiO30=', 1689948005),
('zFsfGKYS5aQzk7QzKllfihTL07RJDVJ7S7p3bYOq', NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36 Edg/114.0.1823.82', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiNVZOZ2YxMXo4c05mYm9WY0tndzZmZGN0UHg2a3h3bHRwbnNMUXZEYyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1689850827);

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qualification` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interested_course` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `any_query` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purpose_visit` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` date DEFAULT NULL,
  `time_slot` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `industry` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` tinyint NOT NULL COMMENT '1.admission-form, 2.book-visit, 3.newsletter, 4.startups',
  `status` tinyint NOT NULL DEFAULT '1' COMMENT '1.active, 2.not active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`id`, `name`, `mobile`, `email`, `qualification`, `interested_course`, `any_query`, `purpose_visit`, `date`, `time_slot`, `industry`, `type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', 'PGP', NULL, NULL, NULL, NULL, NULL, 1, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(2, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', NULL, NULL, 'Educational', '2023-07-20', '10:31:47', NULL, 2, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(3, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', 'PGP', NULL, NULL, NULL, NULL, NULL, 1, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(4, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', NULL, NULL, 'Industry Visit', '2023-07-22', '13:42:54', NULL, 2, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(5, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', NULL, NULL, NULL, NULL, NULL, 'Car & Automobile', 4, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(6, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', 'PGP', NULL, NULL, NULL, NULL, NULL, 1, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(7, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', 'PGP', NULL, NULL, NULL, NULL, NULL, 1, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(8, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', NULL, NULL, NULL, NULL, NULL, 'Auto Parts', 4, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(9, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', 'PGP', NULL, NULL, NULL, NULL, NULL, 1, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(10, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(11, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(12, 'Aavin Seth', '9167028968', 'aavinseth@yahoo.in', 'BE', 'PGP', NULL, NULL, NULL, NULL, NULL, 1, 1, '2023-07-18 12:38:13', '2023-07-18 12:38:13'),
(13, NULL, NULL, 'sethaavin@yahoo.in', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 3, 1, '2023-07-21 13:08:43', '2023-07-21 13:08:43'),
(14, 'Aavin Kamal', '1234567890', 'aavin@gmail.com', 'hsc', 'PGP Automobile Manufacturing', 'yjnhgbfvdc', NULL, NULL, NULL, NULL, 1, 1, '2023-07-21 19:07:45', '2023-07-21 19:07:45'),
(15, 'Kamal Vish', '1234567890', 'kamal@appic.me', NULL, NULL, NULL, NULL, NULL, '16:27:02', 'Car & Automobile Manufacturing', 4, 1, '2023-07-21 19:15:38', '2023-07-21 19:15:38'),
(16, 'Kamal Vish', '1234567890', 'kamal@appic.me', NULL, NULL, NULL, 'Educational tour', '2023-07-22', '10-11', NULL, 2, 1, '2023-07-21 19:29:56', '2023-07-21 19:29:56');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'logistics', 'logistics', '2022-06-07 10:37:02', '2022-06-07 10:37:02'),
(2, 'container', 'container', '2022-06-07 10:37:02', '2022-06-07 10:37:02'),
(3, 'container trading', 'container-trading', '2022-06-07 10:37:02', '2022-06-07 10:37:02'),
(4, 'buy containers', 'buy-containers', '2022-06-09 13:24:08', '2022-06-09 13:24:08'),
(5, 'sell containers', 'sell-containers', '2022-06-09 13:26:46', '2022-06-09 13:26:46'),
(6, 'shipping containers for sell', 'shipping-containers-for-sell', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(7, 'shipping containers', 'shipping-containers', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(8, 'rent containers', 'rent-containers', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(9, 'container leasing', 'container-leasing', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(10, 'short-term leasing', 'short-term-leasing', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(11, 'long-term leasing', 'long-term-leasing', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(12, 'one-way lease', 'one-way-lease', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(13, 'one-way movement', 'one-way-movement', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(14, 'soc containers', 'soc-containers', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(15, 'supply chain', 'supply-chain', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(16, 'artificial intelligence', 'artificial-intelligence', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(17, 'machine learning', 'machine-learning', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(18, 'ai/ml', 'ai-ml', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(19, 'digital logistics', 'digital-logistics', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(20, 'phygital', 'phygital', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(21, 'suistanability', 'suistanability', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(22, 'container tracking', 'container-tracking', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(23, 'optimizing container logistics', 'optimizing-container-logistics', '2022-06-20 19:14:29', '2022-06-20 19:14:29'),
(25, 'test article', 'test-article', '2022-07-07 13:10:57', '2022-07-07 13:10:57'),
(26, 'global news', 'global-news', '2022-07-13 10:56:26', '2022-07-13 10:56:26'),
(27, 'lease', 'lease', '2022-07-18 15:54:37', '2022-07-18 15:54:37');

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

CREATE TABLE `topics` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_template` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `internal_email_subject` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `requestor_email_subject` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_email_password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `internal_to_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `internal_cc_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `internal_bcc_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requestor_cc_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `requestor_bcc_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `name`, `email_template`, `internal_email_subject`, `requestor_email_subject`, `from_email`, `from_email_password`, `internal_to_email`, `internal_cc_email`, `internal_bcc_email`, `requestor_cc_email`, `requestor_bcc_email`, `created_at`, `updated_at`) VALUES
(1, 'Career Related Inquiry', 'career-related', 'Interest shown for Careers at Arcon', 'Thank you for your interest shown for Careers at Arcon', 'careers@arconcontainer.com', 'careers', 'bhupesh.lodat@sarjak.com', NULL, NULL, NULL, NULL, '2022-06-13 10:19:06', '2022-06-13 10:19:06'),
(2, 'Business Related Inquiry', 'business-related', 'Business related Enquiry', 'We have received your Business related Enquiry.', 'business@arconcontainer.com', 'business', 'jitesh.kokane@arconcontainer.com', NULL, 'supal.shah@arconcontainer.com', NULL, 'business@arconcontainer.com', '2022-06-13 10:19:06', '2022-06-13 10:19:06'),
(3, 'Information About Arcon', 'information-related', 'Information about Arcon', 'We have received your request for Information about Arcon.', 'business@arconcontainer.com', 'business', 'jitesh.kokane@arconcontainer.com; ashutosh.kumar@arconcontainer.com', NULL, 'supal.shah@arconcontainer.com', NULL, 'business@arconcontainer.com', '2022-06-13 10:19:06', '2022-06-13 10:19:06'),
(4, 'Request for Trading/Leasing/One-way', 'request-related', 'Others:: Enquiry about Arcon', 'We have received your enquiry', 'business@arconcontainer.com', 'business', 'ashutosh.kumar@arconcontainer.com; supal.shah@arconcontainer.com; jitesh.kokane@arconcontainer.com', NULL, 'jitesh.kokane@arconcontainer.com', NULL, 'jitesh.kokane@arconcontainer.com;', '2022-06-23 16:26:23', '2022-06-23 16:26:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_team_id` bigint UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'Aavin iAce', 'aavinseth@yahoo.in', '2022-06-08 07:10:51', '$2y$10$3DbLkdDSGeY2tMU5to9Z6.3UbyqchCGbf.atm81h.DMXA8ARjik22', NULL, NULL, NULL, NULL, NULL, NULL, '2022-06-08 07:10:51', '2022-06-08 07:10:51'),
(2, 'Ashutosh Kumar', 'ashutosh.Kumar@arconcontainer.com', '2022-06-08 07:10:51', '$2y$10$sOs8jHhoOPmfILAVoSPMOuhy3ijmeiQ6sSGkkQ9r6.nM60P5X9yjS', NULL, NULL, NULL, NULL, NULL, NULL, '2022-06-08 07:10:51', '2022-06-08 07:10:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_user_id_foreign` (`user_id`);

--
-- Indexes for table `article_content`
--
ALTER TABLE `article_content`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_content_article_id_foreign` (`article_id`);

--
-- Indexes for table `article_resources_mapping`
--
ALTER TABLE `article_resources_mapping`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_resources_mapping_resource_id_foreign` (`resource_id`),
  ADD KEY `article_resources_mapping_article_id_foreign` (`article_id`);

--
-- Indexes for table `article_tags_mapping`
--
ALTER TABLE `article_tags_mapping`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_tags_mapping_tag_id_foreign` (`tag_id`),
  ADD KEY `article_tags_mapping_article_id_foreign` (`article_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `medias`
--
ALTER TABLE `medias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `topics`
--
ALTER TABLE `topics`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `article_content`
--
ALTER TABLE `article_content`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=185;

--
-- AUTO_INCREMENT for table `article_resources_mapping`
--
ALTER TABLE `article_resources_mapping`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `article_tags_mapping`
--
ALTER TABLE `article_tags_mapping`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medias`
--
ALTER TABLE `medias`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `topics`
--
ALTER TABLE `topics`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `article_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `article_content`
--
ALTER TABLE `article_content`
  ADD CONSTRAINT `article_content_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`);

--
-- Constraints for table `article_resources_mapping`
--
ALTER TABLE `article_resources_mapping`
  ADD CONSTRAINT `article_resources_mapping_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`),
  ADD CONSTRAINT `article_resources_mapping_resource_id_foreign` FOREIGN KEY (`resource_id`) REFERENCES `resources` (`id`);

--
-- Constraints for table `article_tags_mapping`
--
ALTER TABLE `article_tags_mapping`
  ADD CONSTRAINT `article_tags_mapping_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`),
  ADD CONSTRAINT `article_tags_mapping_tag_id_foreign` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
