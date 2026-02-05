-- Add extend_hours column to roombook table
-- Run this SQL query in phpMyAdmin or MySQL command line

ALTER TABLE `roombook` ADD `extend_hours` INT(10) DEFAULT 0 AFTER `nodays`;
