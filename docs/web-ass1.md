# PHP Basics - Advanced Assignment (Web 2)

This file is a cleaned Markdown version of the assignment in `Web2-Ass1.docx`.

- Source DOCX copy: `docs/source/Web2-Ass1.docx`
- Required solution file in this repo: `solution.php`

## Part 1 - Use AI Responsibly

AI should help you learn, not replace your thinking.

### What AI is for

- Understanding what a problem asks.
- Learning specific PHP functions with small examples.
- Verifying your pseudocode logic.
- Debugging code you wrote yourself.
- Reviewing your finished code for improvements.

### What AI is not for

- Generating your submission for you.
- Replacing the problem-solving process.
- Producing code you cannot explain line by line.

### Integrity warning

Submitting AI-generated code as your own has the same consequence as copying from another student.

### Self-check test

After finishing any question, explain your code out loud line by line. If you cannot explain it, revise and test your understanding before submission.

## Part 2 - 10 Mixed-Topic Questions

All questions must be solved in one file named `solution.php`.

- Separate solutions clearly with comments.
- Each question combines two or more topics.

---

## Q1. Smart name badge generator

- Level: Medium
- Topics: Strings, Loops, Date

Store 5 full names (with random extra spaces) in an array. Loop through them and for each name:

1. `trim()` it.
2. convert to uppercase.
3. count characters excluding all spaces.
4. print only names where count > 10.
5. print current day of week beside each qualifying name.

### Requirements

- Use `trim()` and `strtoupper()` on each name.
- Count characters after removing all spaces.
- Use `date()` dynamically for the day name.
- Only print names where no-space count exceeds 10.

### Example output

```text
MOHAMMED AL-HASSAN - Saturday
FATIMA IBRAHIM ZAQOUT - Saturday
```

---

## Q2. Birthday countdown with weekday check

- Level: Medium
- Topics: Date, Strings, Arithmetic

Store a birthday as `"d-m"`. Extract day and month manually using position-based string functions only (no `explode()`).

Then:

1. calculate days until next birthday.
2. handle birthday already passed this year.
3. find weekday of next birthday.
4. report weekend or weekday.

### Requirements

- Use `strpos()` to find `"-"`.
- Use `substr()` only for extraction.
- Handle already-passed dates.
- Use `date("N", mktime(...))` for ISO weekday number.

### Example output

```text
Next birthday: 15-March-2026
Days remaining: 345
Falls on: Thursday - weekend!
```

---

## Q3. Palindrome multiplication filter

- Level: Medium-Hard
- Topics: Palindrome, Loops, Multiplication

For a given number `N`, display multiplication table from 10 down to 1.

- Skip even multipliers.
- Check each result for palindrome without `strrev()`.
- Append `[P]` for palindrome results.

### Requirements

- Loop from 10 down to 1.
- Skip even multipliers.
- Manual palindrome check with loop.
- Mark palindrome rows with `[P]`.

### Example output

```text
11 x 9 = 99 [P]
11 x 7 = 77 [P]
11 x 5 = 55 [P]
11 x 3 = 33 [P]
11 x 1 = 11 [P]
```

---

## Q4. Email domain extractor with pattern display

- Level: Medium-Hard
- Topics: Strings, Pattern, Loops

Store 5 email addresses. For each:

1. extract username (before `@`) and domain (after `@`) using position-based functions only.
2. if username length is less than 4, skip.
3. print hollow diamond where rows = username length.

### Requirements

- Use `strpos()` and `substr()` only.
- No `explode()`, `split()`, or `str_split()`.
- Pattern height = `strlen(trim(username))`.
- Hollow diamond uses `*` only at row edges.

---

## Q5. Swap and sequence builder

- Level: Medium
- Topics: Swap, Even/Odd, Sequence

Store two numbers `A` and `B`, then swap them without a third variable.

After swapping, use new values as range start/end. Print numbers on one line separated by `-`, while:

- skipping multiples of 3,
- skipping every 4th even number,
- avoiding dash at start/end.

### Requirements

- Swap using arithmetic or XOR only.
- Collect valid numbers in array, then `implode("-")`.
- Track even counter separately.

### Example output

```text
2-4-5-7-8-10-11-13-14-16-17-19-20
```

---

## Q6. Next-Friday countdown calendar

- Level: Medium
- Topics: Date, Loops, Pattern

Print today's date as:

```text
Today is: Thursday, 14-August-2025
```

Then:

1. calculate days until next Friday,
2. always at least 1 day (if today is Friday, use 7),
3. print each day from today to next Friday,
4. print separator dashes where length = ISO weekday number,
5. mark current day with `[TODAY]`.

### Requirements

- Friday logic: if today is Friday, next Friday is 7 days away.
- Use `date("N")` for ISO weekday.
- Use `mktime()` or `strtotime()` in loop.
- Separator length must match ISO weekday number.

---

## Q7. Full pipeline - name to code to verify

- Level: Hard
- Topics: Strings, Palindrome, Multiplication, Date

Given a full name with extra spaces:

1. trim and uppercase it,
2. remove vowels (`A, E, I, O, U`),
3. count remaining characters,
4. if count is even, palindrome-check the count itself,
5. if count is odd, print odd-multiplier table (10 down to 1),
6. append days-until-Friday to last output line as `count-days`.

