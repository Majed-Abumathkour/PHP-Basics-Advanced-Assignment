<?php
/**
 * Web 2 Assignment 1 - Solutions
 * MAJED A. M. ABUMATHKOUR - 120221624
 *
 * Notes:
 * - This file solves Q1 to Q10
 */

// In browser mode, force plain text so alignment/new lines are easy to read.
// PHP_SAPI lets us detect whether script runs in CLI or through web server.
if (PHP_SAPI !== 'cli') {
    // sends an HTTP header to the browser.
    header('Content-Type: text/plain; charset=UTF-8');
}

// Set timezone so all date()/mktime() results are stable and predictable.
date_default_timezone_set('Asia/Hebron');

echo "==================== PHP Assignment Solutions (Q1-Q10) ====================\n\n";


// #region Q1 - Smart name badge generator
// =============================================================================
// Q1. Smart name badge generator
// =============================================================================
echo "------------------------------ Q1 ---------------------------------\n";

// Store 5 full names with random extra spaces.
$q1_names = [
    "   Majed Abumathkour   ",
    " Name                                               ",
    "Ali   Ali",
    "   Noor Ahmad   ",
    "   Abdulrahman Goal   "
];

// date('l') returns full day name (Monday, Tuesday, ...).
$q1_dayName = date('l');

foreach ($q1_names as $q1_name) {
    // trim() removes spaces from start/end only.
    $q1_trimmedName = trim($q1_name);

    // strtoupper() converts alphabetic letters to uppercase.
    $q1_upperName = strtoupper($q1_trimmedName);

    // str_replace(' ', '', ...) removes ALL literal spaces from the string.
    $q1_noSpaces = str_replace(' ', '', $q1_upperName);

    // strlen() counts the number of characters in the processed string.
    $q1_charCount = strlen($q1_noSpaces);

    // Only print names whose character count (excluding spaces) is > 10.
    if ($q1_charCount > 10) {
        echo $q1_upperName . " - " . $q1_dayName . "\n";
    }
}

echo "\n";

// #endregion Q1

// #region Q2 - Birthday countdown with weekday check
// =============================================================================
// Q2. Birthday countdown with weekday check
// =============================================================================
echo "------------------------------ Q2 ---------------------------------\n";

// Birthday format is "d-m". We intentionally use position-based parsing only.
$q2_birthday = "15-4";

// strpos() gives index of "-" separator.
$q2_dashPos = strpos($q2_birthday, "-");

if ($q2_dashPos !== false) {
    // substr() slices the string by index:
    // - first part from 0 to before "-"
    // - second part from after "-" to end
    $q2_dayPart = substr($q2_birthday, 0, $q2_dashPos);
    $q2_monthPart = substr($q2_birthday, $q2_dashPos + 1);

    // Cast to integers for date arithmetic.
    $q2_birthDay = (int)$q2_dayPart;
    $q2_birthMonth = (int)$q2_monthPart;

    // mktime() builds timestamps at midnight for safe whole-day difference.
    $q2_todayTs = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
    $q2_currentYear = (int)date('Y');
    $q2_nextBirthdayTs = mktime(0, 0, 0, $q2_birthMonth, $q2_birthDay, $q2_currentYear);

    // If birthday is already passed this year, move to next year.
    if ($q2_nextBirthdayTs < $q2_todayTs) {
        $q2_nextBirthdayTs = mktime(0, 0, 0, $q2_birthMonth, $q2_birthDay, $q2_currentYear + 1);
    }

    // Convert timestamp difference to days (86400 seconds/day).
    $q2_daysRemaining = (int)round(($q2_nextBirthdayTs - $q2_todayTs) / 86400);

    // date('N') gives ISO weekday number: Mon=1 ... Sun=7.
    $q2_isoWeekday = (int)date('N', $q2_nextBirthdayTs);
    $q2_weekType = ($q2_isoWeekday >= 6) ? "weekend" : "weekday";

    echo "Next birthday: " . date('d-F-Y', $q2_nextBirthdayTs) . "\n";
    echo "Days remaining: " . $q2_daysRemaining . "\n";
    echo "Falls on: " . date('l', $q2_nextBirthdayTs) . " - " . $q2_weekType . "\n";
} else {
    echo "Invalid birthday format. Expected d-m.\n";
}

echo "\n";

