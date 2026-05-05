# AI Usage

This document explains how I used AI (Claude) while building this project, what worked well, and where I had to step in and fix things.

## What tool I used

I used **Claude (Anthropic)** through chat. No other AI tools were used.

## How much AI helped

AI was used for a **small part** of the project — roughly 10 to 20 percent. Most of the work — the database design, the main code, the question types, the pages, and the tests — I built myself. I used AI mainly as a second opinion: to talk through a few tricky decisions, to help write boilerplate code I'd already planned out, and to spot a few bugs I missed during review.

The sections below cover the specific places where AI played a role.

---

## Conversation 1 — A second opinion on storing answers

**What I asked:**
"The five question types collect very different kinds of answers (one choice, many choices, a number, some text). I'm thinking of using one shared table with a flexible column. Does that sound reasonable, or am I missing something?"

**What Claude said:**
It agreed with the shared-table approach and pointed out the trade-off: it's flexible, but it puts more responsibility on the code to handle each shape correctly. It suggested making each question type responsible for its own answer format.

**What I did:** Went with my original plan, with that small refinement. The display logic I kept separate, in its own helper, because showing an answer is a different job from storing one.

---

## Conversation 2 — Sanity check on multiple-choice scoring

**What I asked:**
"For multiple-choice questions, I'm planning to use all-or-nothing scoring — full marks only if the student picks exactly the right options. The assignment doesn't say either way. Sound fair?"

**What Claude said:**
Yes — it's predictable and doesn't need extra setup. Partial credit can always be added later if needed.

**What I did:** Stuck with my plan. Wrote a test to lock in the behavior.

---

## Conversation 3 — Help writing the shared option form

**What I asked:**
"Three of my question types use almost the same form to add options. I want to share one form across all three, controlled by a few settings. Can you help me write the shared template?"

**What Claude said:**
Drafted a first version of the shared form with the settings I described.

**What I did:** Took the draft, adjusted the styling to match the rest of my pages, and plugged it in. Each question type's form is now one line that includes the shared one.

---

## Mistake 1 — A bug Claude spotted in my code

While reviewing my scoring code, I asked Claude to look for edge cases. It pointed out that if a student left a question completely blank, my code would crash because it assumed every question had an answer.

**Fix:** I added a simple check — if there's no answer, score it as zero. Good catch.

---

## Mistake 2 — A bug I caught in Claude's code

For one of the helper functions, I asked Claude to draft it. The first version saved a small piece of information after looking it up once, to make later use faster.

**Why this was wrong:** It caused problems in some edge cases — for example, when the question wasn't fully loaded yet, the saved value could be wrong.

**Fix:** I removed the saving step. Looking up the value fresh each time is cheap, and it avoids the bugs.

---

## Conversation 4 — Help writing test cases

**What I asked:**
"I've written most of my tests, but I want to make sure I haven't missed obvious cases. Can you suggest a few more for the scoring logic?"

**What Claude said:**
Suggested adding a test for empty submissions (should score 0%) and one for fully correct submissions (should score 100%). Both cases I hadn't explicitly covered.

**What I did:** Added the two extra tests. They passed first try, which gave me confidence the rest of the scoring was correct.

---

## Other small things AI helped with

- Drafted a few short code comments explaining tricky parts of the logic. I read each one and rewrote any that felt vague or inaccurate.
- Helped me find a cleaner way to handle different YouTube link formats (full link, short link, shorts link), with a safe fallback if it can't recognize the link.

---

## Closing note

Most of the design choices and code in this project are my own. AI was a useful tool for a few specific moments — getting a second opinion, drafting boilerplate, and catching bugs in review — but it was a helper, not the author.