USE `restoran`;

ALTER TABLE `admins` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
ALTER TABLE `users` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
ALTER TABLE `foods` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
ALTER TABLE `cart` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
ALTER TABLE `orders` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
ALTER TABLE `bookings` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
ALTER TABLE `reviews` MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

SET @quantity_exists = (
  SELECT COUNT(*)
  FROM information_schema.columns
  WHERE table_schema = DATABASE()
    AND table_name = 'cart'
    AND column_name = 'quantity'
);
SET @migration_sql = IF(
  @quantity_exists = 0,
  'ALTER TABLE `cart` ADD COLUMN `quantity` int unsigned NOT NULL DEFAULT 1 AFTER `image`',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

ALTER TABLE `orders`
  MODIFY `zipcode` varchar(20) NOT NULL,
  MODIFY `phone_number` varchar(30) NOT NULL,
  MODIFY `total_price` decimal(10,2) NOT NULL;

CREATE TABLE IF NOT EXISTS `contact` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
