-- Optional: point your 4 courses at the same images you used in Week 2.
-- Run in phpMyAdmin (your database selected).
UPDATE courses SET image_path = 'https://www.learncomputerscienceonline.com/wp-content/uploads/2023/05/Introduction-To-Computer-Science-CS-Major.jpg', image_alt = 'Students learning computer science' WHERE course_id = 1;
UPDATE courses SET image_path = 'https://media.geeksforgeeks.org/wp-content/cdn-uploads/20221222184908/web-development1.png', image_alt = 'Students working together' WHERE course_id = 2;
UPDATE courses SET image_path = 'https://www.adobe.com/acrobat/hub/media_1af3c051cf3362980b5537ddfcbf216ecc71931b3.jpg?width=1200&format=pjpg&optimize=medium', image_alt = 'Study books and materials' WHERE course_id = 3;
UPDATE courses SET image_path = 'https://miro.medium.com/1*yMApqCa2hwm5WV-A-IfkKg.jpeg', image_alt = 'Students studying information technology' WHERE course_id = 4;