// #endregion Q2

// #region Q3 - Palindrome multiplication filter
// =============================================================================
// Q3. Palindrome multiplication filter
// =============================================================================
echo "------------------------------ Q3 ---------------------------------\n";

$q3_n = 22;

// Loop from 10 down to 1 as required.
for ($q3_multiplier = 10; $q3_multiplier >= 1; $q3_multiplier--) {
    // Skip even multipliers.
    if ($q3_multiplier % 2 === 0) {
        continue;
    }

    $q3_result = $q3_n * $q3_multiplier;

    // Manual palindrome check (no strrev()):
    // build reversed string by reading from end to start.
    $q3_resultText = (string)$q3_result;
    $q3_reversed = "";
    for ($q3_i = strlen($q3_resultText) - 1; $q3_i >= 0; $q3_i--) {
        $q3_reversed .= $q3_resultText[$q3_i];
    }

    $q3_isPalindrome = ($q3_resultText === $q3_reversed);

    echo $q3_n . " x " . $q3_multiplier . " = " . $q3_result;
    if ($q3_isPalindrome) {
        echo " [P]";
    }
    echo "\n";
}

echo "\n";

// #endregion Q3

// #region Q4 - Email domain extractor with pattern display
// =============================================================================
// Q4. Email domain extractor with pattern display
// =============================================================================
echo "------------------------------ Q4 ---------------------------------\n";

$q4_emails = [
    "majedabumathkour@gmail.com",
    "zouqlam@iug.edu",
    "web.2.development@gmail.com",
    "cr7@cr7.net",   // username length < 4 -> should be skipped
    "leo_messi@gmail.com"
];

foreach ($q4_emails as $q4_emailRaw) {
    $q4_email = trim($q4_emailRaw);

    // Find "@" index with strpos() (position-based extraction requirement).
    $q4_atPos = strpos($q4_email, "@");
    if ($q4_atPos === false) {
        echo "Invalid email (missing @): " . $q4_email . "\n\n";
        continue;
    }

    // Extract username and domain using substr() only.
    $q4_username = substr($q4_email, 0, $q4_atPos);
    $q4_domain = substr($q4_email, $q4_atPos + 1);

    // trim() ensures edge spaces are removed before length check.
    $q4_usernameClean = trim($q4_username);
    $q4_usernameLen = strlen($q4_usernameClean);

    if ($q4_usernameLen < 4) {
        echo "Skipped (username length < 4): " . $q4_email . "\n\n";
        continue;
    }

    echo "Email: " . $q4_email . "\n";
    echo "Username: " . $q4_usernameClean . " | Domain: " . $q4_domain . "\n";
    echo "Hollow diamond (height = username length = " . $q4_usernameLen . "):\n";

    // Build hollow diamond that works for both odd and even heights:
    // - topRows uses ceil(): odd height gets one center row, even height gets two middle rows.
    // - level controls how wide current row is.
    //   Example even n=6 => levels: 0,1,2,2,1,0 (this avoids the previous asymmetry bug).
    $q4_topRows = (int)ceil($q4_usernameLen / 2);

    for ($q4_row = 0; $q4_row < $q4_usernameLen; $q4_row++) {
        if ($q4_row < $q4_topRows) {
            $q4_level = $q4_row;
        } else {
            $q4_level = ($q4_usernameLen - 1) - $q4_row;
        }

        // Leading spaces keep the diamond centered.
        $q4_leadingSpaces = $q4_topRows - 1 - $q4_level;

        // Row with level=0 has one star at the tip.
        // Other rows are hollow: star + inner spaces + star.
        if ($q4_level === 0) {
            $q4_line = str_repeat(' ', $q4_leadingSpaces) . '*';
        } else {
            $q4_innerSpaces = ($q4_level * 2) - 1;
            $q4_line = str_repeat(' ', $q4_leadingSpaces)
                . '*'
                . str_repeat(' ', $q4_innerSpaces)
                . '*';
        }

        echo $q4_line . "\n";
    }

    echo "\n";
}

// #endregion Q4

// #region Q5 - Swap and sequence builder
// =============================================================================
// Q5. Swap and sequence builder
// =============================================================================
echo "------------------------------ Q5 ---------------------------------\n";

$q5_a = 1;
$q5_b = 10;

