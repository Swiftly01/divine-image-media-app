<?php

namespace App\Http\Controllers;

use App\Presenters\TeamMemberPresenter;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Inertia\Inertia;
use Inertia\Response;

class AboutController extends Controller
{
    public function __construct(protected TeamMemberRepositoryInterface $teamMembers) {}
    public function index(): Response
    {
        return Inertia::render('about/index', [
            'eyebrow' => 'Faith-Based Media · Nigeria & Global',
            'breadcrumbLabel' => 'About Divine Image Media',
            'headingLead' => 'Revealing Truth,',
            'headingEmphasis' => 'Reflecting Christ.',

            'quote' => [
                'text' => 'When the righteous are in authority, the people rejoice: but when the wicked beareth rule, the people mourn.',
                'attribution' => 'Proverbs 29:2',
            ],

            'manifesto' => [
                [
                    'heading' => 'Mission',
                    'body' => 'Divine Image Media is a faith-based online media and information platform, devoted to helping you reach audiences to the uttermost ends of the earth. Our primary assignment is the propagation of the Gospel, faith-building, and the edification of the Body of Christ.',
                ],
                [
                    'heading' => 'Vision',
                    'body' => 'To be a pulpit for Christ in the media space, with a bias for truth, righteousness, and Godly values, and to awaken believers to participate actively in the affairs of our nation and states without losing our consecration.',
                ],
            ],

            'dossier' => [
                'label' => 'Faith-Based Online Media',
                'title' => 'Who We Are',
                'body' => 'We are a faith-based online news and media organization. We can organize a virtual interview for you from anywhere in the world, and publish your advert or interview on our website and across our network of social platforms.',
                'meta' => [
                    ['label' => 'Office', 'value' => 'Osogbo, Osun State'],
                    ['label' => 'Motto', 'value' => 'Revealing Truth, Reflecting Christ'],
                ],
            ],

            'contentOfferings' => $this->contentOfferings(),

            'pillars' => [
                'eyebrow' => 'Our Pillars',
                'heading' => 'The Principles of Divine Image Media',
                'description' => 'We participate in public life as believers, with decency, dignity and a conscience shaped by Christ.',
                'items' => [
                    [
                        'number' => '01',
                        'tag' => 'Truth',
                        'title' => 'Truth and Righteousness',
                        'description' => 'We have a bias for truth, righteousness and Godly values. We do not engage in insults, character assassination, hate speech, fake news or unbridled partisanship.',
                        'footerNote' => 'Standard · Decency & Dignity',
                    ],
                    [
                        'number' => '02',
                        'tag' => 'Faith',
                        'title' => 'Believers First',
                        'description' => 'Our faith is not a tool for politics; politics is a platform for our faith to shine. We will not compromise our Christian values to score political points.',
                        'footerNote' => 'Identity · Consecrated Participation',
                    ],
                    [
                        'number' => '03',
                        'tag' => 'Balance',
                        'title' => 'God First',
                        'description' => 'Politics is a part of what we do, but not all that we do. It is done in moderation and with wisdom, because this platform is first and foremost a pulpit for Christ.',
                        'footerNote' => 'Priority · Gospel & Edification',
                    ],
                ],
            ],

            'team' => $this->team(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function contentOfferings(): array
    {
        return [
            'eyebrow' => 'What We Offer',
            'heading' => 'How We Help You Reach The World',
            'description' => 'Advertising or being interviewed on our platform delivers massive and lasting visibility, with the potential to reach up to one million viewers who can watch your content as many times as they wish.',
            'items' => [
                ['number' => '01', 'title' => 'Gospel & Faith-Building Content', 'description' => 'Content that propagates the Gospel and builds up the Body of Christ.'],
                ['number' => '02', 'title' => 'Virtual Interviews', 'description' => 'We can organize a virtual interview for you from anywhere in the world.'],
                ['number' => '03', 'title' => 'Advertising', 'description' => 'Your advertisement is published on our official website and reaches our wide audience.'],
                ['number' => '04', 'title' => 'Network Syndication', 'description' => 'Content is syndicated across WhatsApp, Facebook, Telegram, X (Twitter), Instagram and other platforms.'],
                ['number' => '05', 'title' => 'Permanent Digital Reference', 'description' => 'Every interview or advert is preserved as a permanent digital reference you can share with anyone, anytime.'],
                ['number' => '06', 'title' => 'Faith & Civic Participation', 'description' => 'Balanced, decent coverage that encourages believers to take part in governance and nation-building.'],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function team(): array
    {
        return [
            'eyebrow' => 'Leadership & Masthead',
            'heading' => 'Architects of the Record',
            'sublabel' => 'Directorial Appointments 2024',
            'members' => $this->teamMembers->activeOrdered()
                ->map(fn($member) => TeamMemberPresenter::toCard($member))
                ->all(),
        ];
    }
}
