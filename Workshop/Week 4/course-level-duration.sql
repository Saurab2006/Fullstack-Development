-- Run once on the Course table if these columns do not exist.
ALTER TABLE Course
    ADD COLUMN CourseLevel VARCHAR(20) NULL,
    ADD COLUMN DurationWeeks INT UNSIGNED NULL;
-- Restore the Week 2 values for Web Development only when unset.
UPDATE Course SET CourseLevel = 'Beginner', DurationWeeks = 6
WHERE CourseName = 'Web Development' AND CourseLevel IS NULL AND DurationWeeks IS NULL;
