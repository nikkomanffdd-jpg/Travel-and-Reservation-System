-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 05, 2025 at 08:39 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `imala_website`
--

-- --------------------------------------------------------

--
-- Table structure for table `apartments`
--

CREATE TABLE `apartments` (
  `id` int(11) NOT NULL,
  `type` varchar(50) NOT NULL,
  `max_guests` int(11) NOT NULL,
  `choices` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `availability` enum('Available','Not Available') DEFAULT 'Available',
  `hotel_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `apartments`
--

INSERT INTO `apartments` (`id`, `type`, `max_guests`, `choices`, `price`, `availability`, `hotel_id`) VALUES
(1, 'Single Room', 1, 'Breakfast Included', '500.00', 'Available', 1),
(2, 'Double Room', 2, 'Breakfast Included', '800.00', 'Available', 2),
(3, 'Suite', 4, 'Breakfast and Dinner Included', '1500.00', 'Available', 7),
(4, 'Single Room', 1, 'Breakfast Included', '600.00', 'Available', 3),
(5, 'Double Room', 2, 'Breakfast Included', '900.00', 'Available', 4),
(6, 'Single Room', 1, 'Breakfast Included', '1500.00', 'Available', 2),
(7, 'Double Room', 2, 'Breakfast Included', '800.00', 'Available', 1),
(8, 'Suite', 4, 'Breakfast and Dinner Included', '1500.00', 'Available', 2),
(9, 'Suite Room', 4, 'Breakfast Included', '1600.00', 'Available', 1),
(10, 'Double Room', 2, 'Breakfast Included', '900.00', 'Available', 5),
(11, 'Single Room', 1, 'Breakfast Included', '1500.00', 'Available', 14),
(12, 'Double Room', 2, 'Breakfast Included', '1800.00', 'Available', 14),
(13, 'Suite', 4, 'Breakfast and Dinner Included', '1500.00', 'Available', 14),
(14, 'Single Room', 1, 'Breakfast Included', '5000.00', 'Available', 15),
(15, 'Double Room', 2, 'Breakfast Included', '1800.00', 'Available', 15),
(16, 'Suite', 4, 'Breakfast and Dinner Included', '1050.00', 'Available', 15),
(17, 'Single Room', 1, 'Breakfast Included', '5100.00', 'Available', 16),
(18, 'Double Room', 2, 'Breakfast Included', '1800.00', 'Available', 16),
(19, 'Suite', 4, 'Breakfast and Dinner Included', '1500.00', 'Available', 16),
(20, 'Single Room', 1, 'Breakfast Included', '1500.00', 'Available', 13),
(21, 'Double Room', 2, 'Breakfast Included', '8000.00', 'Available', 13),
(22, 'Suite', 4, 'Breakfast and Dinner Included', '150.00', 'Available', 13),
(23, 'Single Room', 1, 'Breakfast Included', '1500.00', 'Available', 10),
(24, 'Double Room', 2, 'Breakfast Included', '1800.00', 'Available', 10),
(25, 'Suite', 4, 'Breakfast and Dinner Included', '1900.00', 'Available', 10),
(26, 'Single Room', 1, 'Breakfast Included', '1500.00', 'Available', 11),
(27, 'Double Room', 2, 'Breakfast Included', '1800.00', 'Available', 11),
(28, 'Suite', 4, 'Breakfast and Dinner Included', '1900.00', 'Available', 11),
(29, 'Single Room', 1, 'Breakfast Included', '5100.00', 'Available', 12),
(30, 'Double Room', 2, 'Breakfast Included', '8000.00', 'Available', 12),
(31, 'Suite', 4, 'Breakfast and Dinner Included', '1500.00', 'Available', 12),
(32, 'Single Room', 1, 'Breakfast Included', '1600.00', 'Available', 17),
(33, 'Double Room', 2, 'Breakfast Included', '1900.00', 'Available', 17);

-- --------------------------------------------------------

--
-- Table structure for table `availability_search`
--

CREATE TABLE `availability_search` (
  `search_id` int(11) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `availability_search`
--

INSERT INTO `availability_search` (`search_id`, `check_in_date`, `check_out_date`) VALUES
(10, '2025-02-14', '2025-02-20'),
(11, '2025-02-12', '2025-02-19'),
(12, '2025-02-27', '2025-03-06'),
(13, '2025-02-26', '2025-03-05'),
(14, '2025-02-05', '2025-02-08');

-- --------------------------------------------------------

--
-- Table structure for table `booking_details`
--

CREATE TABLE `booking_details` (
  `booking_id` int(11) NOT NULL,
  `search_id` int(11) DEFAULT NULL,
  `apartment_type` varchar(50) NOT NULL,
  `number_of_guests` int(11) NOT NULL,
  `choices` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `availability` varchar(50) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `user_id`, `name`, `email`, `subject`, `message`, `submitted_at`) VALUES
(1, NULL, 'shambel', 'dechu@gmail.com', 'gewqtgdadhjv', 'yehwhjkdewrtyuiopewdjkcnx b', '2025-02-03 09:42:07'),
(2, NULL, 'shambel', 'simeloshambel@gmail.com', 'shanbeldechutekuwedajineka', 'shanbeldechutekuwe', '2025-02-03 19:49:21'),
(3, NULL, 'shambel', 'jitudaniel@gmail.com', 'gewqtgdadhjv', 'oiuyui', '2025-02-03 20:56:48');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `region` varchar(50) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `check_in` date DEFAULT NULL,
  `check_out` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `first_name`, `last_name`, `email`, `region`, `phone_number`, `check_in`, `check_out`) VALUES
(16, 'tedros', 'teshome', 'tedrosteshoie@gmail.com', 'tigray', '0987654328', '2025-02-04', '2025-02-27'),
(17, 'tedros', 'teshome', 'jitudaniel@gmail.com', 'SNNP', '0787667434', '2025-02-26', '2025-03-05'),
(19, 'sita', 'ojul', 'sitotatashome@gmail.com', 'tigray', '0789989789', '2025-02-20', '2025-02-28'),
(20, 'shabej', 'gemechu', 'debeledejene@gmail.com', 'somali', '0789989789', '2025-02-04', '2025-02-20'),
(22, 'shabej', 'gemechu', 'debeejene@gmail.com', 'somali', '0789989789', '2025-02-04', '2025-02-20'),
(26, 'shabej', 'gemechu', 'debeejenie@gmail.com', 'somali', '0789989789', '2025-02-04', '2025-02-20'),
(27, 'shegute', 'sjanbsvs', 'shambeldechu92@gmail.com', 'somali', '0787667434', '2025-02-26', '2025-03-07'),
(28, 'shegute', 'sjanbsvs', 'shambeldechu952@gmail.com', 'somali', '0787667434', '2025-02-26', '2025-03-07');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `location` varchar(255) NOT NULL,
  `rating` decimal(2,1) NOT NULL CHECK (`rating` >= 0 and `rating` <= 5),
  `price_per_night` decimal(10,2) NOT NULL,
  `picture` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `availability` varchar(255) NOT NULL DEFAULT 'available'
) ;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `location`, `rating`, `price_per_night`, `picture`, `created_at`, `description`, `availability`) VALUES
(1, 'Messay Hotel', 'Addis Ababa', '4.5', '1800.00', '../assets/images/wanaw messay.png', '2025-02-02 07:50:15', NULL, 'available'),
(2, 'Brighton Guest House and Cafe', 'Addis Ababa', '4.0', '1500.00', '../assets/images/haile wanaw.png', '2025-02-02 07:50:15', NULL, 'available'),
(3, 'Mad Verter Backpackers Hotel', 'Addis Ababa', '4.5', '1000.00', '../assets/images/varvert mad wanaw.png', '2025-02-02 07:50:15', NULL, 'available'),
(4, 'Social House Hotel', 'Addis Ababa', '4.8', '120.00', '../assets/images/nahuseyin 5.png', '2025-02-02 07:50:15', NULL, 'available'),
(5, 'Nahusey Hotel', 'Addis Ababa', '3.2', '1900.00', '../assets/images/nahusey wanaw.png', '2025-02-02 07:50:15', NULL, 'available'),
(6, 'Denvar Boutique Hotel', 'Addis Ababa', '3.8', '1000.00', '../assets/images/messay 6.png', '2025-02-02 07:50:15', NULL, 'available'),
(7, 'Haile Resort Hotel Adama', 'Adama', '4.5', '1800.00', '../assets/images/haile wanaw.png', '2025-02-02 07:50:15', NULL, 'available'),
(8, 'Mekonnen Hotel', 'Adama', '4.0', '8765.00', '../assets/images/haile 4.png', '2025-02-02 07:50:15', NULL, 'unavailable'),
(9, 'Kereyu Hotel', 'Adama', '3.5', '1200.00', '../assets/images/nahuseyin 5.png', '2025-02-02 07:50:15', NULL, 'unavailable'),
(10, 'Bahir Dar Backpackers', 'Bahirdar', '4.0', '2500.00', '../assets/images/ververt 4.png', '2025-02-02 07:50:15', NULL, 'available'),
(11, 'Haribuguset House', 'Bahirdar', '3.7', '2200.00', '../assets/images/fenet 3.png', '2025-02-02 07:50:15', NULL, 'available'),
(12, 'Lakemark Hotel and Tour Service Bahir Dar', 'Bahirdar', '3.8', '2000.00', '../assets/images/haile 5.png', '2025-02-02 07:50:15', NULL, 'available'),
(13, 'Winn Hotel - Bahir Dar', 'Bahirdar', '4.0', '1800.00', '../assets/images/ververt 3.png', '2025-02-02 07:50:15', NULL, 'available'),
(14, 'Yiganda Hotel - Bahir Dar', 'Bahirdar', '3.8', '1600.00', '../assets/images/nahuseyin 6.png', '2025-02-02 07:50:15', NULL, 'available'),
(15, 'Fenet Hawassa Hotel', 'Hawassa', '4.5', '3000.00', '../assets/images/fenet wanaw.png', '2025-02-02 07:50:15', NULL, 'available'),
(16, 'Haile Resort Hawassa', 'Hawassa', '4.2', '2700.00', '../assets/images/haile 3.png', '2025-02-02 07:50:15', NULL, 'available'),
(17, 'Ephi\'s Place', 'Hawassa', '4.0', '2400.00', '../assets/images/haile 5.png', '2025-02-02 07:50:15', NULL, 'available'),
(19, 'dani hotell', 'nekemte', '0.0', '0.00', 'uploads/qr_code.png', '2025-02-04 05:18:30', 'dani hotel known by its gskgdfhj', 'available'),
(20, 'uuy', 'jimma', '0.0', '0.00', 'uploads/qr_code (1).png', '2025-02-04 06:43:48', 'jimma is city od land', 'available'),
(21, 'shambe hotel', 'jimma', '0.0', '0.00', 'uploads/6.png', '2025-02-04 06:58:43', 'dgdgdg', 'available'),
(22, 'iiuyuty', 'jimma', '0.0', '0.00', 'uploads/qr_code (1).png', '2025-02-04 07:10:02', 'jjiogddfgsdf', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_descriptions`
--

CREATE TABLE `hotel_descriptions` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) DEFAULT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hotel_descriptions`
--

INSERT INTO `hotel_descriptions` (`id`, `hotel_id`, `description`, `created_at`) VALUES
(1, 15, '\r\nYou might be eligible for a Genius discount at Fenet Hawsa Hotel. Sign in to check if a Genius discount is available for your selected dates.\r\n\r\nGenius discounts at this property are subject to booking dates, stay dates, and other available deals.\r\n\r\nLocated in Hawasa, 6.4 miles from My Dinh Stadium, Fenet Hawsa Hotel provides accommodations with a garden, free private parking, a shared lounge and a bar. A hot tub and a bicycle rental service are available for guests. The property has a 24-hour front desk, a shared kitchen and free WiFi.\r\n\r\nThe hotel will provide guests with air-conditioned rooms offering a desk, a coffee machine, a fridge, a minibar, a safety deposit box, a flat-screen TV and a private bathroom with a bidet. Every room comes with an electric tea pot, while selected rooms include a terrace and others also provide guests with city views. Guest rooms include a closet.\r\n\r\nThe daily breakfast offers buffet, à la carte or continental options.\r\n\r\nAddis Abeba is 117 miles from Fenet Hawsa Hotel, while Vietnam Fine Arts Museum is 8.3 miles away. Hawasa University is 22 miles from the property.\r\n', '2025-02-02 18:25:43'),
(2, 7, '\r\nYou might be eligible for a Genius discount at Haile Resort Adama. Sign in to check if a Genius discount is available for your selected dates.\r\n\r\nGenius discounts at this property are subject to booking dates, stay dates, and other available deals.\r\n\r\nLocated in Adama, just 5 miles from the city center, Haile Resort Adama offers accommodations with beautiful gardens, free private parking, a shared lounge, and a bar. Guests can enjoy a hot tub and bike rentals during their stay. The property features a 24-hour front desk, a shared kitchen, and complimentary WiFi.\r\n\r\nThe resort provides guests with air-conditioned rooms equipped with a desk, coffee machine, fridge, minibar, safety deposit box, flat-screen TV, and a private bathroom with a bidet. Some rooms include a terrace, while others offer scenic views of the surrounding area. Guest rooms also feature spacious closets.\r\n\r\nThe daily breakfast includes buffet, à la carte, or continental options.\r\n\r\nAddis Abeba is approximately 90 miles from Haile Resort Adama, while the Adama Science and Technology University is just 10 miles away)', '2025-02-02 18:42:13'),
(3, 14, '\r\nYou might be eligible for a Genius discount at Yiganda Hotel - Bahir Dar. Sign in to check if a Genius discount is available for your selected dates.\r\n\r\nGenius discounts at this property are subject to booking dates, stay dates, and other available deals.\r\n\r\nLocated in Bahir Dar, just a short distance from Lake Tana, Yiganda Hotel offers comfortable accommodations with a beautiful garden, free private parking, a shared lounge, and a bar. Guests can enjoy the on-site restaurant and take advantage of bicycle rental services. The property features a 24-hour front desk, a shared kitchen, and free WiFi.\r\n\r\nThe hotel provides air-conditioned rooms equipped with a desk, a coffee machine, a minibar, a safety deposit box, a flat-screen TV, and a private bathroom with a shower. Selected rooms include a balcony with stunning lake views. Each guest room is designed for comfort and convenience.\r\n\r\nA daily breakfast is served, offering buffet, à la carte, or continental options.\r\n\r\nBahir Dar is well-known for its scenic beauty, with attractions such as the Blue Nile Falls and historic monasteries on Lake Tana nearby)', '2025-02-02 18:44:23'),
(4, 13, '\r\nYou might be eligible for a Genius discount at Winn Hotel. Sign in to check if a Genius discount is available for your selected dates.\r\n\r\nGenius discounts at this property are subject to booking dates, stay dates, and other available deals.\r\n\r\nLocated in Bahir Dar, Winn Hotel offers comfortable accommodations just a short distance from Lake Tana. Guests can enjoy a beautiful garden, free private parking, and a welcoming bar. The hotel features a 24-hour front desk, a shared lounge, and complimentary WiFi throughout the property.\r\n\r\nThe hotel provides guests with well-appointed rooms that include air conditioning, a desk, a coffee machine, a minibar, a safety deposit box, a flat-screen TV, and a private bathroom with a shower. Every room is equipped with essential amenities, and select rooms offer stunning views of the lake.\r\n\r\nA delicious daily breakfast is served, with options for buffet, à la carte, or continental meals.\r\n\r\nBahir Dar\'s city center is easily accessible, with various attractions, including the Blue Nile Falls located just a short drive away)', '2025-02-02 18:46:02'),
(5, 1, '\r\nYou might be eligible for a Genius discount at Messay Hotel. Sign in to check if a Genius discount is available for your selected dates.\r\n\r\nGenius discounts at this property are subject to booking dates, stay dates, and other available deals.\r\n\r\nLocated in Addis Ababa, Messay Hotel offers comfortable accommodations just a few minutes from the city center. Guests can enjoy amenities such as a restaurant, free private parking, and a bar. Additional services include a 24-hour front desk and complimentary WiFi throughout the property.\r\n\r\nThe hotel features well-appointed rooms equipped with modern conveniences, including air conditioning, a desk, a flat-screen TV, and a private bathroom with a shower. Selected rooms also provide guests with stunning city views.\r\n\r\nA daily breakfast is available, featuring a variety of buffet and à la carte options.\r\n\r\nMessay Hotel is conveniently situated near local attractions, making it an ideal choice for both business and leisure travelers.)', '2025-02-02 18:50:01'),
(6, 2, '\r\nYou might be eligible for a Genius discount at Brighton Guest House and Cafe. Sign in to check if a Genius discount is available for your selected dates.\r\n\r\nGenius discounts at this property are subject to booking dates, stay dates, and other available deals.\r\n\r\nLocated in Addis Ababa, Brighton Guest House and Cafe offers cozy accommodations with a warm atmosphere. Guests can enjoy a garden, free private parking, and a café that serves delicious meals and beverages. The property features a 24-hour front desk, ensuring a comfortable stay.\r\n\r\nThe guest house provides air-conditioned rooms equipped with a desk, a coffee maker, a fridge, a safety deposit box, a flat-screen TV, and a private bathroom. Selected rooms include a balcony with city views, while all rooms feature complimentary WiFi.\r\n\r\nA complimentary breakfast is served daily, offering a variety of options.\r\n\r\nBrighton Guest House and Cafe is conveniently located near local attractions, making it an ideal choice for travelers exploring the vibrant city of Addis Ababa.)', '2025-02-02 18:51:19'),
(7, 3, '\r\nWelcome to Mad Verter Backpackers Hotel, a vibrant haven for travelers in the heart of the city. Located just a short distance from popular attractions, our hotel offers an ideal base for exploring.\r\n\r\nWe provide cozy accommodations with a relaxed atmosphere, featuring dormitory-style and private rooms. Each room is equipped with essential amenities, ensuring a comfortable stay.\r\n\r\nEnjoy our on-site café, where you can savor delicious meals and refreshing drinks. Whether you\'re catching up with friends or planning your next adventure, our communal spaces foster a friendly environment.\r\n\r\nOur knowledgeable staff is always ready to assist with travel tips and local insights, making your experience unforgettable.\r\n\r\nStay connected with free WiFi throughout the property and take advantage of our convenient laundry facilities.\r\n\r\nJoin us at Mad Verter Backpackers Hotel for an enriching travel experience!)', '2025-02-02 18:52:54'),
(8, 4, '\r\n\r\nSocial House Hotel offers a vibrant and welcoming atmosphere for travelers in the heart of Addis Ababa. With modern amenities and stylish design, guests can enjoy a comfortable stay while being close to local attractions.\r\n\r\nThe hotel features spacious rooms equipped with free Wi-Fi, flat-screen TVs, and cozy seating areas. Guests can unwind at the on-site café, which serves a variety of delicious meals and beverages.\r\n\r\nWhether you\'re visiting for business or leisure, Social House Hotel is the ideal base for exploring the bustling surroundings. Experience exceptional service and a lively ambiance that makes your stay memorable.)', '2025-02-02 18:55:40'),
(9, 5, '\r\n\r\nNahusey Hotel, located in the heart of Addis Ababa, offers a serene and inviting space for travelers. With a blend of traditional charm and modern comforts, guests can enjoy a peaceful retreat while being conveniently near key attractions.\r\n\r\nThe hotel features well-appointed rooms with free Wi-Fi, satellite TVs, and comfortable beds. Guests can savor delicious local and international cuisine at the hotel restaurant, which provides a cozy dining experience.\r\n\r\nIdeal for both business and leisure travelers, Nahusey Hotel ensures a warm atmosphere and attentive service, making every stay a delightful experience. You are eligible for exclusive discounts and offers during your stay, enhancing your visit to this vibrant city.)', '2025-02-02 18:59:55'),
(10, 8, '\r\n\r\nMekonnen Hotel, located in the vibrant city of Adama, offers a welcoming and comfortable environment for travelers. With a focus on hospitality and convenience, guests can easily access local attractions while enjoying modern amenities.\r\n\r\nThe hotel features spacious rooms equipped with free Wi-Fi, flat-screen TVs, and inviting seating areas. Guests can indulge in a variety of delicious dishes at the on-site restaurant and unwind with drinks at the bar.\r\n\r\nIdeal for both business and leisure visitors, Mekonnen Hotel combines exceptional service with a friendly atmosphere. You are eligible for special promotions during your stay, making your experience even more enjoyable.\r\n\r\nWhether you\'re here for a short visit or an extended stay, Mekonnen Hotel ensures a relaxing and memorable experience, making it the perfect choice for your journey in Adama.)', '2025-02-02 19:01:47'),
(11, 9, '\r\n\r\nKereyu Hotel, located in the heart of Adama, provides a charming and comfortable retreat for travelers. With its emphasis on warm hospitality, guests can enjoy a relaxing atmosphere while being conveniently close to local attractions.\r\n\r\nThe hotel features elegantly designed rooms equipped with free Wi-Fi, flat-screen TVs, and cozy furnishings. Guests can savor a range of delicious local and international dishes at the on-site restaurant, and the bar offers a selection of refreshing beverages.\r\n\r\nPerfect for both business and leisure travelers, Kereyu Hotel combines exceptional service with a welcoming ambiance. You are eligible for exclusive offers during your stay, enhancing your overall experience.\r\n\r\nWhether you’re visiting for business or leisure, Kereyu Hotel is dedicated to making your stay enjoyable and memorable, making it an ideal choice in Adama.)', '2025-02-02 19:04:58'),
(12, 16, '\r\n\r\nHaile Resort Hawassa, nestled along the picturesque shores of Lake Hawassa, offers a luxurious and tranquil escape for travelers. With stunning views of the lake and surrounding mountains, the resort is an ideal destination for both relaxation and adventure.\r\n\r\nThe resort boasts elegantly furnished rooms and suites, each equipped with modern amenities such as free Wi-Fi, flat-screen TVs, and private balconies that overlook the serene landscape. Guests can indulge in a variety of culinary delights at the on-site restaurant, which specializes in both local and international cuisine, while the bar provides a perfect setting for unwinding with a drink.\r\n\r\nFor those seeking recreation, Haile Resort offers a range of activities, including boat rides on the lake, hiking trails, and bird-watching excursions, allowing guests to immerse themselves in the natural beauty of the area. The resort also features a spa and wellness center, where visitors can enjoy relaxing treatments and rejuvenating therapies.\r\n\r\nIdeal for families, couples, and business travelers alike, Haile Resort Hawassa combines exceptional service with a warm atmosphere. You are eligible for exclusive promotions during your stay, making your experience even more delightful.\r\n\r\nWhether you’re here for a romantic getaway, a family vacation, or a corporate retreat, Haile Resort Hawassa ensures a memorable stay with its blend of luxury, comfort, and natural beauty.)', '2025-02-02 19:07:13'),
(13, 17, '\r\n\r\nEphi\'s Place, located in the vibrant city of Hawassa, offers a cozy and welcoming atmosphere for travelers seeking comfort and convenience. Nestled near key attractions, this charming establishment provides easy access to the stunning Lake Hawassa and its surrounding natural beauty.\r\n\r\nThe accommodations at Ephi\'s Place feature well-appointed rooms with modern amenities, including free Wi-Fi, flat-screen TVs, and comfortable furnishings. Guests can enjoy a delicious breakfast each morning, with options that highlight local flavors and ingredients.\r\n\r\nThe friendly staff is dedicated to ensuring a pleasant stay, offering personalized service and local insights to enhance your experience in Hawassa. Whether you\'re here for leisure or business, Ephi\'s Place is committed to making your visit enjoyable.\r\n\r\nPerfect for solo travelers, couples, and families alike, Ephi\'s Place is a great choice for those looking to explore the charm of Hawassa while enjoying a homely environment.)', '2025-02-02 19:08:31');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_facilities`
--

