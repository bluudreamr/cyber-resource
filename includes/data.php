<?php
/**
 * SAMPLE CONTENT for the front end.
 *
 * These functions return the same shape of data the MySQL tables will hold
 * (topics, resources, checklists, quizzes). When the database is ready, the
 * back-end team can replace the body of each function with a query and every
 * page keeps working unchanged. Field names match docs/ROUTES.md.
 */
declare(strict_types=1);

function get_topics(): array
{
    return [
        ['slug' => 'phishing',           'name' => 'Phishing',            'code' => '01', 'summary' => 'Fake emails, texts and sites that try to steal passwords or money.'],
        ['slug' => 'ransomware',         'name' => 'Ransomware',          'code' => '02', 'summary' => 'Malware that locks your files and demands payment to unlock them.'],
        ['slug' => 'malware',            'name' => 'Malware',             'code' => '03', 'summary' => 'Viruses, spyware and other software built to harm your device.'],
        ['slug' => 'social-engineering', 'name' => 'Social Engineering',  'code' => '04', 'summary' => 'Tricks that manipulate people instead of hacking computers.'],
        ['slug' => 'data-privacy',       'name' => 'Data Privacy',        'code' => '05', 'summary' => 'Controlling what personal information you share and who sees it.'],
        ['slug' => 'passwords',          'name' => 'Passwords & Accounts', 'code' => '06', 'summary' => 'Strong passwords, password managers and multifactor authentication.'],
    ];
}

/** Topic lookup by slug. */
function topic_by_slug(string $slug): ?array
{
    foreach (get_topics() as $topic) {
        if ($topic['slug'] === $slug) {
            return $topic;
        }
    }
    return null;
}

