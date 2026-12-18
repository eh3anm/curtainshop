-- Sample Persian seed data for Curtain Shop (curtaindb)
USE `curtaindb`;

INSERT IGNORE INTO `person` (`PersonID`, `FirstName`, `LastName`, `PhoneNumber`, `Email`) VALUES
  (101, 'احسان', 'خدادوست', '09123456789', 'ehsan@pardesara.ir'),
  (102, 'سارا', 'محمدی', '09129876543', 'sara.m@example.com'),
  (103, 'رضا', 'کریمی', '09351122334', 'reza.k@pardesara.ir'),
  (104, 'مریم', 'حسینی', '09194455667', 'maryam.h@example.com'),
  (105, 'امیر', 'رضایی', '09127788990', 'amir.r@example.com');

INSERT IGNORE INTO `employee` (`EmployeeID`, `Role`, `Salary`) VALUES
  (101, 'مدیر فروش و طراحی', 32000000),
  (103, 'مشاور و نصاب ارشد', 24000000);

INSERT IGNORE INTO `customer` (`CustomerID`, `Address`, `JoinDate`) VALUES
  (102, 'تهران، زعفرانیه، خیابان مقدس اردبیلی', '2026-01-15'),
  (104, 'تهران، سعادت‌آباد، بلوار دریا', '2026-02-08'),
  (105, 'تهران، نیاوران، خیابان باهنر', '2026-03-01');

INSERT IGNORE INTO `curtain` (`CurtainID`, `Type`, `Color`, `Material`, `Dimensions`, `Price`) VALUES
  (201, 'مخمل کالیفرنیا', 'زرشکی سلطنتی', 'مخمل ترک درجه یک', '300x280 سانتی‌متر', 6800000),
  (202, 'حریر شاین', 'شیری طلایی', 'حریر ابریشم', '400x280 سانتی‌متر', 3900000),
  (203, 'زبرا دومکانیزم', 'کرم نسکافه‌ای', 'پلی‌استر ضدآفتاب', '180x220 سانتی‌متر', 2750000),
  (204, 'پانچ مینیمال', 'طوسی روشن', 'کتان هازان', '350x280 سانتی‌متر', 5200000),
  (205, 'بلک‌اوت اتاق خواب', 'سرمه‌ای', 'پارچه سه‌لایه عایق نور', '260x280 سانتی‌متر', 4600000);

INSERT IGNORE INTO `peyment` (`PeymentID`, `Type`, `Amount`, `Description`) VALUES
  (301, 'کارتخوان', 10700000, 'تسویه کامل سفارش پذیرایی (مخمل + حریر)'),
  (302, 'انتقال بانکی', 5200000, 'پیش‌پرداخت و تسویه پرده پانچ مینیمال'),
  (303, 'نقدی', 7350000, 'سفارش اتاق خواب و آشپزخانه');

INSERT IGNORE INTO `order` (`OrderID`, `CustomerID`, `EmployeeID`, `PeymentID`, `OrderDate`, `Status`) VALUES
  (401, 102, 101, 301, '2026-03-10', 'نصب شده'),
  (402, 104, 103, 302, '2026-03-14', 'در حال دوخت'),
  (403, 105, 101, 303, '2026-03-16', 'آماده ارسال');

INSERT IGNORE INTO `order_curtain` (`OrderID`, `CurtainID`) VALUES
  (401, 201),
  (401, 202),
  (402, 204),
  (403, 203),
  (403, 205);
