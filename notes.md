# Lab 9 notes

## Task 1: arrays

1. **What is an indexed array, and how do you access its values?**  
   An indexed array stores values under numeric keys that start at zero. Access a value by its index, such as `$days[0]` for the first item.

2. **How is an associative array different from an indexed array?**  
   An associative array uses named keys, such as `$event['title']`, instead of relying on numeric indexes. Named keys make each value's purpose clear.

3. **How can an array of records represent campus events?**  
   Store each event as an associative array with fields such as `title`, `category`, and `date`, then place those records in an indexed array. A loop can process each event consistently.

4. **What are array functions useful for?**  
   Functions such as `count()` and `array_column()` help inspect and extract data. For example, `count($events)` returns the number of records and `array_column($events, 'title')` collects their titles.

5. **What do `explode()`, `implode()`, `array_unique()`, the spread operator, and `sort()` do?**  
   `explode()` splits a string into an array, while `implode()` joins array values into a string. `array_unique()` removes duplicate values, the spread operator copies values into a new array, and `sort()` orders a list by value.