function get_library_resources(): array
{
    return [
        [
            'id' => 1, 'topic' => 'phishing', 'title' => 'How to recognize a phishing email',
            'summary' => 'Phishing messages pretend to be from a company you trust so you will click a link or share information.',
            'body' => 'Warning signs include urgent language ("your account will be closed"), a sender address that does not match the company, unexpected attachments, and links whose real address is different from the text. When in doubt, do not click: open the company website or app yourself and check your account there.',
            'url' => 'https://consumer.ftc.gov/articles/how-recognize-avoid-phishing-scams', 'source' => 'Federal Trade Commission',
            'keywords' => 'email scam link fake bank login', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 2, 'topic' => 'phishing', 'title' => 'Scam text messages (smishing)',
            'summary' => 'Phishing also arrives by text, often as a fake delivery notice, prize, or bank alert.',
            'body' => 'Scam texts usually include a short link and a reason to act fast. Do not reply, even with STOP, and do not tap the link. Forward the message to 7726 (SPAM) to report it to your carrier, then delete it.',
            'url' => 'https://consumer.ftc.gov/articles/how-recognize-and-report-spam-text-messages', 'source' => 'Federal Trade Commission',
            'keywords' => 'sms text message delivery package phone', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 3, 'topic' => 'phishing', 'title' => 'Recognize and report phishing',
            'summary' => 'Reporting phishing helps protect other people from the same scam.',
            'body' => 'Most email services have a "Report phishing" or "Report spam" button. At school or work, report suspicious messages to the IT department. If you already clicked a link or entered a password, change that password right away and turn on multifactor authentication.',
            'url' => 'https://www.cisa.gov/secure-our-world/recognize-and-report-phishing', 'source' => 'CISA',
            'keywords' => 'report spam clicked link what to do', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 4, 'topic' => 'ransomware', 'title' => 'Ransomware basics',
            'summary' => 'Ransomware encrypts files and demands a ransom, often in cryptocurrency, to restore them.',
            'body' => 'Ransomware usually gets in through phishing emails, unpatched software, or weak passwords. The best protection is regular backups kept offline or in the cloud, up-to-date software, and caution with links and attachments. Paying the ransom does not guarantee your files come back.',
            'url' => 'https://www.cisa.gov/stopransomware', 'source' => 'CISA #StopRansomware',
            'keywords' => 'encrypt files ransom bitcoin backup', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 5, 'topic' => 'ransomware', 'title' => 'What to do after a ransomware attack',
            'summary' => 'Disconnect the device, do not pay right away, and report the attack.',
            'body' => 'Unplug the affected device from the network and Wi-Fi to stop the spread. Take photos of the ransom message, then report the incident to the FBI Internet Crime Complaint Center (IC3). Restore from a clean backup once the device has been wiped or checked by a professional.',
            'url' => 'https://www.ic3.gov', 'source' => 'FBI IC3',
            'keywords' => 'report attack recover restore fbi', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 6, 'topic' => 'malware', 'title' => 'Malware: how to protect, detect and remove it',
            'summary' => 'Malware can slow your device, show pop-ups, or quietly steal information.',
            'body' => 'Signs of malware include sudden slowness, new toolbars or pop-ups, crashes, and unexpected changes to your home page. Run your built-in security software (such as Windows Security or XProtect on Mac), remove apps you do not recognize, and only install software from official app stores or vendor sites.',
            'url' => 'https://consumer.ftc.gov/articles/malware-how-protect-against-detect-and-remove-it', 'source' => 'Federal Trade Commission',
            'keywords' => 'virus spyware antivirus popups slow computer', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 7, 'topic' => 'malware', 'title' => 'Keep your software updated',
            'summary' => 'Updates fix security holes that attackers use to install malware.',
            'body' => 'Turn on automatic updates for your operating system, browser, and apps. Updates often patch vulnerabilities that are already being exploited, so installing them quickly is one of the simplest ways to stay safe.',
            'url' => 'https://www.cisa.gov/secure-our-world/update-software', 'source' => 'CISA',
            'keywords' => 'update patch automatic operating system', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 8, 'topic' => 'social-engineering', 'title' => 'Avoiding social engineering attacks',
            'summary' => 'Attackers impersonate people you trust to get you to break normal security rules.',
            'body' => 'Social engineering relies on trust, fear, or urgency. A caller might claim to be from IT support, a bank, or a family member in trouble. Verify requests through a separate channel you already know, and never share passwords or one-time codes with anyone.',
            'url' => 'https://www.cisa.gov/news-events/news/avoiding-social-engineering-and-phishing-attacks', 'source' => 'CISA',
            'keywords' => 'impersonation pretexting phone call manipulation', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 9, 'topic' => 'social-engineering', 'title' => 'Tech support scams',
            'summary' => 'Scammers pose as tech support and claim your computer has a virus.',
            'body' => 'Real tech companies will not call you out of the blue or show pop-ups with a phone number to call. Never give remote access to your computer or pay with gift cards. Close the browser window and run your own security scan instead.',
            'url' => 'https://consumer.ftc.gov/articles/how-spot-avoid-and-report-tech-support-scams', 'source' => 'Federal Trade Commission',
            'keywords' => 'popup phone call remote access gift card', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 10, 'topic' => 'data-privacy', 'title' => 'Protecting your identity online',
            'summary' => 'Limit the personal details you share and watch for signs of identity theft.',
            'body' => 'Share only what is necessary on forms and social media, review app permissions, and check privacy settings regularly. If you think your information was stolen, IdentityTheft.gov walks you through a recovery plan.',
            'url' => 'https://consumer.ftc.gov/identity-theft-online-security', 'source' => 'Federal Trade Commission',
            'keywords' => 'identity theft personal information social media settings', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 11, 'topic' => 'data-privacy', 'title' => 'Secure Our World: four easy steps',
            'summary' => 'CISA\'s family-friendly guide covers the basics everyone should do.',
            'body' => 'The four steps are: use strong passwords and a password manager, turn on multifactor authentication, recognize and report phishing, and update software. Together they block most common attacks against home users.',
            'url' => 'https://www.cisa.gov/secure-our-world', 'source' => 'CISA',
            'keywords' => 'family basics kids parents guide', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 12, 'topic' => 'passwords', 'title' => 'Use strong passwords',
            'summary' => 'Long, unique passwords for every account are the foundation of online safety.',
            'body' => 'A strong password is at least 16 characters, random, and unique to one account. A passphrase of several unrelated words works well. A password manager can create and remember them for you, so you only need to remember one.',
            'url' => 'https://www.cisa.gov/secure-our-world/use-strong-passwords', 'source' => 'CISA',
            'keywords' => 'password manager passphrase unique', 'date_added' => '2026-12-04',
        ],
        [
            'id' => 13, 'topic' => 'passwords', 'title' => 'Turn on multifactor authentication (MFA)',
            'summary' => 'MFA adds a second step, so a stolen password alone is not enough.',
            'body' => 'Turn on MFA for email, banking, school, and social media accounts. Authenticator apps and security keys are stronger than text-message codes. Never share an MFA code with someone who contacts you asking for it.',
            'url' => 'https://www.cisa.gov/secure-our-world/turn-mfa', 'source' => 'CISA',
            'keywords' => 'two factor 2fa authenticator code', 'date_added' => '2026-12-04',
        ],
    ];
}