echo "Before swap: A = " . $q5_a . ", B = " . $q5_b . "\n";

// Arithmetic swap without a third variable:
// 1) A = A + B
// 2) B = A - B (old A)
// 3) A = A - B (old B)
$q5_a = $q5_a + $q5_b;
$q5_b = $q5_a - $q5_b;
$q5_a = $q5_a - $q5_b;

echo "After swap:  A = " . $q5_a . ", B = " . $q5_b . "\n";

$q5_start = min($q5_a, $q5_b);
$q5_end = max($q5_a, $q5_b);

$q5_collected = [];
$q5_evenCounter = 0;

for ($q5_num = $q5_start; $q5_num <= $q5_end; $q5_num++) {
    // Skip multiples of 3.
    if ($q5_num % 3 === 0) {
        continue;
    }

    // Track even numbers separately so we can skip every 4th even.
    if ($q5_num % 2 === 0) {
        $q5_evenCounter++;
        if ($q5_evenCounter % 4 === 0) {
            continue;
        }
    }

    $q5_collected[] = $q5_num;
}

// implode('-' , array) creates dash-separated line with no extra dash at ends.
echo "Sequence: " . implode("-", $q5_collected) . "\n\n";

// #endregion Q5

// #region Q6 - Next-Friday countdown calendar
// =============================================================================
// Q6. Next-Friday countdown calendar
// =============================================================================
echo "------------------------------ Q6 ---------------------------------\n";

$q6_todayTs = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
$q6_todayIso = (int)date('N', $q6_todayTs); // ISO weekday: Mon=1 ... Sun=7

// Friday in ISO numbering is 5.
$q6_daysToFriday = 5 - $q6_todayIso;

// If today is Friday (0) or after Friday (negative), move to next week's Friday.
if ($q6_daysToFriday <= 0) {
    $q6_daysToFriday += 7;
}

echo "Today is: " . date('l, d-F-Y', $q6_todayTs) . "\n";
echo "Days until next Friday: " . $q6_daysToFriday . "\n";
echo "Countdown calendar:\n";

for ($q6_offset = 0; $q6_offset <= $q6_daysToFriday; $q6_offset++) {
    // mktime() with day + offset safely rolls into next month/year if needed.
    $q6_currentTs = mktime(
        0,
        0,
        0,
        (int)date('n', $q6_todayTs),
        (int)date('j', $q6_todayTs) + $q6_offset,
        (int)date('Y', $q6_todayTs)
    );

    $q6_dayName = date('l', $q6_currentTs);
    $q6_dateText = date('d-F-Y', $q6_currentTs);
    $q6_iso = (int)date('N', $q6_currentTs);
    $q6_todayMark = ($q6_offset === 0) ? " [TODAY]" : "";

    echo $q6_dayName . $q6_todayMark . " - " . $q6_dateText . "\n";

    // str_repeat('-', N) creates separator length equal to ISO weekday number.
    echo str_repeat("-", $q6_iso) . "\n";
}

echo "\n";

// #endregion Q6

// #region Q7 - Full pipeline - name to code to verify
// =============================================================================
// Q7. Full pipeline - name to code to verify
// =============================================================================
echo "------------------------------ Q7 ---------------------------------\n";

$q7_rawName = "  Majed   Abumathkour mmmmmmmmmmmmm   ";

// Step 1: normalize spaces and letter case.
$q7_trimmed = trim($q7_rawName);
$q7_upper = strtoupper($q7_trimmed);

// Step 2: remove vowels manually (A, E, I, O, U) using character-by-character scan.
$q7_vowels = ['A', 'E', 'I', 'O', 'U'];
$q7_withoutVowels = "";

for ($q7_i = 0; $q7_i < strlen($q7_upper); $q7_i++) {
    $q7_char = $q7_upper[$q7_i];
    if (!in_array($q7_char, $q7_vowels, true)) {
        $q7_withoutVowels .= $q7_char;
    }
}

// Count remaining characters excluding spaces.
$q7_countNoSpaces = strlen(str_replace(' ', '', $q7_withoutVowels));

echo "Processed name: " . $q7_withoutVowels . "\n";
echo "Character count: " . $q7_countNoSpaces;
if ($q7_countNoSpaces % 2 === 0) {
    echo " (even)\n";
} else {
    echo " (odd)\n";
}

