# Database and website testing

**Tested December 6, 2026** on the Jaden database branch based on `4ae88a5`. The database tests used PHP 8.4.27 with native PDO prepares and MariaDB 11.8.9. Page tests used PHP's local HTTP server. Guest interaction tests ran the site's JavaScript in jsdom with the HTML returned by that server.

| Check | Observed result |
|---|---|
| Fresh SQL import | Created 12 tables. All six topics, 13 resources, six checklists with 29 steps, and three quizzes with 15 questions and 60 choices matched the original PHP arrays, including IDs, ordering and explanations. |
| Account records | A hash survived a write/read and verified only the correct password. Case-insensitive duplicate email was rejected. The name O'Neil was preserved. |
| Bookmarks and account isolation | Two users saved resource 1. A repeated save kept one row. Removing it for one user preserved the other user's row. A missing resource ID was rejected. |
| Checklist transactions | Invalid item 99 left the previous ticks intact. Resetting one account left the other account's progress intact. |
| Quiz history | After attempts of 4/5 and 2/5, the query returned best 4, latest 2 and a valid timestamp. The second account had no result. The score constraint rejected 6/5. |
| Contact and deletion | A message with an empty subject round-tripped. Removing test accounts cascaded to bookmarks, progress and score history. |
| Public PHP pages | All eight main page entry points returned HTTP 200. All 31 distinct internal link destinations, including fragment identifiers, resolved. A backup search filtered to ransomware showed two results. An unmatched term showed none. |
| Form validation and CSRF | Registration, login and contact rejected missing tokens and invalid emails. Registration rejected mismatched passwords. Contact rejected a short message. |
| Guest UI | Saved and removed a bookmark, ticked a checklist item and completed a 5/5 quiz. A fresh dashboard document with the same browser storage showed all three counts and the correct score. |

Run the 16 database checks using the [import and verification instructions](../database/README.md). The tests exercise application queries and database constraints. Site-wide production authentication, access control, cross-device synchronization and visual layout still need their own verification.

## What currently blocks the signed-in demo

With valid form values on this branch, register and login display the upstream placeholder messages. Contact reports demo mode. Guest scores and progress still use local browser storage. The account database operations are ready for the route owners to call. The current quiz page grades in the browser. The session rotation, protected endpoints and server-side scoring in the route contract need an integrated run.

## Retest after the routes and forms are connected

1. In a test deployment, register two new accounts in separate browser profiles. Confirm each sees its own name. Try a duplicate email and a wrong password and verify that login status stays unchanged.
2. In account A, bookmark one resource twice, check two steps and take the same quiz twice with different scores. Open a fresh browser profile, sign in as A and confirm its dashboard restores all three kinds of data.
3. Sign in as B in the other profile. Confirm its dashboard starts empty. Save the same resource, then remove A's bookmark and reset A's checklist. Reload B and verify its bookmark remains.
4. On a local test server, check that a signed-out request for personal data returns 401 and a write without a valid CSRF token is rejected. After logging out, revisit a personal endpoint and confirm it again requires login.
5. Answer a quiz, check the displayed grade against the selected answers, and compare the two attempts with the stored rows. Submit the contact form with a unique test subject and verify exactly one row before showing it as delivered.
6. Have Cruz and Jose repeat the user flows at phone width and on the deployed URL before the group demonstration. Record the deployed commit and the results.

## Jaden's parts of the presentation

**Slide 5 — Database design.** Show how one resource can be bookmarked by two people. The resource text lives once in the resources table. A saved_resources row holds the user ID and resource ID. That pair is unique, so clicking save twice leaves one bookmark. Quiz attempts keep a history because the dashboard needs both the latest and best scores.

**Slide 7 — Testing.** Walk through the 4/5 then 2/5 example. The expected best is 4 and the latest is 2. In the database test, a second account had no scores. Point out which checks exercised the PHP pages and which exercised the database directly. Update the final slide after the signed-in deployment retest.

**Demo cue.** Open the resource library, select Ransomware and search for backup. Show the two results. Next show the database verification output for the bookmark and quiz-history checks. Once a signed-in deployment passes the retest above, use its dashboard for the same demonstration.
