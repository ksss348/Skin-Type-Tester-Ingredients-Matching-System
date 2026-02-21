-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 20, 2026 at 07:17 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";



--
-- Table structure for table `skincare_tips`
--

CREATE TABLE `skincare_tips` (
  `id` int(11) NOT NULL,
  `skin_type` varchar(50) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `tip_text_en` text DEFAULT NULL,
  `tip_text_mm` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skincare_tips`
--

INSERT INTO `skincare_tips` (`id`, `skin_type`, `image_url`, `tip_text_en`, `tip_text_mm`) VALUES
(1, 'Dry Skin', 'dry.png', '✨ We recommend using serums with Hyaluronic Acid to keep your skin deeply hydrated from within.\r\n\r\n✨ To preserve your skin\'s natural oils, switching to a non-foaming cream cleanser would be a wonderful choice.\r\n\r\n✨ Applying a hydrating sheet mask once a week is a lovely way to give your skin an extra glow.\r\n\r\n✨ Please use a rich, nourishing moisturizer to seal in all that essential moisture throughout the day.\r\n\r\n✨ For the health of your skin, we suggest avoiding hot water and using cool water for washing instead.', '🌸 အသားအရေလေး အတွင်းပိုင်းထိ ရေဓာတ်ပြည့်ဝနေစေဖို့ Hyaluronic Acid ပါဝင်တဲ့ serum လေးတွေကို ဦးစားပေးသုံးကြည့်ပေးပါနော်။\r\n\r\n🌸 အသားအရေရဲ့ သဘာဝအဆီဓာတ်လေးတွေ မဆုံးရှုံးသွားစေဖို့ အမြှုပ်ထွက်နည်းတဲ့ Cream Cleanser လေးကို ပြောင်းသုံးကြည့်ဖို့ အကြံပြုပါရစေရှင်။\r\n\r\n🌸 တစ်ပတ်မှာ တစ်ကြိမ်လောက်တော့ အသားအရေလေး စိုပြေသွားအောင် ရေဓာတ်ဖြည့် Sheet Mask လေး ကပ်ပေးပါဦးနော်။\r\n\r\n🌸 ဖြည့်တင်းထားတဲ့ အစိုဓာတ်လေးတွေ အသားထဲမှာတင် ရှိနေစေဖို့ အာဟာရဓာတ်ကြွယ်ဝတဲ့ Moisturizer လေးနဲ့ သေချာလေး ပိတ်လှောင်ပေးထားပါရှင်။\r\n\r\n🌸 မျက်နှာသစ်တဲ့အခါ အသားအရေလေး မခြောက်သွေ့သွားစေဖို့ ရေနွေးထက်စာရင် ရေအေးလေးနဲ့ပဲ သစ်ပေးဖို့ တိုက်တွန်းပါရစေရှင်။'),
(2, 'Oily Skin', 'oily.png', '✨ Using a cleanser with Salicylic Acid (BHA) is a great way to keep your pores clear and fresh.\r\n\r\n✨ We suggest choosing oil-free or gel-based moisturizers to keep your skin hydrated without feeling greasy.\r\n\r\n✨ Applying a matte-finish sunscreen daily will help you feel confident and control mid-day shine.\r\n\r\n✨ Gently exfoliating 2-3 times a week is a lovely habit to keep your skin smooth and clean.\r\n\r\n✨ To prevent unwanted breakouts, you might want to avoid heavy, oil-based products for a while.', '🌸 ချွေးပေါက်လေးတွေ ပိတ်ဆို့တာမျိုး မဖြစ်ရအောင် Salicylic Acid (BHA) ပါဝင်တဲ့ မျက်နှာသစ်ဆေးလေးကို သုံးပေးနိုင်ပါတယ်ရှင်။\r\n\r\n🌸 အသားအရေလေး အဆီမပြန်ဘဲ စိုပြေနေစေဖို့ အဆီမပါဝင်တဲ့ (Oil-free) Gel-based moisturizer လေးကို ရွေးချယ်ပေးပါနော်။\r\n\r\n🌸 နေ့ဘက်မှာ အဆီပြန်တာလေးကို ထိန်းပေးနိုင်ဖို့ Matte ဖြစ်စေတဲ့ Sunscreen လေးကို ပုံမှန်လေး လိမ်းပေးစေချင်ပါတယ်ရှင်။\r\n\r\n🌸 ချွေးပေါက်လေးတွေ သန့်ရှင်းနေစေဖို့အတွက် တစ်ပတ်မှာ ၂ ကြိမ်လောက် ညင်ညင်သာသာလေး ဆဲလ်သေဖယ်ရှားပေးပါဦးနော်။\r\n\r\n🌸 ဝက်ခြံလေးတွေ မထွက်အောင် ကာကွယ်ဖို့အတွက် အဆီဓာတ်အရမ်းများတဲ့ Skincare ပစ္စည်းလေးတွေကို ရှောင်ကြည့်ဖို့ အကြံပြုပါရစေရှင်။'),
(3, 'Combination Skin', 'combination.png', '✨ Try \"multi-masking\" by hydrating your cheeks while managing oil on your T-zone for perfect balance.\r\n\r\n✨ For a deeper clean at night, we highly recommend trying the double cleansing method.\r\n\r\n✨ We suggest using a lightweight moisturizer for the whole face to keep it feeling fresh and airy.\r\n\r\n✨ Using a clay mask on your T-zone once a week is a wonderful way to manage excess oil naturally.\r\n\r\n✨ For those drier patches, adding an extra layer of cream only where needed will keep your skin happy.', '🌸 ပါးပြင်လေးတွေကို ရေဓာတ်ဖြည့်ပြီး T-zone ကို အဆီထိန်းပေးတဲ့ \"multi-masking\" နည်းလမ်းလေးကို သုံးကြည့်ပါဦးနော်။\r\n\r\n🌸 ညဘက်မှာ အညစ်အကြေးလေးတွေ အကုန်စင်သွားအောင် Double Cleansing နည်းလမ်းလေးနဲ့ သန့်စင်ပေးဖို့ အကြံပြုပါရစေရှင်။\r\n\r\n🌸 မျက်နှာတစ်ပြင်လုံးအတွက် ပေါ့ပေါ့ပါးပါးနဲ့ အသားထဲစိမ့်ဝင်လွယ်တဲ့ Moisturizer လေးကိုပဲ ရွေးချယ်ပေးပါနော်။\r\n\r\n🌸 အဆီပြန်တတ်တဲ့ T-zone နေရာလေးတွေအတွက်တော့ တစ်ပတ်တစ်ကြိမ် Clay mask လေး သုံးပေးတာက အဆင်ပြေစေမှာပါရှင်။\r\n\r\n🌸 အသားခြောက်တဲ့ နေရာလေးတွေမှာပဲ Cream ကို တစ်ထပ်ပိုလိမ်းပေးခြင်းအားဖြင့် အချိုးညီတဲ့ အလှတရားကို ရရှိနိုင်ပါတယ်ရှင်။'),
(4, 'Normal Skin', 'normal.png', '✨ Start your morning with an antioxidant-rich Vitamin C serum to keep your natural glow shining bright.\r\n\r\n✨ We recommend using a lightweight night cream to keep your skin supple and nourished while you rest.\r\n\r\n✨ To protect your beautiful skin from premature aging, please never skip your daily sunscreen.\r\n\r\n✨ Maintaining a consistent and simple routine is the best way to keep your skin barrier healthy and strong.\r\n\r\n✨ Drinking plenty of water is a lovely, natural way to sustain your skin\'s healthy glow every day.', '🌸 မနက်ခင်းမှာ အသားအရေလေး ပိုပြီး ဝင်းပနေစေဖို့ Antioxidant ကြွယ်ဝတဲ့ Vitamin C serum လေးကို သုံးပေးနိုင်ပါတယ်ရှင်။\r\n\r\n🌸 ညဘက်မှာ အသားအရေလေး အာဟာရပြည့်ဝနေအောင် ပေါ့ပါးတဲ့ Night Cream လေး တစ်မျိုးမျိုးကို လိမ်းအိပ်ပေးပါနော်။\r\n\r\n🌸 အရွယ်မတိုင်မီ အိုမင်းတာမျိုး မဖြစ်အောင် နေလောင်ကာခရင်မ် (Sunscreen) လေးကိုတော့ နေ့တိုင်း ပုံမှန်လေး လိမ်းပေးစေချင်ပါတယ်ရှင်။\r\n\r\n🌸 အသားအရေရဲ့ သဘာဝအတားအဆီးလေး (Skin Barrier) ခိုင်မာနေဖို့အတွက် ရိုးရှင်းတဲ့ Skincare routine လေးကိုပဲ ထိန်းသိမ်းပေးပါနော်။\r\n\r\n🌸 သဘာဝအတိုင်း ဝင်းပနေတဲ့ အသားအရေလေးကို ဆက်လက်ပိုင်ဆိုင်နိုင်ဖို့ ရေများများသောက်ပေးဖို့လည်း မမေ့ပါနဲ့ဦးရှင်။'),
(5, 'Sensitive Skin', 'sensitive.png', '✨ To keep your skin calm, we suggest choosing products that are free from fragrances and alcohol.\r\n\r\n✨ It is always a good idea to perform a small patch test before introducing any new products to your routine.\r\n\r\n✨ Washing your face with cool water instead of hot water will help keep your skin feeling comfortable.\r\n\r\n✨ Soothing ingredients like Aloe Vera and Centella are wonderful choices for your delicate skin.\r\n\r\n✨ We recommend avoiding harsh physical scrubs and choosing more gentle ways to refresh your face.', '🌸 အသားအရေလေး မနီမြန်းသွားအောင် အမွှေးနံ့နဲ့ အယ်လ်ကိုဟော မပါဝင်တဲ့ ပစ္စည်းလေးတွေကိုပဲ ရွေးချယ်ပေးစေချင်ပါတယ်ရှင်။\r\n\r\n🌸 ပစ္စည်းအသစ်လေးတွေ သုံးတိုင်း အသားအရေနဲ့ တည့်၊ မတည့် သိရအောင် နားသယ်စပ်မှာ အရင်စမ်းသပ်ပေးဖို့ အကြံပြုပါရစေနော်။\r\n\r\n🌸 အသားအရေလေး မနာကျင်အောင် မျက်နှာသစ်တဲ့အခါ ရေနွေးထက် ရေအေးလေးကိုပဲ သုံးပေးဖို့ တိုက်တွန်းပါရစေရှင်။\r\n\r\n🌸 ရှားစောင်းလက်ပတ်နဲ့ Centella လိုမျိုး အသားအရေကို အေးမြစေတဲ့ ပစ္စည်းလေးတွေက သင့်အတွက် အဖော်မွန်လေးတွေပါပဲရှင်။\r\n\r\n🌸 အသားအရေကို ထိက်ခိုက်စေနိုင်တဲ့ ပြင်းထန်တဲ့ Scrub တွေ သုံးမယ့်အစား ညင်သာတဲ့ နည်းလမ်းလေးတွေကိုပဲ ရွေးချယ်ပေးပါနော်။');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `skin_type` varchar(100) NOT NULL,
  `total_score` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `skin_type`, `total_score`) VALUES
(1, 'Nadi', 'Dry Skin', 8),
(2, 'Madi', 'Sensitive Skin', 32),
(3, 'Yoon', 'Normal Skin', 16),
(4, 'Shoon', 'Combination Skin', 24),
(5, 'Kaung', 'Combination Skin', 24),
(6, 'Kuu', 'Dry Skin', 8),
(7, '', 'Normal Skin', 16),
(8, '', 'Normal Skin', 16),
(9, '', 'Normal Skin', 16),
(10, '', 'Normal Skin', 16),
(11, 'Mya', 'Sensitive Skin', 32),
(12, 'Suu', 'Dry Skin', 8),
(13, 'Jin Jin', 'Combination Skin', 24),
(14, 'Kyal', 'Normal Skin', 16),
(15, 'Su San', 'Oily Skin', 29),
(16, 'Kit Kit', 'Sensitive Skin', 32),
(17, 'Thu Thu', 'Dry Skin', 8),
(18, 'Phoo Phoo', 'Combination Skin', 24),
(19, 'Hsu Yi', 'Sensitive Skin', 32),
(20, 'Htet Htet', 'Combination Skin', 24),
(21, 'Zin Zin', 'Sensitive Skin', 27),
(22, 'Mu Mu', 'Normal Skin', 16),
(23, 'Htoo Htoo', 'Combination Skin', 24),
(24, 'Hla Hla', 'Sensitive Skin', 32),
(25, 'Wint', 'Combination Skin', 23),
(26, 'Wint', 'Combination Skin', 22),
(27, 'Wint', 'Combination Skin', 25),
(28, 'Wint', 'Dry Skin', 4),
(29, 'Chan Chan', 'Combination Skin', 24),
(30, 'Eaint Eaint', 'Sensitive Skin', 32),
(31, 'Chue', 'Normal Skin', 18),
(32, 'Kyi Kyi', 'Oily Skin', 30),
(33, 'Kaung Kaung', 'Combination Skin', 24),
(34, 'Kaung Kaung', 'Normal Skin', 20),
(35, 'Kaung Kaung', 'Normal Skin', 20),
(36, 'Ko Ko', 'Dry Skin', 8),
(37, 'Su Su', 'Oily Skin', 31),
(38, 'Su Su', 'Oily Skin', 31),
(39, 'Su Su', 'Sensitive Skin', 32),
(40, 'Su Su', 'Normal Skin', 16),
(41, 'Su', 'Combination Skin', 24),
(42, 'Su Su', 'Sensitive Skin', 32),
(43, 'Su Su', 'Sensitive Skin', 32),
(44, 'Su Su', 'Normal Skin', 14),
(45, 'Hope', 'Combination Skin', 27),
(46, 'Luck', 'Dry Skin', 10),
(47, 'Kyal sin', 'Oily Skin', 31),
(48, 'Ki Ki', 'Dry Skin', 5),
(49, 'Suzy', 'Normal Skin', 16),
(50, 'Chan Myae', 'Sensitive Skin', 24);

--
-- Indexes for dumped tables
--


--
-- Indexes for table `skincare_tips`
--
ALTER TABLE `skincare_tips`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `skincare_tips`
--
ALTER TABLE `skincare_tips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