if ($q7_countNoSpaces % 2 === 0) {
    // If count is even, check whether count itself is palindrome number.
    $q7_countText = (string)$q7_countNoSpaces;
    $q7_reverseCount = "";
    for ($q7_j = strlen($q7_countText) - 1; $q7_j >= 0; $q7_j--) {
        $q7_reverseCount .= $q7_countText[$q7_j];
    }

    if ($q7_countText === $q7_reverseCount) {
        echo $q7_countNoSpaces . " is a palindrome.\n";
    } else {
        echo $q7_countNoSpaces . " is not a palindrome.\n";
    }
} else {
    // If count is odd, print multiplication table with odd multipliers only.
    echo "Odd multiplier table for count " . $q7_countNoSpaces . ":\n";
    for ($q7_m = 10; $q7_m >= 1; $q7_m--) {
        if ($q7_m % 2 === 0) {
            continue;
        }
        echo $q7_countNoSpaces . " x " . $q7_m . " = " . ($q7_countNoSpaces * $q7_m) . "\n";
    }
}

// Calculate days until next Friday and append to final result line.
$q7_todayIso = (int)date('N');
$q7_daysToFriday = 5 - $q7_todayIso;
if ($q7_daysToFriday <= 0) {
    $q7_daysToFriday += 7;
}

echo "Days until Friday: " . $q7_daysToFriday . "\n";
echo "Result: " . $q7_countNoSpaces . "-" . $q7_daysToFriday . "\n\n";

// #endregion Q7

// #region Q8 - Number grid with diagonal palindrome scan
// =============================================================================
// Q8. Number grid with diagonal palindrome scan
// =============================================================================
echo "------------------------------ Q8 ---------------------------------\n";

$q8_grid = [];

echo "5x5 Grid (row * col):\n";
for ($q8_row = 1; $q8_row <= 5; $q8_row++) {
    for ($q8_col = 1; $q8_col <= 5; $q8_col++) {
        $q8_value = $q8_row * $q8_col;
        $q8_grid[$q8_row][$q8_col] = $q8_value;

        // printf with fixed-width column for aligned output.
        printf("%-4d", $q8_value);
    }
    echo "\n";
}

// Collect main diagonal values as a single string.
$q8_diagonalString = "";
for ($q8_i = 1; $q8_i <= 5; $q8_i++) {
    $q8_diagonalString .= (string)$q8_grid[$q8_i][$q8_i];
}

// Manual palindrome check (no strrev()).
$q8_diagonalReversed = "";
for ($q8_i = strlen($q8_diagonalString) - 1; $q8_i >= 0; $q8_i--) {
    $q8_diagonalReversed .= $q8_diagonalString[$q8_i];
}
$q8_diagonalIsPalindrome = ($q8_diagonalString === $q8_diagonalReversed);

echo "Diagonal string: " . $q8_diagonalString . " - ";
echo $q8_diagonalIsPalindrome ? "palindrome\n" : "not a palindrome\n";

// Collect unique even numbers from the whole grid.
$q8_uniqueEvenMap = [];
for ($q8_row = 1; $q8_row <= 5; $q8_row++) {
    for ($q8_col = 1; $q8_col <= 5; $q8_col++) {
        $q8_value = $q8_grid[$q8_row][$q8_col];
        if ($q8_value % 2 === 0) {
            // Associative key removes duplicates naturally.
            $q8_uniqueEvenMap[$q8_value] = $q8_value;
        }
    }
}

$q8_uniqueEvenValues = array_values($q8_uniqueEvenMap);
sort($q8_uniqueEvenValues, SORT_NUMERIC);

// Skip every 3rd even number AFTER deduplication.
$q8_filteredEvens = [];
$q8_evenIndex = 0;
foreach ($q8_uniqueEvenValues as $q8_evenValue) {
    $q8_evenIndex++;
    if ($q8_evenIndex % 3 === 0) {
        continue;
    }
    $q8_filteredEvens[] = $q8_evenValue;
}

echo "Even numbers: " . implode("-", $q8_filteredEvens) . "\n\n";

// #endregion Q8

// #region Q9 - Email report with birthday cross-check
// =============================================================================
// Q9. Email report with birthday cross-check
// =============================================================================
echo "------------------------------ Q9 ---------------------------------\n";