CREATE TABLE `hotel_facilities` (
  `facility_id` int(11) NOT NULL,
  `hotel_id` int(11) DEFAULT NULL,
  `facility_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hotel_facilities`
--

INSERT INTO `hotel_facilities` (`facility_id`, `hotel_id`, `facility_name`, `description`) VALUES
(1, 1, 'Swimming Pool', 'A large outdoor pool with a shallow area for children.');

-- --------------------------------------------------------

--
-- Table structure for table `hotel_images`
--

CREATE TABLE `hotel_images` (
  `image_id` int(11) NOT NULL,
  `hotel_id` int(11) DEFAULT NULL,
  `image_url` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `hotel_images`
--

INSERT INTO `hotel_images` (`image_id`, `hotel_id`, `image_url`, `caption`) VALUES
(1, 15, '../assets/images/fenet wanaw.png', 'Front view of Fenet Hawasa Hotel'),
(3, 15, '../assets/images/fenet 4.png', 'Guest room in Fenet Hawasa Hotel'),
(4, 15, '../assets/images/fenet 3.png', 'Dining area in Fenet Hawasa Hotel'),
(5, 15, '../assets/images/fenet wanaw.png', 'Front view of Fenet Hawasa Hotel'),
(7, 15, '../assets/images/fenet 4.png', 'Guest room in Fenet Hawasa Hotel'),
(8, 15, '../assets/images/fenet 3.png', 'Dining area in Fenet Hawasa Hotel'),
(9, 15, '../assets/images/haile water 8.png', 'Pool area in Fenet Hawasa Hotel'),
(10, 15, '../assets/images/haile water 6.png', 'Garden area in Fenet Hawasa Hotel'),
(11, 15, '../assets/images/haile water 8.png', 'Pool area in Fenet Hawasa Hotel'),
(12, 16, '../assets/images/haile wanaw .png', 'Front view of Fenet Hawasa Hotel'),
(13, 16, '../assets/images/haile 5.png', 'Lobby area of Fenet Hawasa Hotel'),
(14, 16, '../assets/images/haile 4.png', 'Guest room in Fenet Hawasa Hotel'),
(15, 16, '../assets/images/haile 3.png', 'Dining area in Fenet Hawasa Hotel'),
(16, 16, '../assets/images/haile water 10.png', 'Guest room in Fenet Hawasa Hotel'),
(17, 16, '../assets/images/fenet 3.png', 'Dining area in Fenet Hawasa Hotel'),
(18, 16, '../assets/images/haile water 8.png', 'Pool area in Fenet Hawasa Hotel'),
(19, 16, '../assets/images/haile water 6.png', 'Garden area in Fenet Hawasa Hotel'),
(20, 16, '../assets/images/haile water 8.png', 'Pool area in Fenet Hawasa Hotel'),
(21, 17, '../assets/images/6.png', 'Front view of Fenet Hawasa Hotel'),
(22, 17, '../assets/images/7.png', 'Lobby area of Fenet Hawasa Hotel'),
(23, 17, '../assets/images/8.png', 'Guest room in Fenet Hawasa Hotel'),
(24, 17, '../assets/images/11.png', 'Dining area in Fenet Hawasa Hotel'),
(25, 17, '../assets/images/10.png', 'Guest room in Fenet Hawasa Hotel'),
(26, 17, '../assets/images/12.png', 'Dining area in Fenet Hawasa Hotel'),
(27, 17, '../assets/images/13.png', 'Pool area in Fenet Hawasa Hotel'),
(28, 17, '../assets/images/17.png', 'Garden area in Fenet Hawasa Hotel'),
(29, 17, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(30, 1, '../assets/images/wanaw messay.png', 'Front view of Fenet Hawasa Hotel'),
(31, 1, '../assets/images/messay 7.png', 'Lobby area of Fenet Hawasa Hotel'),
(32, 1, '../assets/images/messay 8.png', 'Guest room in Fenet Hawasa Hotel'),
(33, 1, '../assets/images/messay 1.png', 'Dining area in Fenet Hawasa Hotel'),
(34, 1, '../assets/images/messay 4.png', 'Guest room in Fenet Hawasa Hotel'),
(35, 1, '../assets/images/messay 3.png', 'Dining area in Fenet Hawasa Hotel'),
(36, 1, '../assets/images/messay 2.png', 'Pool area in Fenet Hawasa Hotel'),
(37, 1, '../assets/images/messay 6.png', 'Garden area in Fenet Hawasa Hotel'),
(38, 1, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(39, 2, '../assets/images/messay 7.png', 'Lobby area of Fenet Hawasa Hotel'),
(40, 2, '../assets/images/messay 8.png', 'Guest room in Fenet Hawasa Hotel'),
(41, 2, '../assets/images/messay 1.png', 'Dining area in Fenet Hawasa Hotel'),
(42, 2, '../assets/images/messay 4.png', 'Guest room in Fenet Hawasa Hotel'),
(43, 2, '../assets/images/messay 3.png', 'Dining area in Fenet Hawasa Hotel'),
(44, 2, '../assets/images/messay 2.png', 'Pool area in Fenet Hawasa Hotel'),
(45, 2, '../assets/images/wanaw messay.png', 'Front view of Fenet Hawasa Hotel'),
(46, 2, '../assets/images/messay 6.png', 'Garden area in Fenet Hawasa Hotel'),
(47, 2, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(48, 3, '../assets/images/messay 4.png', 'Guest room in Fenet Hawasa Hotel'),
(49, 3, '../assets/images/messay 3.png', 'Dining area in Fenet Hawasa Hotel'),
(50, 3, '../assets/images/messay 2.png', 'Pool area in Fenet Hawasa Hotel'),
(51, 3, '../assets/images/wanaw messay.png', 'Front view of Fenet Hawasa Hotel'),
(52, 3, '../assets/images/messay 7.png', 'Lobby area of Fenet Hawasa Hotel'),
(53, 3, '../assets/images/messay 8.png', 'Guest room in Fenet Hawasa Hotel'),
(54, 3, '../assets/images/messay 1.png', 'Dining area in Fenet Hawasa Hotel'),
(55, 3, '../assets/images/messay 6.png', 'Garden area in Fenet Hawasa Hotel'),
(56, 3, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(57, 7, '../assets/images/social 4.png', 'Guest room in Fenet Hawasa Hotel'),
(58, 7, '../assets/images/social 3.png', 'Dining area in Fenet Hawasa Hotel'),
(59, 7, '../assets/images/social 2.png', 'Pool area in Fenet Hawasa Hotel'),
(60, 7, '../assets/images/social 2.png', 'Front view of Fenet Hawasa Hotel'),
(61, 7, '../assets/images/social 6.png', 'Lobby area of Fenet Hawasa Hotel'),
(62, 7, '../assets/images/social 5.png', 'Guest room in Fenet Hawasa Hotel'),
(63, 7, '../assets/images/social 1.png', 'Dining area in Fenet Hawasa Hotel'),
(64, 7, '../assets/images/social house wanaw.png', 'Garden area in Fenet Hawasa Hotel'),
(65, 7, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(66, 8, '../assets/images/social 2.png', 'Pool area in Fenet Hawasa Hotel'),
(67, 8, '../assets/images/social 2.png', 'Front view of Fenet Hawasa Hotel'),
(68, 8, '../assets/images/social 6.png', 'Lobby area of Fenet Hawasa Hotel'),
(69, 8, '../assets/images/social 5.png', 'Guest room in Fenet Hawasa Hotel'),
(70, 8, '../assets/images/social 4.png', 'Guest room in Fenet Hawasa Hotel'),
(71, 8, '../assets/images/social 3.png', 'Dining area in Fenet Hawasa Hotel'),
(72, 8, '../assets/images/social 1.png', 'Dining area in Fenet Hawasa Hotel'),
(73, 8, '../assets/images/social house wanaw.png', 'Garden area in Fenet Hawasa Hotel'),
(74, 8, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(75, 10, '../assets/images/social 6.png', 'Lobby area of Fenet Hawasa Hotel'),
(76, 10, '../assets/images/social 5.png', 'Guest room in Fenet Hawasa Hotel'),
(77, 10, '../assets/images/social 2.png', 'Pool area in Fenet Hawasa Hotel'),
(78, 10, '../assets/images/social 2.png', 'Front view of Fenet Hawasa Hotel'),
(79, 10, '../assets/images/social 4.png', 'Guest room in Fenet Hawasa Hotel'),
(80, 10, '../assets/images/social 3.png', 'Dining area in Fenet Hawasa Hotel'),
(81, 10, '../assets/images/social 1.png', 'Dining area in Fenet Hawasa Hotel'),
(82, 10, '../assets/images/social house wanaw.png', 'Garden area in Fenet Hawasa Hotel'),
(83, 10, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(84, 13, '../assets/images/social house wanaw.png', 'Garden area in Fenet Hawasa Hotel'),
(85, 13, '../assets/images/social 4.png', 'Guest room in Fenet Hawasa Hotel'),
(86, 13, '../assets/images/social 3.png', 'Dining area in Fenet Hawasa Hotel'),
(87, 13, '../assets/images/social 1.png', 'Dining area in Fenet Hawasa Hotel'),
(88, 13, '../assets/images/social 6.png', 'Lobby area of Fenet Hawasa Hotel'),
(89, 13, '../assets/images/social 5.png', 'Guest room in Fenet Hawasa Hotel'),
(90, 13, '../assets/images/social 2.png', 'Pool area in Fenet Hawasa Hotel'),
(91, 13, '../assets/images/social 2.png', 'Front view of Fenet Hawasa Hotel'),
(92, 13, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(93, 12, '../assets/images/ververt 5.png', 'Lobby area of Fenet Hawasa Hotel'),
(94, 12, '../assets/images/ververt 4.png', 'Guest room in Fenet Hawasa Hotel'),
(95, 12, '../assets/images/ververt 3.png', 'Pool area in Fenet Hawasa Hotel'),
(96, 12, '../assets/images/ververt 2.png', 'Front view of Fenet Hawasa Hotel'),
(97, 12, '../assets/images/social house wanaw.png', 'Garden area in Fenet Hawasa Hotel'),
(98, 12, '../assets/images/social 4.png', 'Guest room in Fenet Hawasa Hotel'),
(99, 12, '../assets/images/social 3.png', 'Dining area in Fenet Hawasa Hotel'),
(100, 12, '../assets/images/ververrt 7.png', 'Dining area in Fenet Hawasa Hotel'),
(101, 12, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel'),
(102, 14, '../assets/images/ververt 3.png', 'Pool area in Fenet Hawasa Hotel'),
(103, 14, '../assets/images/ververt 2.png', 'Front view of Fenet Hawasa Hotel'),
(104, 14, '../assets/images/social house wanaw.png', 'Garden area in Fenet Hawasa Hotel'),
(105, 14, '../assets/images/social 4.png', 'Guest room in Fenet Hawasa Hotel'),
(106, 14, '../assets/images/ververt 5.png', 'Lobby area of Fenet Hawasa Hotel'),
(107, 14, '../assets/images/ververt 4.png', 'Guest room in Fenet Hawasa Hotel'),
(108, 14, '../assets/images/social 3.png', 'Dining area in Fenet Hawasa Hotel'),
(109, 14, '../assets/images/ververrt 7.png', 'Dining area in Fenet Hawasa Hotel'),
(110, 14, '../assets/images/20.png', 'Pool area in Fenet Hawasa Hotel');

-- --------------------------------------------------------

--
-- Table structure for table `house_rules`
--

CREATE TABLE `house_rules` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `rule_type` varchar(50) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `house_rules`
--

INSERT INTO `house_rules` (`id`, `hotel_id`, `rule_type`, `description`) VALUES
(1, 1, 'Check-in', 'From 2:00 PM to 6:00 PM'),
(2, 1, 'Check-out', 'From 11:00 AM to 12:00 PM'),
(3, 1, 'Cancellation/Prepayment', 'Cancellation and prepayment policies vary according to accommodation type. Check what conditions apply to each option when making your selection.'),
(4, 1, 'Pets', 'Pets are not allowed.'),
(5, 1, 'Smoking', 'Smoking is not allowed.'),
(6, 1, 'Parties', 'Parties/events are not allowed.'),
(7, 2, 'Check-in', 'From 2:30 PM to 7:00 PM'),
(8, 2, 'Check-out', 'From 10:00 AM to 12:30 PM'),
(9, 2, 'Cancellation/Prepayment', 'Cancellation and prepayment policies vary according to accommodation type. Check what conditions apply to each option when making your selection.'),
(10, 2, 'Pets', 'Pets are  allowed.'),
(11, 2, 'Smoking', 'Smoking is not allowed.'),
(12, 2, 'Parties', 'Parties/events are not allowed.'),
(13, 3, 'Check-in', 'From 1:30 PM to 7:00 PM'),
(14, 3, 'Check-out', 'From 12:00 AM to 6:30 PM'),
(15, 3, 'Cancellation/Prepayment', 'Cancellation and prepayment policies vary according to accommodation type. Check what conditions apply to each option when making your selection.'),
(16, 3, 'Pets', 'Pets are not allowed.'),
(17, 3, 'Smoking', 'Smoking is not allowed.'),
(18, 3, 'Parties', 'Parties/events are not allowed.'),
(25, 4, 'Check-in', 'From 1:44 PM to 7:34 PM'),
(26, 4, 'Check-out', 'From 12:34 AM to 6:34 PM'),
(27, 4, 'Cancellation/Prepayment', 'Cancellation and prepayment policies vary according to accommodation type. Check what conditions apply to each option when making your selection.'),
(28, 4, 'Pets', 'Pets are not allowed.'),
(29, 4, 'Smoking', 'Smoking is not allowed.'),
(30, 4, 'Parties', 'Parties/events are not allowed.'),
(31, 5, 'Check-in', 'From 1:55 PM to 7:35 PM'),
(32, 5, 'Check-out', 'From 12:35 AM to 6:35 PM'),
(33, 5, 'Cancellation/Prepayment', 'Cancellation and prepayment policies vary according to accommodation type. Check what conditions apply to each option when making your selection.'),
(34, 5, 'Pets', 'Pets are not allowed.'),
(35, 5, 'Smoking', 'Smoking is not allowed.'),
(36, 5, 'Parties', 'Parties/events are not allowed.'),
(37, 6, 'Check-in', 'From 1:66 PM to 7:36 PM'),
(38, 6, 'Check-out', 'From 12:36 AM to 6:36 PM'),
(39, 6, 'Cancellation/Prepayment', 'Cancellation and prepayment policies vary according to accommodation type. Check what conditions apply to each option when making your selection.'),
(40, 6, 'Pets', 'Pets are not allowed.'),
(41, 6, 'Smoking', 'Smoking is not allowed.'),
(42, 6, 'Parties', 'Parties/events are not allowed.'),
(43, 7, 'Check-in', 'Check-in time is from 3:00 PM to 7:00 PM.'),
(44, 7, 'Check-out', 'Check-out time is from 11:00 AM to 12:00 PM.'),
(45, 7, 'Cancellation/Prepayment', 'Free cancellation until 48 hours before arrival. Prepayment required for certain promotional rates.'),
(46, 7, 'Noise Policy', 'Please keep noise to a minimum after 10:00 PM.'),
(47, 7, 'Pet Policy', 'Only service animals are allowed on the premises.'),
(48, 2, 'Check-in', 'Check-in is available from 2:00 PM onwards.'),
(49, 2, 'Check-out', 'Guests must check out by 11:00 AM.'),
(50, 7, 'Cancellation Policy', 'Cancellation must be made 24 hours in advance to avoid charges.'),
(51, 2, 'Extra Guests', 'Extra guests may incur additional charges.'),
(52, 7, 'No Smoking Policy', 'Smoking is strictly prohibited in all indoor areas.'),
(53, 15, 'Check-in', 'Check-in time is from 3:00 PM to 7:00 PM.'),
(54, 15, 'Check-out', 'Check-out time is from 11:00 AM to 12:00 PM.'),
(55, 15, 'Cancellation/Prepayment', 'Free cancellation until 48 hours before arrival. Prepayment required for certain promotional rates.'),
(56, 15, 'Noise Policy', 'Please keep noise to a minimum after 10:00 PM.'),
(57, 15, 'Pet Policy', 'Only service animals are allowed on the premises.'),
(58, 15, 'Check-in', 'Check-in is available from 2:00 PM onwards.'),
(59, 15, 'Check-out', 'Guests must check out by 11:00 AM.'),
(60, 15, 'Cancellation Policy', 'Cancellation must be made 24 hours in advance to avoid charges.'),
(61, 15, 'Extra Guests', 'Extra guests may incur additional charges.'),
(62, 15, 'No Smoking Policy', 'Smoking is strictly prohibited in all indoor areas.');

-- --------------------------------------------------------

--
-- Table structure for table `paragraphs`
--

CREATE TABLE `paragraphs` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) DEFAULT NULL,
  `paragraph_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `num_guests` int(11) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type` enum('single','double','suite') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `description` text DEFAULT NULL,
  `availability_status` varchar(50) DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `hotel_id`, `room_type`, `price`, `created_at`, `description`, `availability_status`) VALUES
(1, 1, 'single', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(2, 1, 'double', '2500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(3, 1, 'suite', '3000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(4, 2, 'single', '1800.00', '2025-02-02 07:59:40', NULL, 'Available'),
(5, 2, 'double', '2200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(6, 2, 'suite', '2700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(7, 3, 'single', '1500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(8, 3, 'double', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(9, 3, 'suite', '2400.00', '2025-02-02 07:59:40', NULL, 'Available'),
(10, 4, 'single', '1000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(11, 4, 'double', '1500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(12, 4, 'suite', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(13, 5, 'single', '120.00', '2025-02-02 07:59:40', NULL, 'Available'),
(14, 5, 'double', '180.00', '2025-02-02 07:59:40', NULL, 'Available'),
(15, 5, 'suite', '250.00', '2025-02-02 07:59:40', NULL, 'Available'),
(16, 6, 'single', '1900.00', '2025-02-02 07:59:40', NULL, 'Available'),
(17, 6, 'double', '2200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(18, 6, 'suite', '2700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(19, 7, 'single', '1800.00', '2025-02-02 07:59:40', NULL, 'Available'),
(20, 7, 'double', '2200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(21, 7, 'suite', '2700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(22, 8, 'single', '1500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(23, 8, 'double', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(24, 8, 'suite', '2400.00', '2025-02-02 07:59:40', NULL, 'Available'),
(25, 9, 'single', '1200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(26, 9, 'double', '1500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(27, 9, 'suite', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(28, 10, 'single', '2500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(29, 10, 'double', '3000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(30, 10, 'suite', '3500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(31, 11, 'single', '2200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(32, 11, 'double', '2700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(33, 11, 'suite', '3200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(34, 12, 'single', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(35, 12, 'double', '2500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(36, 12, 'suite', '3000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(37, 13, 'single', '1800.00', '2025-02-02 07:59:40', NULL, 'Available'),
(38, 13, 'double', '2200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(39, 13, 'suite', '2700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(40, 14, 'single', '1600.00', '2025-02-02 07:59:40', NULL, 'Available'),
(41, 14, 'double', '2000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(42, 14, 'suite', '2500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(43, 15, 'single', '3000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(44, 15, 'double', '3500.00', '2025-02-02 07:59:40', NULL, 'Available'),
(45, 15, 'suite', '4000.00', '2025-02-02 07:59:40', NULL, 'Available'),
(46, 16, 'single', '2700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(47, 16, 'double', '3200.00', '2025-02-02 07:59:40', NULL, 'Available'),
(48, 16, 'suite', '3700.00', '2025-02-02 07:59:40', NULL, 'Available'),
(49, 17, 'single', '2400.00', '2025-02-02 07:59:40', NULL, 'Available'),
(50, 17, 'double', '2900.00', '2025-02-02 07:59:40', NULL, 'Available'),
(51, 17, 'suite', '3400.00', '2025-02-02 07:59:40', NULL, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `room_availability`
--

CREATE TABLE `room_availability` (
  `availability_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `status` varchar(50) DEFAULT 'Available',
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `created_at`) VALUES
(3, 'Dani', 'Tunka', 'danieltunka@gmail.com', '$2y$10$AymWQ0oVMqjHAtEViJNm7.n3DzM.IiSyJBuFJg0Q36OUS0o1lfikq', '2025-02-02 06:28:42'),
(5, 'Simelo', 'Dechu', 'simelodechu@gmail.com', '$2y$10$lnH9Fl7OHIKPgr61fSmauu2ndW3UqSf9vTjuRLMG7nQpn7g1gBdgy', '2025-02-02 06:33:31'),
(10, 'robera', 'wakjira', 'kidistrobera@gmail.com', '$2y$10$6SyBmrOBIocrCgYqw3yt1e0abuDsgqINzCCvLARGpls6mVajYqzI2', '2025-02-03 11:17:24'),
(11, 'simelo', 'dechu', 'belaynesh@gmail.com', '$2y$10$NsJz/mws8GBipKfgzm1PZ.6ijrXjkDKGEIBbn.it5YFhvfOqGJt76', '2025-02-03 11:25:37'),
(12, 'tedros', 'teshome', 'danieltunkayh@gmail.com', '$2y$10$dtQ9beVJE49QzsF.W4X7leLfW1ziNprzLNGjOxkma9jHXkmh9RfV.', '2025-02-03 22:39:52'),
(13, 'beka', 'dechu', 'bekadechu@gmail.com', '$2y$10$WZshkFuP.hJgT0n4kftVCOOe7Jk.KWqlnMcMs1iwL/s/DYPMcgUHy', '2025-02-04 05:36:17'),
(15, 'DEBELEE', 'Dejene', 'debeledejene@gmail.com', '$2y$10$zpdQLVTfsKPyXr7nQvY8sOQSesEcryWGMQCJz2ggCsxMGu8ZAv0Iu', '2025-02-04 07:30:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `apartments`
--
ALTER TABLE `apartments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `availability_search`
--
ALTER TABLE `availability_search`
  ADD PRIMARY KEY (`search_id`);

--
-- Indexes for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `search_id` (`search_id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotel_descriptions`
--
ALTER TABLE `hotel_descriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `hotel_facilities`
--
ALTER TABLE `hotel_facilities`
  ADD PRIMARY KEY (`facility_id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `hotel_images`
--
ALTER TABLE `hotel_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `house_rules`
--
ALTER TABLE `house_rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `paragraphs`
--
ALTER TABLE `paragraphs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Indexes for table `room_availability`
--
ALTER TABLE `room_availability`
  ADD PRIMARY KEY (`availability_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `apartments`
--
ALTER TABLE `apartments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `availability_search`
--
ALTER TABLE `availability_search`
  MODIFY `search_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `booking_details`
--
ALTER TABLE `booking_details`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hotel_descriptions`
--
ALTER TABLE `hotel_descriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `hotel_facilities`
--
ALTER TABLE `hotel_facilities`
  MODIFY `facility_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hotel_images`
--
ALTER TABLE `hotel_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `house_rules`
--
ALTER TABLE `house_rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `paragraphs`
--
ALTER TABLE `paragraphs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `room_availability`
--
ALTER TABLE `room_availability`
  MODIFY `availability_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `apartments`
--
ALTER TABLE `apartments`
  ADD CONSTRAINT `apartments_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `booking_details`
--
ALTER TABLE `booking_details`
  ADD CONSTRAINT `booking_details_ibfk_1` FOREIGN KEY (`search_id`) REFERENCES `availability_search` (`search_id`);

--
-- Constraints for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD CONSTRAINT `contact_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `hotel_descriptions`
--
ALTER TABLE `hotel_descriptions`
  ADD CONSTRAINT `hotel_descriptions_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

--
-- Constraints for table `hotel_facilities`
--
ALTER TABLE `hotel_facilities`
  ADD CONSTRAINT `hotel_facilities_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

--
-- Constraints for table `hotel_images`
--
ALTER TABLE `hotel_images`
  ADD CONSTRAINT `hotel_images_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

--
-- Constraints for table `house_rules`
--
ALTER TABLE `house_rules`
  ADD CONSTRAINT `house_rules_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `paragraphs`
--
ALTER TABLE `paragraphs`
  ADD CONSTRAINT `paragraphs_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`),
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_availability`
--
ALTER TABLE `room_availability`
  ADD CONSTRAINT `room_availability_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
