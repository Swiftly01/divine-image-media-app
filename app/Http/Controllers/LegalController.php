<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class LegalController extends Controller
{
    /**
     * Every legal/policy document (Privacy Policy, Terms of Service, and
     * anything added later — Cookie Policy, Ethics Standards, etc.) is
     * rendered by this one controller and one page component
     * (`legal/show.tsx`). Adding a new document is just:
     *
     *   1. Add a `'your-slug' => $this->yourDocument()` line to `$documents`.
     *   2. Add the `protected function yourDocument(): array` method below,
     *      returning the same shape (title/meta/toc/sections).
     *
     * No new route, controller, or React page needed. When this becomes
     * CMS-editable, `$documents[$slug]` is the one place to swap for a
     * `LegalDocument::where('slug', $slug)->firstOrFail()` query — the
     * page keeps working unchanged as long as the stored JSON matches
     * this shape.
     */
    public function show(Request $request, string $slug): Response
    {
        $documents = [
            'privacy-policy' => fn () => $this->privacyPolicy(),
            'terms-of-service' => fn () => $this->termsOfService(),
            'advertising-policy' => fn () => $this->advertisingPolicy(),
            'editorial-guidelines' => fn () => $this->editorialGuidelines(),
        ];

        if (! isset($documents[$slug])) {
            throw new NotFoundHttpException();
        }

        return Inertia::render('legal/show', $documents[$slug]());
    }

    /**
     * Shared header fields for every document.
     *
     * @return array<string, mixed>
     */
    protected function base(string $slug, string $title, string $eyebrow, string $description, array $meta, array $toc, array $notice, array $sections): array
    {
        return [
            'breadcrumb' => [
                ['label' => 'Home', 'href' => '/'],
                ['label' => 'Legal & Compliance', 'href' => '/legal/privacy-policy'],
                ['label' => $title, 'href' => "/legal/{$slug}"],
            ],
            'eyebrow' => $eyebrow,
            'title' => $title,
            'description' => $description,
            'meta' => $meta,
            'tocHeading' => 'Page Navigation',
            'toc' => $toc,
            'sidebarNotice' => $notice,
            'printLabel' => null,
            'downloadHref' => null,
            'sections' => $sections,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function privacyPolicy(): array
    {
        $p = fn (string $html) => ['type' => 'paragraph', 'html' => $html];

        return $this->base(
            'privacy-policy',
            'Privacy Policy',
            'Policy',
            'How Divine Image Media collects, uses, and protects your information when you visit divineimagemedia.news.',
            [
                ['label' => 'Last Updated', 'value' => 'November 26, 2026'],
                ['label' => 'Contact', 'value' => 'divineimagemedia1@gmail.com'],
            ],
            [
                ['id' => 'information-we-collect', 'label' => 'Information We Collect'],
                ['id' => 'how-we-use', 'label' => 'How We Use Your Information'],
                ['id' => 'adsense', 'label' => 'Google AdSense and Third-Party Cookies'],
                ['id' => 'third-party-links', 'label' => 'Third-Party Links'],
                ['id' => 'comments', 'label' => 'Comments'],
                ['id' => 'data-protection', 'label' => 'Data Protection'],
                ['id' => 'children', 'label' => "Children's Privacy"],
                ['id' => 'changes', 'label' => 'Changes To This Policy'],
                ['id' => 'contact', 'label' => 'Contact Us'],
            ],
            [
                'title' => 'Questions?',
                'body' => 'If you have any questions about this Privacy Policy, email divineimagemedia1@gmail.com.',
            ],
            [
                ['id' => 'information-we-collect', 'heading' => 'Information We Collect', 'blocks' => [
                    $p('Welcome to Divine Image Media (divineimagemedia.news). We are a faith-based information media outfit. This Privacy Policy explains how we collect, use, and protect your information when you visit our website.'),
                    $p('We may collect your name and email address when you subscribe to our newsletter, leave a comment, or contact us. We also collect non-personal information such as your browser type, device type, pages visited, and time spent on our website through cookies and analytics tools.'),
                ]],
                ['id' => 'how-we-use', 'heading' => 'How We Use Your Information', 'blocks' => [
                    $p('We use your information to improve our website, to send you updates and newsletters you subscribed to, to respond to your enquiries, and to show you relevant content and advertisements.'),
                ]],
                ['id' => 'adsense', 'heading' => 'Google AdSense and Third-Party Cookies', 'blocks' => [
                    $p('We use Google AdSense to serve advertisements on this website. Google, as a third-party vendor, uses cookies to serve ads based on your prior visits to this website or other websites.'),
                    $p('Google\'s use of advertising cookies enables it and its partners to serve ads to you based on your visit to this site and other sites on the Internet. You may opt out of personalized advertising by visiting <a href="https://www.google.com/settings/ads" rel="noopener noreferrer" target="_blank">Google Ads Settings</a>.'),
                    $p('We also use Google Analytics to understand how visitors use our site. Google Analytics uses cookies to collect anonymous traffic data.'),
                ]],
                ['id' => 'third-party-links', 'heading' => 'Third-Party Links', 'blocks' => [
                    $p('Our website may contain links to other websites such as news sources, churches, and social media platforms. We are not responsible for the privacy practices of those websites.'),
                ]],
                ['id' => 'comments', 'heading' => 'Comments', 'blocks' => [
                    $p('When you leave a comment on our site, your name and comment will be visible to the public. Please do not share sensitive personal information in comments. All comments are moderated.'),
                ]],
                ['id' => 'data-protection', 'heading' => 'Data Protection', 'blocks' => [
                    $p('We take reasonable steps to protect your personal information. We do not sell, trade, or rent your personal information to third parties.'),
                ]],
                ['id' => 'children', 'heading' => "Children's Privacy", 'blocks' => [
                    $p('Our website is not directed at children under the age of 13. We do not knowingly collect personal information from children under 13.'),
                ]],
                ['id' => 'changes', 'heading' => 'Changes To This Policy', 'blocks' => [
                    $p('We may update this Privacy Policy from time to time. Any changes will be posted on this page with a new updated date.'),
                ]],
                ['id' => 'contact', 'heading' => 'Contact Us', 'blocks' => [
                    $p('If you have any questions about this Privacy Policy, please contact us at:'),
                    ['type' => 'list', 'items' => [
                        'Email: divineimagemedia1@gmail.com',
                        'Website: https://divineimagemedia.news/contact',
                    ]],
                ]],
            ],
        );
    }

    /**
     * @return array<string, mixed>
     */
    protected function editorialGuidelines(): array
    {
        $p = fn (string $html) => ['type' => 'paragraph', 'html' => $html];

        return $this->base(
            'editorial-guidelines',
            'Editorial Guideline on Politics',
            'Publishing / Editorial Guidelines',
            'How Divine Image Media engages with politics: with decency, dignity and Godly values, and always God first.',
            [
                ['label' => 'Publisher', 'value' => 'Divine Image Media'],
                ['label' => 'Feedback', 'value' => 'divineimagemedia1@gmail.com'],
            ],
            [
                ['id' => 'our-approach', 'label' => 'Our Approach'],
                ['id' => 'decency-and-dignity', 'label' => 'Decency and Dignity'],
                ['id' => 'believers-first', 'label' => 'Believers First'],
                ['id' => 'balance', 'label' => 'Balance Is Key'],
                ['id' => 'our-stand', 'label' => 'Our Stand'],
            ],
            [
                'title' => 'Have Feedback?',
                'body' => 'If you have a suggestion, complaint or compliment, contact us at divineimagemedia1@gmail.com.',
            ],
            [
                ['id' => 'our-approach', 'heading' => 'Our Approach', 'blocks' => [
                    $p('Divine Image Media is a faith-based online news and media organization with a bias for truth, righteousness, and Godly values.'),
                    $p('We engage in politics not as politicians, but as believers with a divine mandate to awaken our Christian brothers and sisters to participate actively in the political affairs of our nation and respective states, so that we will not be left out or marginalized in governance and nation-building.'),
                    ['type' => 'notice', 'tone' => 'default', 'label' => 'Proverbs 29:2', 'body' => 'When the righteous are in authority, the people rejoice: but when the wicked beareth rule, the people mourn.'],
                    $p('However, our political participation must reflect our identity in Christ.'),
                ]],
                ['id' => 'decency-and-dignity', 'heading' => '1. We Do Politics With Decency And Dignity', 'blocks' => [
                    $p('We shall not engage in insults, character assassination, hate speech, fake news, or unbridled partisanship. Our language must be seasoned with grace.'),
                    ['type' => 'notice', 'tone' => 'default', 'label' => 'Colossians 4:6', 'body' => 'Let your speech be alway with grace, seasoned with salt.'],
                ]],
                ['id' => 'believers-first', 'heading' => '2. We Are Believers First', 'blocks' => [
                    $p('Our faith is not a tool for politics; politics is a platform for our faith to shine. We must not compromise our Christian values to score political points.'),
                ]],
                ['id' => 'balance', 'heading' => '3. Balance Is Key', 'blocks' => [
                    $p('We must be careful not to flood our platforms with excessive political content to the detriment of our core aim and objectives. We are GOD FIRST. Our primary assignment remains the propagation of the Gospel, faith-building, and edification of the Body of Christ.'),
                    $p('Politics is a part of what we do, but not all that we do. It shall be done in moderation, with wisdom, and with the consciousness that our platform is first and foremost a pulpit for Christ.'),
                ]],
                ['id' => 'our-stand', 'heading' => 'Our Stand', 'blocks' => [
                    ['type' => 'notice', 'tone' => 'dark', 'label' => 'Our Stand', 'body' => 'We encourage participation without losing our consecration.'],
                ]],
            ],
        );
    }

    /**
     * DRAFT: not supplied by the client. Review with Divine Image Media before launch.
     *
     * @return array<string, mixed>
     */
    protected function advertisingPolicy(): array
    {
        $p = fn (string $html) => ['type' => 'paragraph', 'html' => $html];

        return $this->base(
            'advertising-policy',
            'Advertising Policy',
            'Policy',
            'How advertising and interviews work on Divine Image Media, and how third-party advertising cookies are used.',
            [
                ['label' => 'Publisher', 'value' => 'Divine Image Media'],
                ['label' => 'Advert Enquiries', 'value' => 'divineimagemedia1@gmail.com'],
            ],
            [
                ['id' => 'advertising-with-us', 'label' => 'Advertising With Us'],
                ['id' => 'what-you-get', 'label' => 'What Your Advert or Interview Includes'],
                ['id' => 'standards', 'label' => 'Advert Standards'],
                ['id' => 'third-party-ads', 'label' => 'Third-Party Advertising'],
                ['id' => 'contact', 'label' => 'Contact'],
            ],
            [
                'title' => 'Advertise With Us',
                'body' => 'Call +234 806 294 5237 or message us on WhatsApp / Telegram at +234 805 671 8080.',
            ],
            [
                ['id' => 'advertising-with-us', 'heading' => 'Advertising With Us', 'blocks' => [
                    $p('Divine Image Media is a faith-based online media and information platform. We help you reach audiences to the uttermost ends of the earth, and we can organize a virtual interview for you from anywhere in the world.'),
                ]],
                ['id' => 'what-you-get', 'heading' => 'What Your Advert or Interview Includes', 'blocks' => [
                    ['type' => 'list', 'items' => [
                        'Publication on our official website.',
                        'Syndication across our network, including WhatsApp, Facebook, Telegram, X (Twitter), Instagram, and other platforms.',
                        'Preservation as a permanent digital reference you can share with anyone, anytime.',
                    ]],
                ]],
                ['id' => 'standards', 'heading' => 'Advert Standards', 'blocks' => [
                    $p('We reserve the right to accept, reject, or remove any advert or interview at our discretion. Content must be truthful and consistent with Godly values, and must not contain hate speech, insults, fake news, or content that promotes illegal activity.'),
                ]],
                ['id' => 'third-party-ads', 'heading' => 'Third-Party Advertising', 'blocks' => [
                    $p('We use Google AdSense to serve advertisements on this website. Google and its partners use cookies to serve ads based on your visits to this and other sites. You can opt out of personalized advertising in <a href="https://www.google.com/settings/ads" rel="noopener noreferrer" target="_blank">Google Ads Settings</a>. See our <a href="/legal/privacy-policy">Privacy Policy</a> for more.'),
                ]],
                ['id' => 'contact', 'heading' => 'Contact', 'blocks' => [
                    $p('For adverts, rates and interview bookings, email divineimagemedia1@gmail.com.'),
                ]],
            ],
        );
    }

    /**
     * DRAFT: not supplied by the client. Review with Divine Image Media (and a lawyer) before launch.
     *
     * @return array<string, mixed>
     */
    protected function termsOfService(): array
    {
        $p = fn (string $html) => ['type' => 'paragraph', 'html' => $html];

        return $this->base(
            'terms-of-service',
            'Terms of Service',
            'Terms',
            'The terms that apply when you use divineimagemedia.news.',
            [
                ['label' => 'Publisher', 'value' => 'Divine Image Media'],
                ['label' => 'Contact', 'value' => 'divineimagemedia1@gmail.com'],
            ],
            [
                ['id' => 'acceptance', 'label' => 'Acceptance of Terms'],
                ['id' => 'content', 'label' => 'Our Content and Copyright'],
                ['id' => 'conduct', 'label' => 'Comments and Conduct'],
                ['id' => 'adverts', 'label' => 'Adverts and Interviews'],
                ['id' => 'links', 'label' => 'Third-Party Links'],
                ['id' => 'liability', 'label' => 'Disclaimer and Liability'],
                ['id' => 'changes', 'label' => 'Changes to These Terms'],
                ['id' => 'contact', 'label' => 'Contact'],
            ],
            [
                'title' => 'Summary',
                'body' => 'Divine Image Media is a faith-based online media platform based in Osogbo, Osun State, Nigeria.',
            ],
            [
                ['id' => 'acceptance', 'heading' => 'Acceptance of Terms', 'blocks' => [
                    $p('By using divineimagemedia.news you agree to these terms and to our <a href="/legal/privacy-policy">Privacy Policy</a>. If you do not agree, please do not use the site.'),
                ]],
                ['id' => 'content', 'heading' => 'Our Content and Copyright', 'blocks' => [
                    $p('Articles, images, videos and other material published by Divine Image Media are protected by copyright. You may share links to our content. You may not republish it in full without our written permission.'),
                ]],
                ['id' => 'conduct', 'heading' => 'Comments and Conduct', 'blocks' => [
                    $p('All comments are moderated. Comments must be respectful and must not contain insults, hate speech, fake news, or unlawful material. We may remove any comment at our discretion.'),
                ]],
                ['id' => 'adverts', 'heading' => 'Adverts and Interviews', 'blocks' => [
                    $p('Adverts and interviews are published subject to our <a href="/legal/advertising-policy">Advertising Policy</a>. Advertisers and interviewees are responsible for the accuracy of what they supply.'),
                ]],
                ['id' => 'links', 'heading' => 'Third-Party Links', 'blocks' => [
                    $p('Our site may link to other websites. We do not control them and are not responsible for their content or privacy practices.'),
                ]],
                ['id' => 'liability', 'heading' => 'Disclaimer and Liability', 'blocks' => [
                    $p('Content is provided for information, faith-building and edification. We do our best to be accurate, but we make no warranty that the site is error-free, and to the extent permitted by law we are not liable for losses arising from your use of it.'),
                ]],
                ['id' => 'changes', 'heading' => 'Changes to These Terms', 'blocks' => [
                    $p('We may update these terms from time to time. Changes take effect when posted on this page.'),
                ]],
                ['id' => 'contact', 'heading' => 'Contact', 'blocks' => [
                    $p('Questions about these terms: divineimagemedia1@gmail.com, or visit our office at 10, Prophet J.O. Ilesanmi Crescent, FOMWAN, Beside Heritage Hotel, Ogo Oluwa, Osogbo, Osun State.'),
                ]],
            ],
        );
    }
}
