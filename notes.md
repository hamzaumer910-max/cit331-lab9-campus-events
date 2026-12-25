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

## Task 2: storage

1. **Why store events in a JSON file?**  
   JSON is a lightweight, human-readable format that PHP can encode and decode without a database.

2. **How does `loadEvents()` handle a missing, empty, or corrupt data file?**  
   It returns an empty array if the file is missing or empty, and catches JSON decoding errors to return an empty array for invalid JSON.

3. **How does `saveEvents()` help protect the data file?**  
   It encodes the events as readable JSON and uses `LOCK_EX` while writing to prevent simultaneous writes from interleaving.

4. **How can an event be located and assigned a new ID?**  
   `findEvent()` searches for an event by ID, and `nextId()` returns one greater than the highest numeric ID currently in the list.

5. **Why deny direct web access to the data folder?**  
   The `data/.htaccess` rule `Require all denied` prevents visitors from requesting the JSON file directly; the PHP application reads it from the server instead.

Missing file test result: [Record the result here]

Corrupt file test result: [Record the result here]

## Task 3: list

### Filter results

Record the displayed event count after testing each filter in the browser.

| Filter | Selection / query | Result count |
|---|---|---|
| Upcoming events | `when=upcoming` | [Test in browser] |
| Past events | `when=past` | [Test in browser] |
| All events | `when=all` | [Test in browser] |
| Category | `category=Workshop` | [Test in browser] |
| Search | `q=robotics` | [Test in browser] |
| Combined filters | `category=Social`, `when=upcoming` | [Test in browser] |
| No matching events | `q=no-such-event` | [Test in browser] |

### Lab questions

1. **Why should query-string values be validated against an allowlist?**  
   Allowlist validation limits filters and messages to known values, preventing unexpected input from affecting application behavior.

2. **How does `array_filter()` apply the selected filters?**  
   Its callback receives each event and captures the selected category, date range, search text, and today's date with `use`. It returns `true` only when that event matches every active filter.

3. **Why use `usort()` after filtering?**  
   `usort()` orders the remaining events by their ISO-formatted date strings, so the list is displayed chronologically from earliest to latest.

4. **Why calculate statistics from all events instead of the filtered list?**  
   The statistics describe the complete event collection and remain consistent while a visitor changes search or filter criteria.

## Task 4: add

1. **Why validate submitted form data on the server?**  
   Client-side checks can be bypassed, so the server must validate every field before an event is saved.

2. **How does the category whitelist improve validation?**  
   Strict `in_array()` checking accepts only one of the defined categories and rejects arbitrary submitted values.

3. **How is the event date checked?**  
   `DateTimeImmutable::createFromFormat('!Y-m-d', ...)` parses the expected format; comparing the formatted value ensures an exact date match, and the date must not be before today.

4. **What does Post-Redirect-Get do after a successful save?**  
   The server redirects to the events page after saving, so refreshing the destination does not resubmit the POST request.

5. **Why escape submitted values when redisplaying a form?**  
   Passing values through `e()` treats user input as text in the HTML instead of executable markup, helping prevent cross-site scripting.

DevTools validation/tampering observation: [Record your browser observation here]

XSS test observation: [Record your browser observation here]

## Task 5: delete and export

### HTTP status results

Record the observed status after testing each request in the browser or DevTools.

| Request | Expected status | Observed status |
|---|---:|---|
| Delete endpoint with GET | 405 Method Not Allowed | [Test manually] |
| Delete POST with a missing ID | 302 redirect | [Test manually] |
| Delete POST with an invalid or unknown ID | 302 redirect | [Test manually] |
| Delete POST with an existing event ID | 302 redirect | [Test manually] |
| Download CSV with GET | 200 OK | [Test manually] |

### Lab questions

1. **Why must event deletion use POST instead of GET?**  
   Deleting changes stored data, so it should use a state-changing request rather than a link that can be followed unintentionally.

2. **Why validate the event ID and check that the event exists?**  
   Integer validation rejects malformed input, and checking for the event before deletion avoids changing the data when the ID is missing or unknown.

3. **Why use `basename()` and `is_file()` before removing a poster?**  
   `basename()` prevents a submitted filename from selecting a path outside the uploads folder, while `is_file()` ensures only an existing file is unlinked.

4. **Why include a UTF-8 BOM and use `fputcsv()` for the export?**  
   The BOM helps spreadsheet programs recognize UTF-8 text, and `fputcsv()` correctly quotes and separates values that contain commas or quotes.

## Task 6: upload

### Upload test results

Test each upload case in the browser and record the result.

| Test case | Expected result | Observed result |
|---|---|---|
| Valid JPEG, PNG, or WebP image under 1,000,000 bytes | Image is saved and shown as the event poster | [Test manually] |
| No poster selected | Event is saved with no poster | [Test manually] |
| Unsupported file type or non-image file | Validation error; no poster is saved | [Test manually] |
| Image larger than 1,000,000 bytes | Validation error; no poster is saved | [Test manually] |

### Lab questions

1. **Why check the uploaded file's MIME type on the server?**  
   The browser's `accept` attribute is only a convenience; server-side MIME detection helps reject files whose actual content is not an allowed image type.

2. **Why also call `getimagesize()`?**  
   It verifies that the uploaded content can be recognized as an image, adding a second check beyond the MIME type.

3. **Why generate a random filename instead of keeping the original name?**  
   A random name avoids collisions and prevents untrusted original filenames from influencing the saved path.

4. **Why block script execution and directory listing in `uploads/`?**  
   The `.htaccess` rules prevent uploaded content from being executed as a server-side script and keep visitors from browsing the uploads directory.

## Task 7: api

1. **What does an API endpoint do in this application?**  
   The endpoint returns event data as JSON so another page, such as `live.html`, can request and display it without rendering the PHP page.

2. **Why validate API filter values against allowlists?**  
   Allowlists ensure only supported categories and date ranges are applied, making query behavior predictable and preventing arbitrary values from becoming filters.

3. **How does the live page safely display API data and handle failures?**  
   It fetches JSON, checks the response, and inserts event values with `textContent` rather than interpreting them as HTML. Network or response errors produce a generic status message.

### Attack table

| Attack | Plain-language explanation | Lab 9 mitigation |
|---|---|---|
| XSS (cross-site scripting) | An attacker tries to make a page run injected HTML or JavaScript. | Escape PHP-rendered output with `e()` and use JavaScript `textContent` for API data. |
| SQL injection | An attacker adds SQL syntax to input to manipulate a database query. | This lab uses JSON storage rather than SQL; if SQL is added, use parameterized queries and validate input. |
| Path traversal | An attacker submits path components such as `../` to access files outside an intended folder. | Use generated upload filenames and `basename()` when constructing poster paths. |
| Unvalidated upload | An attacker uploads a script or disguised/non-image file. | Validate upload error, size, MIME type, and image data on the server; block script execution in `uploads/`. |
| Direct object access / missing auth | A user changes an ID or URL to access or modify another record without permission checks. | Validate IDs and verify records exist; this lab has no authentication, so a real deployment must also enforce authorization. |