function get_checklists(): array
{
    return [
        ['id' => 'phishing', 'topic' => 'phishing', 'title' => 'Stop phishing', 'items' => [
            'Check the sender\'s full email address, not just the display name.',
            'Hover over (or long-press) links to preview the real web address before opening.',
            'Go to websites by typing the address or using a bookmark instead of clicking email links.',
            'Be suspicious of urgent requests for passwords, payments, or gift cards.',
            'Use the "Report phishing" button in your email app.',
        ]],
        ['id' => 'ransomware', 'topic' => 'ransomware', 'title' => 'Prepare for ransomware', 'items' => [
            'Back up important files to the cloud or an external drive.',
            'Keep at least one backup disconnected from your computer.',
            'Test restoring one file from your backup.',
            'Turn on automatic updates for your operating system.',
            'Know how to disconnect from Wi-Fi quickly if something looks wrong.',
        ]],
        ['id' => 'malware', 'topic' => 'malware', 'title' => 'Keep devices malware-free', 'items' => [
            'Make sure built-in antivirus or security software is turned on.',
            'Only install apps from official app stores or the developer\'s website.',
            'Remove apps and browser extensions you no longer use.',
            'Turn on automatic updates for your browser and apps.',
            'Avoid plugging in unknown USB drives.',
        ]],
        ['id' => 'social-engineering', 'topic' => 'social-engineering', 'title' => 'Outsmart social engineering', 'items' => [
            'Never share passwords or one-time codes, even with "support" staff.',
            'Verify unusual requests by calling back on a number you already know.',
            'Agree on a family code word for emergency calls.',
            'Ignore pop-ups that tell you to call a phone number.',
        ]],
        ['id' => 'data-privacy', 'topic' => 'data-privacy', 'title' => 'Protect your privacy', 'items' => [
            'Review privacy settings on each social media account.',
            'Turn off location sharing for apps that do not need it.',
            'Remove personal details like your birthday or school from public profiles.',
            'Think before posting photos that show your address or daily routine.',
            'Freeze your credit (adults) or check that a child\'s credit file does not exist.',
        ]],
        ['id' => 'passwords', 'topic' => 'passwords', 'title' => 'Lock down your accounts', 'items' => [
            'Install a reputable password manager.',
            'Create a unique password of 16+ characters for your email account.',
            'Turn on multifactor authentication for email, banking, and school accounts.',
            'Save your account recovery codes somewhere safe.',
            'Change any password you have reused on more than one site.',
        ]],
    ];
}

/**
 * Quizzes. Each question has choices and the index of the correct answer.
 * NOTE: the answer key is sent to the browser for the MVP. Once the back end
 * exists, grade on the server (see POST /api/quiz-results.php in docs/ROUTES.md).
 */