### Requirements

- Remove vowels via loop or `str_replace()`.
- Palindrome check on integer count (not the word).
- Odd multipliers only from 10 down to 1.
- Append Friday countdown to final line with no trailing dash.

### Example output

```text
Processed name: MHMD ZQLM
Character count: 8 (even)
8 is not a palindrome.
Days until Friday: 3
Result: 8-3
```

---

## Q8. Number grid with diagonal palindrome scan

- Level: Hard
- Topics: Loops, Palindrome, Pattern

Create 5x5 grid where `cell[row][col] = row * col`.

Then:

1. print aligned grid,
2. collect main diagonal values into one string,
3. palindrome-check that string without `strrev()`,
4. collect even numbers from grid without duplicates,
5. skip every 3rd even number,
6. print final even list with dashes.

### Requirements

- Rows/cols from 1 to 5.
- Use `printf()` or `str_pad()` for alignment.
- Diagonal: `[1][1]` to `[5][5]`.
- Deduplicate evens before applying skip rule.

### Example output

```text
1  2  3  4  5
2  4  6  8  10
...
Diagonal string: 14925 - not a palindrome
Even numbers: 2-4-8-10-16-20-24
```

---

## Q9. Email report with birthday cross-check

- Level: Hard
- Topics: Strings, Date, Loops

Use parallel arrays:

- 4 emails
- 4 birthdays (`"d-m"`)

For each pair:

1. extract username with `strpos()` + `substr()`,
2. palindrome-check username manually (no `strrev()`),
3. calculate days until birthday (including passed-date handling),
4. print formatted report line.

At end, print username with soonest birthday.

### Requirements

- Same index in both arrays = same person.
- Manual palindrome check.
- Proper birthday rollover to next year if needed.
- Find minimum days value and print summary.

### Example output

```text
madam@test.com | Username: madam [PALINDROME] | Birthday in 12 days
level@iug.edu  | Username: level [PALINDROME] | Birthday in 88 days
---
Soonest birthday: madam (12 days)
```

---

## Q10. Grand finale - complete PHP dashboard

- Level: Very Hard
- Topics: All Topics, Logic, Output

Build one formatted text dashboard that does all of the following:

1. print header with today's full date + days to next Friday.
2. process a name (trim, uppercase, remove vowels, count chars, palindrome-check count).
3. print multiplication table for `N` (odd multipliers only, 10 down to 1) and mark palindrome results.
4. print even numbers 0-50 skipping every 3rd even, dash-separated.
5. extract username from an email.
6. swap two numbers.
7. print hollow diamond with height = vowel-free char count, max 9.
8. print numbers 1-30 skipping multiples of 4, dash-separated.

### Requirements

- Separate each output section with visible divider/comment.
- No custom function definitions (inline solution only).
- Palindrome checks without `strrev()`.
- String splits using position-based logic (no `explode()`).

### Example output

```text
=== PHP DASHBOARD ===
Date: Saturday, 04-April-2026 | Days to Friday: 6
...
[Section 2] Name: MHMD | Count: 4 | Palindrome: NO
```

## Part 3 - AI Prompt Guide (Step by Step)

Use these prompts in this order while solving problems.

### Step 1 - Understand the problem first

- Explain to me in plain English what this PHP question is asking me to do: [paste the question].
- What PHP concepts and functions would I need to know to solve this problem? Do not write the code yet.
- Can you break this problem down into a numbered list of smaller steps?

### Step 2 - Learn specific PHP functions

- How does PHP's `strpos()` function work? Show me a simple example.
- What is the difference between `trim()` and `str_replace()` when removing spaces?
- How do I get weekday in PHP using `date()`? Which format characters should I use?
- How does PHP calculate days between two dates? Show me `mktime()` approach.

### Step 3 - Plan with pseudocode

- Here is my pseudocode: [paste]. Is my logic correct? What am I missing?
- I plan palindrome check by reversing manually with loop (no `strrev()`). Is that valid?
- My swap plan is `A=A+B, B=A-B, A=A-B`. Is that correct?

### Step 4 - Debug your own code

- Here is my PHP code: [paste]. It should print hollow diamond but prints filled one. What is wrong?
- My multiplication table still prints even multipliers. What did I do wrong?
- My output has extra dash at the end. How can I fix it without changing core logic?
- I am getting PHP error: [paste]. What does it mean and where should I look?

### Step 5 - Review and improve

- My code works. What can be cleaner or more efficient? Do not rewrite, just suggest improvements.
- Are there edge cases I might miss? Problem: [paste], code: [paste].
- Can you improve my comments to explain WHY, not only WHAT?
- What PHP best practices am I missing in this code?

### Step 6 - Test understanding

- Quiz me on this PHP code one question at a time: [paste code].
- I will explain this code line by line. Tell me what I missed: [paste explanation].
- What happens if [edge case]? Let me guess first: [guess]. Am I right?

## Final reminder

AI is a mirror, not a mind. It reflects the quality of your thinking.

## Deadline

Submission deadline mentioned in the assignment: Sunday, 12/4/2026.
