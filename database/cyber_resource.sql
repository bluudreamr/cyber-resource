-- Cyber Resource, Group 5. Import once into an empty MySQL 8.0.16+ database.
-- All strings, including smart quotes in the sample lessons, are UTF-8.
SET NAMES utf8mb4;
SET SESSION default_storage_engine = InnoDB;

CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE topics (
    slug VARCHAR(64) PRIMARY KEY,
    code CHAR(2) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    summary TEXT NOT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE resources (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    topic VARCHAR(64) NOT NULL,
    title VARCHAR(255) NOT NULL,
    summary TEXT NOT NULL,
    body TEXT NOT NULL,
    url VARCHAR(2048) NOT NULL,
    source VARCHAR(150) NOT NULL,
    keywords TEXT NOT NULL,
    date_added DATE NOT NULL,
    FOREIGN KEY (topic) REFERENCES topics(slug)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE checklists (
    id VARCHAR(64) PRIMARY KEY,
    topic VARCHAR(64) NOT NULL,
    title VARCHAR(255) NOT NULL,
    display_order SMALLINT UNSIGNED NOT NULL UNIQUE,
    FOREIGN KEY (topic) REFERENCES topics(slug)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE checklist_items (
    checklist_id VARCHAR(64) NOT NULL,
    item_index SMALLINT UNSIGNED NOT NULL,
    item_text TEXT NOT NULL,
    PRIMARY KEY (checklist_id, item_index),
    FOREIGN KEY (checklist_id) REFERENCES checklists(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE quizzes (
    id VARCHAR(64) PRIMARY KEY,
    topic VARCHAR(64) NOT NULL,
    title VARCHAR(255) NOT NULL,
    display_order SMALLINT UNSIGNED NOT NULL UNIQUE,
    FOREIGN KEY (topic) REFERENCES topics(slug)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE quiz_questions (
    quiz_id VARCHAR(64) NOT NULL,
    question_index SMALLINT UNSIGNED NOT NULL,
    question_text TEXT NOT NULL,
    answer_index SMALLINT UNSIGNED NOT NULL,
    explanation TEXT NOT NULL,
    PRIMARY KEY (quiz_id, question_index),
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE quiz_choices (
    quiz_id VARCHAR(64) NOT NULL,
    question_index SMALLINT UNSIGNED NOT NULL,
    choice_index SMALLINT UNSIGNED NOT NULL,
    choice_text TEXT NOT NULL,
    PRIMARY KEY (quiz_id, question_index, choice_index),
    FOREIGN KEY (quiz_id, question_index) REFERENCES quiz_questions(quiz_id, question_index) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE saved_resources (
    user_id INT UNSIGNED NOT NULL,
    resource_id INT UNSIGNED NOT NULL,
    saved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, resource_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (resource_id) REFERENCES resources(id) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE checklist_progress (
    user_id INT UNSIGNED NOT NULL,
    checklist_id VARCHAR(64) NOT NULL,
    item_index SMALLINT UNSIGNED NOT NULL,
    completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, checklist_id, item_index),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (checklist_id, item_index) REFERENCES checklist_items(checklist_id, item_index) ON DELETE CASCADE
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE quiz_results (
    result_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    quiz_id VARCHAR(64) NOT NULL,
    score SMALLINT UNSIGNED NOT NULL,
    total SMALLINT UNSIGNED NOT NULL,
    taken_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (total > 0 AND score <= total),
    INDEX (user_id, quiz_id, result_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (quiz_id) REFERENCES quizzes(id)
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    subject VARCHAR(150) NOT NULL DEFAULT '',
    message VARCHAR(2000) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Stable identifiers and zero-based indices match the existing pages and saved guest data.
START TRANSACTION;

INSERT INTO topics (slug, name, code, summary) VALUES
    ('phishing', 'Phishing', '01', 'Fake emails, texts and sites that try to steal passwords or money.'),
    ('ransomware', 'Ransomware', '02', 'Malware that locks your files and demands payment to unlock them.'),
    ('malware', 'Malware', '03', 'Viruses, spyware and other software built to harm your device.'),
    ('social-engineering', 'Social Engineering', '04', 'Tricks that manipulate people instead of hacking computers.'),
    ('data-privacy', 'Data Privacy', '05', 'Controlling what personal information you share and who sees it.'),
    ('passwords', 'Passwords & Accounts', '06', 'Strong passwords, password managers and multifactor authentication.');

INSERT INTO resources (id, topic, title, summary, body, url, source, keywords, date_added) VALUES
    (1, 'phishing', 'How to recognize a phishing email', 'Phishing messages pretend to be from a company you trust so you will click a link or share information.', 'Warning signs include urgent language ("your account will be closed"), a sender address that does not match the company, unexpected attachments, and links whose real address is different from the text. When in doubt, do not click: open the company website or app yourself and check your account there.', 'https://consumer.ftc.gov/articles/how-recognize-avoid-phishing-scams', 'Federal Trade Commission', 'email scam link fake bank login', '2026-12-04'),
    (2, 'phishing', 'Scam text messages (smishing)', 'Phishing also arrives by text, often as a fake delivery notice, prize, or bank alert.', 'Scam texts usually include a short link and a reason to act fast. Do not reply, even with STOP, and do not tap the link. Forward the message to 7726 (SPAM) to report it to your carrier, then delete it.', 'https://consumer.ftc.gov/articles/how-recognize-and-report-spam-text-messages', 'Federal Trade Commission', 'sms text message delivery package phone', '2026-12-04'),
    (3, 'phishing', 'Recognize and report phishing', 'Reporting phishing helps protect other people from the same scam.', 'Most email services have a "Report phishing" or "Report spam" button. At school or work, report suspicious messages to the IT department. If you already clicked a link or entered a password, change that password right away and turn on multifactor authentication.', 'https://www.cisa.gov/secure-our-world/recognize-and-report-phishing', 'CISA', 'report spam clicked link what to do', '2026-12-04'),
    (4, 'ransomware', 'Ransomware basics', 'Ransomware encrypts files and demands a ransom, often in cryptocurrency, to restore them.', 'Ransomware usually gets in through phishing emails, unpatched software, or weak passwords. The best protection is regular backups kept offline or in the cloud, up-to-date software, and caution with links and attachments. Paying the ransom does not guarantee your files come back.', 'https://www.cisa.gov/stopransomware', 'CISA #StopRansomware', 'encrypt files ransom bitcoin backup', '2026-12-04'),
    (5, 'ransomware', 'What to do after a ransomware attack', 'Disconnect the device, do not pay right away, and report the attack.', 'Unplug the affected device from the network and Wi-Fi to stop the spread. Take photos of the ransom message, then report the incident to the FBI Internet Crime Complaint Center (IC3). Restore from a clean backup once the device has been wiped or checked by a professional.', 'https://www.ic3.gov', 'FBI IC3', 'report attack recover restore fbi', '2026-12-04'),
    (6, 'malware', 'Malware: how to protect, detect and remove it', 'Malware can slow your device, show pop-ups, or quietly steal information.', 'Signs of malware include sudden slowness, new toolbars or pop-ups, crashes, and unexpected changes to your home page. Run your built-in security software (such as Windows Security or XProtect on Mac), remove apps you do not recognize, and only install software from official app stores or vendor sites.', 'https://consumer.ftc.gov/articles/malware-how-protect-against-detect-and-remove-it', 'Federal Trade Commission', 'virus spyware antivirus popups slow computer', '2026-12-04'),
    (7, 'malware', 'Keep your software updated', 'Updates fix security holes that attackers use to install malware.', 'Turn on automatic updates for your operating system, browser, and apps. Updates often patch vulnerabilities that are already being exploited, so installing them quickly is one of the simplest ways to stay safe.', 'https://www.cisa.gov/secure-our-world/update-software', 'CISA', 'update patch automatic operating system', '2026-12-04'),
    (8, 'social-engineering', 'Avoiding social engineering attacks', 'Attackers impersonate people you trust to get you to break normal security rules.', 'Social engineering relies on trust, fear, or urgency. A caller might claim to be from IT support, a bank, or a family member in trouble. Verify requests through a separate channel you already know, and never share passwords or one-time codes with anyone.', 'https://www.cisa.gov/news-events/news/avoiding-social-engineering-and-phishing-attacks', 'CISA', 'impersonation pretexting phone call manipulation', '2026-12-04'),
    (9, 'social-engineering', 'Tech support scams', 'Scammers pose as tech support and claim your computer has a virus.', 'Real tech companies will not call you out of the blue or show pop-ups with a phone number to call. Never give remote access to your computer or pay with gift cards. Close the browser window and run your own security scan instead.', 'https://consumer.ftc.gov/articles/how-spot-avoid-and-report-tech-support-scams', 'Federal Trade Commission', 'popup phone call remote access gift card', '2026-12-04'),
    (10, 'data-privacy', 'Protecting your identity online', 'Limit the personal details you share and watch for signs of identity theft.', 'Share only what is necessary on forms and social media, review app permissions, and check privacy settings regularly. If you think your information was stolen, IdentityTheft.gov walks you through a recovery plan.', 'https://consumer.ftc.gov/identity-theft-online-security', 'Federal Trade Commission', 'identity theft personal information social media settings', '2026-12-04'),
    (11, 'data-privacy', 'Secure Our World: four easy steps', 'CISA''s family-friendly guide covers the basics everyone should do.', 'The four steps are: use strong passwords and a password manager, turn on multifactor authentication, recognize and report phishing, and update software. Together they block most common attacks against home users.', 'https://www.cisa.gov/secure-our-world', 'CISA', 'family basics kids parents guide', '2026-12-04'),
    (12, 'passwords', 'Use strong passwords', 'Long, unique passwords for every account are the foundation of online safety.', 'A strong password is at least 16 characters, random, and unique to one account. A passphrase of several unrelated words works well. A password manager can create and remember them for you, so you only need to remember one.', 'https://www.cisa.gov/secure-our-world/use-strong-passwords', 'CISA', 'password manager passphrase unique', '2026-12-04'),
    (13, 'passwords', 'Turn on multifactor authentication (MFA)', 'MFA adds a second step, so a stolen password alone is not enough.', 'Turn on MFA for email, banking, school, and social media accounts. Authenticator apps and security keys are stronger than text-message codes. Never share an MFA code with someone who contacts you asking for it.', 'https://www.cisa.gov/secure-our-world/turn-mfa', 'CISA', 'two factor 2fa authenticator code', '2026-12-04');

INSERT INTO checklists (id, topic, title, display_order) VALUES
    ('phishing', 'phishing', 'Stop phishing', 0),
    ('ransomware', 'ransomware', 'Prepare for ransomware', 1),
    ('malware', 'malware', 'Keep devices malware-free', 2),
    ('social-engineering', 'social-engineering', 'Outsmart social engineering', 3),
    ('data-privacy', 'data-privacy', 'Protect your privacy', 4),
    ('passwords', 'passwords', 'Lock down your accounts', 5);

INSERT INTO quizzes (id, topic, title, display_order) VALUES
    ('phishing-basics', 'phishing', 'Phishing Basics', 0),
    ('ransomware-malware', 'ransomware', 'Ransomware & Malware', 1),
    ('passwords-privacy', 'passwords', 'Passwords & Privacy', 2);

INSERT INTO checklist_items (checklist_id, item_index, item_text) VALUES
    ('phishing', 0, 'Check the sender''s full email address, not just the display name.'),
    ('phishing', 1, 'Hover over (or long-press) links to preview the real web address before opening.'),
    ('phishing', 2, 'Go to websites by typing the address or using a bookmark instead of clicking email links.'),
    ('phishing', 3, 'Be suspicious of urgent requests for passwords, payments, or gift cards.'),
    ('phishing', 4, 'Use the "Report phishing" button in your email app.'),
    ('ransomware', 0, 'Back up important files to the cloud or an external drive.'),
    ('ransomware', 1, 'Keep at least one backup disconnected from your computer.'),
    ('ransomware', 2, 'Test restoring one file from your backup.'),
    ('ransomware', 3, 'Turn on automatic updates for your operating system.'),
    ('ransomware', 4, 'Know how to disconnect from Wi-Fi quickly if something looks wrong.'),
    ('malware', 0, 'Make sure built-in antivirus or security software is turned on.'),
    ('malware', 1, 'Only install apps from official app stores or the developer''s website.'),
    ('malware', 2, 'Remove apps and browser extensions you no longer use.'),
    ('malware', 3, 'Turn on automatic updates for your browser and apps.'),
    ('malware', 4, 'Avoid plugging in unknown USB drives.'),
    ('social-engineering', 0, 'Never share passwords or one-time codes, even with "support" staff.'),
    ('social-engineering', 1, 'Verify unusual requests by calling back on a number you already know.'),
    ('social-engineering', 2, 'Agree on a family code word for emergency calls.'),
    ('social-engineering', 3, 'Ignore pop-ups that tell you to call a phone number.'),
    ('data-privacy', 0, 'Review privacy settings on each social media account.'),
    ('data-privacy', 1, 'Turn off location sharing for apps that do not need it.'),
    ('data-privacy', 2, 'Remove personal details like your birthday or school from public profiles.'),
    ('data-privacy', 3, 'Think before posting photos that show your address or daily routine.'),
    ('data-privacy', 4, 'Freeze your credit (adults) or check that a child''s credit file does not exist.'),
    ('passwords', 0, 'Install a reputable password manager.'),
    ('passwords', 1, 'Create a unique password of 16+ characters for your email account.'),
    ('passwords', 2, 'Turn on multifactor authentication for email, banking, and school accounts.'),
    ('passwords', 3, 'Save your account recovery codes somewhere safe.'),
    ('passwords', 4, 'Change any password you have reused on more than one site.');

INSERT INTO quiz_questions (quiz_id, question_index, question_text, answer_index, explanation) VALUES
    ('phishing-basics', 0, 'An email says your account will be closed in 24 hours unless you click a link. What is the safest move?', 2, 'Urgency is a common phishing trick. Checking through the official site or app avoids the fake link.'),
    ('phishing-basics', 1, 'Which sender address is most suspicious for a message from "PayPal"?', 1, 'Look-alike domains (paypa1 with a number one) are a classic phishing sign.'),
    ('phishing-basics', 2, 'A text says a package could not be delivered and includes a short link. What should you do?', 2, '7726 (SPAM) reports scam texts to your carrier. Replying confirms your number is active.'),
    ('phishing-basics', 3, 'You already typed your password into a phishing site. What first?', 0, 'Changing the password right away locks the attacker out; MFA adds a second barrier.'),
    ('phishing-basics', 4, 'Phishing can arrive through…', 2, 'Attackers use any channel that reaches you: email, SMS, voice calls, DMs and ads.'),
    ('ransomware-malware', 0, 'What does ransomware do?', 1, 'Ransomware holds your files hostage until a ransom is paid.'),
    ('ransomware-malware', 1, 'What is the best protection against losing files to ransomware?', 1, 'A clean, separate backup lets you restore files without paying.'),
    ('ransomware-malware', 2, 'Why do software updates matter?', 1, 'Many updates patch vulnerabilities that are already being used in attacks.'),
    ('ransomware-malware', 3, 'Your screen shows a ransom note. What should you do first?', 1, 'Disconnecting stops ransomware from spreading to other devices on the network.'),
    ('ransomware-malware', 4, 'Which is the safest place to download apps?', 1, 'Official sources check apps for malware; random links often bundle it.'),
    ('passwords-privacy', 0, 'Which password is strongest?', 2, 'Long passphrases of random words are both strong and easy to remember.'),
    ('passwords-privacy', 1, 'What does multifactor authentication (MFA) do?', 1, 'MFA means a stolen password alone is not enough to get into your account.'),
    ('passwords-privacy', 2, 'Someone calling from "IT support" asks for your MFA code. You should…', 2, 'Legitimate staff never need your one-time codes. This is social engineering.'),
    ('passwords-privacy', 3, 'Reusing one password on many sites is risky because…', 1, 'Attackers try leaked passwords on other sites (credential stuffing).'),
    ('passwords-privacy', 4, 'Which detail is safest to leave OFF a public social media profile?', 1, 'Address and birthday are used for identity theft and account recovery attacks.');

INSERT INTO quiz_choices (quiz_id, question_index, choice_index, choice_text) VALUES
    ('phishing-basics', 0, 0, 'Click the link quickly'),
    ('phishing-basics', 0, 1, 'Reply asking if it is real'),
    ('phishing-basics', 0, 2, 'Open the company''s website or app yourself to check'),
    ('phishing-basics', 0, 3, 'Forward it to friends'),
    ('phishing-basics', 1, 0, 'service@paypal.com'),
    ('phishing-basics', 1, 1, 'paypal-support@secure-paypa1-login.net'),
    ('phishing-basics', 1, 2, 'no-reply@paypal.com'),
    ('phishing-basics', 1, 3, 'All are equally safe'),
    ('phishing-basics', 2, 0, 'Tap the link to reschedule'),
    ('phishing-basics', 2, 1, 'Reply STOP'),
    ('phishing-basics', 2, 2, 'Forward it to 7726 and delete it'),
    ('phishing-basics', 2, 3, 'Call the number in the text'),
    ('phishing-basics', 3, 0, 'Change that password and turn on MFA'),
    ('phishing-basics', 3, 1, 'Wait and see'),
    ('phishing-basics', 3, 2, 'Delete the email'),
    ('phishing-basics', 3, 3, 'Restart your computer'),
    ('phishing-basics', 4, 0, 'Email only'),
    ('phishing-basics', 4, 1, 'Email and text only'),
    ('phishing-basics', 4, 2, 'Email, texts, phone calls, social media and more'),
    ('phishing-basics', 4, 3, 'Only on computers'),
    ('ransomware-malware', 0, 0, 'Speeds up your computer'),
    ('ransomware-malware', 0, 1, 'Locks or encrypts your files and demands payment'),
    ('ransomware-malware', 0, 2, 'Deletes spam email'),
    ('ransomware-malware', 0, 3, 'Blocks pop-ups'),
    ('ransomware-malware', 1, 0, 'Paying quickly'),
    ('ransomware-malware', 1, 1, 'Regular backups, with one kept offline'),
    ('ransomware-malware', 1, 2, 'Turning off the computer each night'),
    ('ransomware-malware', 1, 3, 'Using a longer screen saver'),
    ('ransomware-malware', 2, 0, 'They only add new emojis'),
    ('ransomware-malware', 2, 1, 'They fix security holes attackers exploit'),
    ('ransomware-malware', 2, 2, 'They slow down malware scans'),
    ('ransomware-malware', 2, 3, 'They are optional for phones'),
    ('ransomware-malware', 3, 0, 'Pay the ransom'),
    ('ransomware-malware', 3, 1, 'Disconnect the device from the network'),
    ('ransomware-malware', 3, 2, 'Email the attacker'),
    ('ransomware-malware', 3, 3, 'Ignore it'),
    ('ransomware-malware', 4, 0, 'Links in pop-up ads'),
    ('ransomware-malware', 4, 1, 'Official app stores or the developer''s website'),
    ('ransomware-malware', 4, 2, 'File-sharing sites'),
    ('ransomware-malware', 4, 3, 'A link from a stranger'),
    ('passwords-privacy', 0, 0, 'Password123!'),
    ('passwords-privacy', 0, 1, 'Fluffy2010'),
    ('passwords-privacy', 0, 2, 'correct-violet-lantern-orbit'),
    ('passwords-privacy', 0, 3, 'qwerty'),
    ('passwords-privacy', 1, 0, 'Makes passwords shorter'),
    ('passwords-privacy', 1, 1, 'Requires a second proof, like a code or key, to sign in'),
    ('passwords-privacy', 1, 2, 'Shares your password with family'),
    ('passwords-privacy', 1, 3, 'Deletes old accounts'),
    ('passwords-privacy', 2, 0, 'Read it to them'),
    ('passwords-privacy', 2, 1, 'Text it instead'),
    ('passwords-privacy', 2, 2, 'Refuse and report the call'),
    ('passwords-privacy', 2, 3, 'Give them half'),
    ('passwords-privacy', 3, 0, 'It is hard to type'),
    ('passwords-privacy', 3, 1, 'One breach unlocks all those accounts'),
    ('passwords-privacy', 3, 2, 'Websites do not allow it'),
    ('passwords-privacy', 3, 3, 'It expires faster'),
    ('passwords-privacy', 4, 0, 'Favorite band'),
    ('passwords-privacy', 4, 1, 'Home address and full birthday'),
    ('passwords-privacy', 4, 2, 'A profile color'),
    ('passwords-privacy', 4, 3, 'Your favorite movie');

COMMIT;