$q9_emails = [
    "majedabumathkour@gmail.com",
    "rrrrrrrrrrrrrrrrrr@gmail.com",
    "test@gmail.com",
    "test2@gmail.com"
];

$q9_birthdays = [
    "18-1",
    "24-4",
    "24-5",
    "11-11"
];

$q9_todayTs = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
$q9_soonestDays = PHP_INT_MAX;
$q9_soonestUsername = "";

for ($q9_i = 0; $q9_i < count($q9_emails); $q9_i++) {
    $q9_email = trim($q9_emails[$q9_i]);
    $q9_birthday = $q9_birthdays[$q9_i];

    // Username extraction by position only.
    $q9_atPos = strpos($q9_email, "@");
    if ($q9_atPos === false) {
        echo "Invalid email: " . $q9_email . "\n";
        continue;
    }

    $q9_username = substr($q9_email, 0, $q9_atPos);

    // Manual palindrome check for username (case-insensitive).
    $q9_usernameReversed = "";
    for ($q9_j = strlen($q9_username) - 1; $q9_j >= 0; $q9_j--) {
        $q9_usernameReversed .= $q9_username[$q9_j];
    }
    $q9_isPalindrome = (strtolower($q9_username) === strtolower($q9_usernameReversed));

    // Parse birthday d-m using strpos + substr only.
    $q9_dashPos = strpos($q9_birthday, "-");
    $q9_day = (int)substr($q9_birthday, 0, $q9_dashPos);
    $q9_month = (int)substr($q9_birthday, $q9_dashPos + 1);

    $q9_year = (int)date('Y');
    $q9_birthdayTs = mktime(0, 0, 0, $q9_month, $q9_day, $q9_year);
    if ($q9_birthdayTs < $q9_todayTs) {
        $q9_birthdayTs = mktime(0, 0, 0, $q9_month, $q9_day, $q9_year + 1);
    }

    $q9_daysToBirthday = (int)round(($q9_birthdayTs - $q9_todayTs) / 86400);

    $q9_palLabel = $q9_isPalindrome ? "[PALINDROME]" : "[NOT PALINDROME]";
    echo $q9_email . " | Username: " . $q9_username . " " . $q9_palLabel .
        " | Birthday in " . $q9_daysToBirthday . " days\n";

    if ($q9_daysToBirthday < $q9_soonestDays) {
        $q9_soonestDays = $q9_daysToBirthday;
        $q9_soonestUsername = $q9_username;
    }
}

echo "---\n";
echo "Soonest birthday: " . $q9_soonestUsername . " (" . $q9_soonestDays . " days)\n\n";

// #endregion Q9

// #region Q10 - Grand finale - complete PHP dashboard
// =============================================================================
// Q10. Grand finale - complete PHP dashboard
// Note: solved inline (no custom function definitions), as required.
// =============================================================================
echo "------------------------------ Q10 --------------------------------\n";
echo "==================== PHP DASHBOARD ====================\n";

// [Section 1] Header with today's full date and days until next Friday.
$q10_todayTs = mktime(0, 0, 0, (int)date('n'), (int)date('j'), (int)date('Y'));
$q10_todayIso = (int)date('N', $q10_todayTs);
$q10_daysToFriday = 5 - $q10_todayIso;
if ($q10_daysToFriday <= 0) {
    $q10_daysToFriday += 7;
}
echo "[Section 1] Date: " . date('l, d-F-Y', $q10_todayTs) .
    " | Days to Friday: " . $q10_daysToFriday . "\n";
echo "-------------------------------------------------------\n";

// [Section 2] Name processing pipeline.
$q10_rawName = "   Majed AbumathkourMM   ";
$q10_trimmedName = trim($q10_rawName);
$q10_upperName = strtoupper($q10_trimmedName);

// Remove vowels from uppercase name. Spaces remain in display text.
$q10_vowelFreeName = str_replace(['A', 'E', 'I', 'O', 'U'], '', $q10_upperName);
$q10_count = strlen(str_replace(' ', '', $q10_vowelFreeName));

// Palindrome check on numeric count without strrev().
$q10_countText = (string)$q10_count;
$q10_countReversed = "";
for ($q10_i = strlen($q10_countText) - 1; $q10_i >= 0; $q10_i--) {
    $q10_countReversed .= $q10_countText[$q10_i];
}
$q10_countPalindrome = ($q10_countText === $q10_countReversed) ? "YES" : "NO";