function get_quizzes(): array
{
    return [
        ['id' => 'phishing-basics', 'topic' => 'phishing', 'title' => 'Phishing Basics', 'questions' => [
            ['q' => 'An email says your account will be closed in 24 hours unless you click a link. What is the safest move?',
             'choices' => ['Click the link quickly', 'Reply asking if it is real', 'Open the company\'s website or app yourself to check', 'Forward it to friends'],
             'answer' => 2, 'explain' => 'Urgency is a common phishing trick. Checking through the official site or app avoids the fake link.'],
            ['q' => 'Which sender address is most suspicious for a message from "PayPal"?',
             'choices' => ['service@paypal.com', 'paypal-support@secure-paypa1-login.net', 'no-reply@paypal.com', 'All are equally safe'],
             'answer' => 1, 'explain' => 'Look-alike domains (paypa1 with a number one) are a classic phishing sign.'],
            ['q' => 'A text says a package could not be delivered and includes a short link. What should you do?',
             'choices' => ['Tap the link to reschedule', 'Reply STOP', 'Forward it to 7726 and delete it', 'Call the number in the text'],
             'answer' => 2, 'explain' => '7726 (SPAM) reports scam texts to your carrier. Replying confirms your number is active.'],
            ['q' => 'You already typed your password into a phishing site. What first?',
             'choices' => ['Change that password and turn on MFA', 'Wait and see', 'Delete the email', 'Restart your computer'],
             'answer' => 0, 'explain' => 'Changing the password right away locks the attacker out; MFA adds a second barrier.'],
            ['q' => 'Phishing can arrive through…',
             'choices' => ['Email only', 'Email and text only', 'Email, texts, phone calls, social media and more', 'Only on computers'],
             'answer' => 2, 'explain' => 'Attackers use any channel that reaches you: email, SMS, voice calls, DMs and ads.'],
        ]],
        ['id' => 'ransomware-malware', 'topic' => 'ransomware', 'title' => 'Ransomware & Malware', 'questions' => [
            ['q' => 'What does ransomware do?',
             'choices' => ['Speeds up your computer', 'Locks or encrypts your files and demands payment', 'Deletes spam email', 'Blocks pop-ups'],
             'answer' => 1, 'explain' => 'Ransomware holds your files hostage until a ransom is paid.'],
            ['q' => 'What is the best protection against losing files to ransomware?',
             'choices' => ['Paying quickly', 'Regular backups, with one kept offline', 'Turning off the computer each night', 'Using a longer screen saver'],
             'answer' => 1, 'explain' => 'A clean, separate backup lets you restore files without paying.'],
            ['q' => 'Why do software updates matter?',
             'choices' => ['They only add new emojis', 'They fix security holes attackers exploit', 'They slow down malware scans', 'They are optional for phones'],
             'answer' => 1, 'explain' => 'Many updates patch vulnerabilities that are already being used in attacks.'],
            ['q' => 'Your screen shows a ransom note. What should you do first?',
             'choices' => ['Pay the ransom', 'Disconnect the device from the network', 'Email the attacker', 'Ignore it'],
             'answer' => 1, 'explain' => 'Disconnecting stops ransomware from spreading to other devices on the network.'],
            ['q' => 'Which is the safest place to download apps?',
             'choices' => ['Links in pop-up ads', 'Official app stores or the developer\'s website', 'File-sharing sites', 'A link from a stranger'],
             'answer' => 1, 'explain' => 'Official sources check apps for malware; random links often bundle it.'],
        ]],
        ['id' => 'passwords-privacy', 'topic' => 'passwords', 'title' => 'Passwords & Privacy', 'questions' => [
            ['q' => 'Which password is strongest?',
             'choices' => ['Password123!', 'Fluffy2010', 'correct-violet-lantern-orbit', 'qwerty'],
             'answer' => 2, 'explain' => 'Long passphrases of random words are both strong and easy to remember.'],
            ['q' => 'What does multifactor authentication (MFA) do?',
             'choices' => ['Makes passwords shorter', 'Requires a second proof, like a code or key, to sign in', 'Shares your password with family', 'Deletes old accounts'],
             'answer' => 1, 'explain' => 'MFA means a stolen password alone is not enough to get into your account.'],
            ['q' => 'Someone calling from "IT support" asks for your MFA code. You should…',
             'choices' => ['Read it to them', 'Text it instead', 'Refuse and report the call', 'Give them half'],
             'answer' => 2, 'explain' => 'Legitimate staff never need your one-time codes. This is social engineering.'],
            ['q' => 'Reusing one password on many sites is risky because…',
             'choices' => ['It is hard to type', 'One breach unlocks all those accounts', 'Websites do not allow it', 'It expires faster'],
             'answer' => 1, 'explain' => 'Attackers try leaked passwords on other sites (credential stuffing).'],
            ['q' => 'Which detail is safest to leave OFF a public social media profile?',
             'choices' => ['Favorite band', 'Home address and full birthday', 'A profile color', 'Your favorite movie'],
             'answer' => 1, 'explain' => 'Address and birthday are used for identity theft and account recovery attacks.'],
        ]],
    ];
}