echo "[Section 2] Name: " . $q10_vowelFreeName .
    " | Count: " . $q10_count .
    " | Count palindrome: " . $q10_countPalindrome . "\n";
echo "-------------------------------------------------------\n";

// [Section 3] Multiplication table for N (odd multipliers only), mark palindrome results.
$q10_n = 1111;
echo "[Section 3] Multiplication table for N = " . $q10_n . " (odd multipliers only)\n";
for ($q10_m = 10; $q10_m >= 1; $q10_m--) {
    if ($q10_m % 2 === 0) {
        continue;
    }

    $q10_result = $q10_n * $q10_m;
    $q10_resultText = (string)$q10_result;
    $q10_resultReversed = "";
    for ($q10_k = strlen($q10_resultText) - 1; $q10_k >= 0; $q10_k--) {
        $q10_resultReversed .= $q10_resultText[$q10_k];
    }
    $q10_mark = ($q10_resultText === $q10_resultReversed) ? " [P]" : "";

    echo $q10_n . " x " . $q10_m . " = " . $q10_result . $q10_mark . "\n";
}
echo "-------------------------------------------------------\n";

// [Section 4] Even numbers 0-50 skipping every 3rd even number.
$q10_evenList = [];
$q10_evenCounter = 0;
for ($q10_num = 0; $q10_num <= 50; $q10_num += 2) {
    $q10_evenCounter++;
    if ($q10_evenCounter % 3 === 0) {
        continue;
    }
    $q10_evenList[] = $q10_num;
}
echo "[Section 4] Even numbers (skip every 3rd): " . implode("-", $q10_evenList) . "\n";
echo "-------------------------------------------------------\n";

// [Section 5] Username extraction from email using strpos + substr.
$q10_email = "majedabumathkour@gmail.com";
$q10_atPos = strpos($q10_email, "@");
$q10_username = substr($q10_email, 0, $q10_atPos);
echo "[Section 5] Email: " . $q10_email . " | Username: " . $q10_username . "\n";
echo "-------------------------------------------------------\n";

// [Section 6] Swap two numbers without third variable.
$q10_a = 1;
$q10_b = 55;
$q10_a = $q10_a + $q10_b;
$q10_b = $q10_a - $q10_b;
$q10_a = $q10_a - $q10_b;
echo "[Section 6] Swapped values => A: " . $q10_a . ", B: " . $q10_b . "\n";
echo "-------------------------------------------------------\n";

// [Section 7] Hollow diamond. Height = vowel-free count, maximum 9.
// Reuse the vowel-free character count from Section 2 instead of recomputing it.
$q10_height = $q10_count;
if ($q10_height > 9) {
    $q10_height = 9;
}
if ($q10_height < 1) {
    $q10_height = 1;
}

echo "[Section 7] Hollow diamond (height = " . $q10_height . "):\n";

// Same logic used in Q4, so even and odd heights are both symmetric.
$q10_topRows = (int)ceil($q10_height / 2);

for ($q10_row = 0; $q10_row < $q10_height; $q10_row++) {
    if ($q10_row < $q10_topRows) {
        $q10_level = $q10_row;
    } else {
        $q10_level = ($q10_height - 1) - $q10_row;
    }

    $q10_leadingSpaces = $q10_topRows - 1 - $q10_level;

    if ($q10_level === 0) {
        $q10_line = str_repeat(' ', $q10_leadingSpaces) . '*';
    } else {
        $q10_innerSpaces = ($q10_level * 2) - 1;
        $q10_line = str_repeat(' ', $q10_leadingSpaces)
            . '*'
            . str_repeat(' ', $q10_innerSpaces)
            . '*';
    }

    echo $q10_line . "\n";
}
echo "-------------------------------------------------------\n";

// [Section 8] Numbers 1-30 skipping multiples of 4.
$q10_numbers = [];
for ($q10_num = 1; $q10_num <= 30; $q10_num++) {
    if ($q10_num % 4 === 0) {
        continue;
    }
    $q10_numbers[] = $q10_num;
}
echo "[Section 8] Numbers 1-30 (skip multiples of 4): " . implode("-", $q10_numbers) . "\n";
echo "=======================================================\n";

// #endregion Q10
