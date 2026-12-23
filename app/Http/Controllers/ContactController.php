<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('contact/index', [
            'eyebrow' => 'Get in Touch',
            'heading' => 'Connect with Divine Image Media',
            'description' => 'To advertise, request a virtual interview, share a story, or ask a question, reach us through any of the channels below.',

            'security' => [
                'heading' => 'Direct Contact',
                'description' => 'Reach us by phone, email, WhatsApp or Telegram.',
                'hotlineLabel' => 'Phone',
                'hotlineValue' => '+234 806 294 5237',
                'emailLabel' => 'Email Us',
                'emailValue' => 'divineimagemedia1@gmail.com',
                'footnotes' => [
                    'WhatsApp / Telegram: +234 805 671 8080',
                    'Office: 10, Prophet J.O. Ilesanmi Crescent, FOMWAN, Beside Heritage Hotel, Ogo Oluwa, Osogbo, Osun State',
                ],
            ],

            'desks' => [
                'eyebrow' => 'Our Channels',
                'heading' => 'How To Reach Us',
                'description' => 'Choose the channel that suits you best.',
                'items' => [
                    [
                        'id' => 'Email',
                        'title' => 'Email',
                        'description' => 'General enquiries, adverts, interview requests and story submissions.',
                        'contactLines' => ['divineimagemedia1@gmail.com'],
                        'ctaLabel' => 'Send Email',
                        'ctaHref' => 'mailto:divineimagemedia1@gmail.com',
                        'featured' => true,
                    ],
                    [
                        'id' => 'Phone',
                        'title' => 'Call Us',
                        'description' => 'Speak with our team directly.',
                        'contactLines' => ['+234 806 294 5237'],
                        'ctaLabel' => 'Call Now',
                        'ctaHref' => 'tel:+2348062945237',
                    ],
                    [
                        'id' => 'WhatsApp',
                        'title' => 'WhatsApp / Telegram',
                        'description' => 'Message us to book an advert or a virtual interview.',
                        'contactLines' => ['+234 805 671 8080'],
                        'ctaLabel' => 'Chat on WhatsApp',
                        'ctaHref' => 'https://wa.me/2348056718080',
                    ],
                    [
                        'id' => 'Social',
                        'title' => 'Social Media',
                        'description' => 'Follow us on X (Twitter) @divineimageMD and Instagram @divineimagemedia.',
                        'contactLines' => ['@divineimageMD', '@divineimagemedia'],
                        'ctaLabel' => 'Follow on X',
                        'ctaHref' => 'https://x.com/divineimageMD',
                    ],
                ],
            ],

            'dispatch' => [
                'eyebrow' => 'Send A Message',
                'heading' => 'Write To Us',
                'description' => 'Fill the form and our team will get back to you as soon as possible.',
                'stats' => [],
                'routingOptions' => [
                    ['label' => 'General Enquiry', 'value' => 'general'],
                    ['label' => 'Advert Enquiry', 'value' => 'advertising'],
                    ['label' => 'Interview Request', 'value' => 'interview'],
                    ['label' => 'Story Submission', 'value' => 'editorial'],
                ],
                'consentLabel' => 'I confirm that the information I have provided is accurate and I consent to being contacted about this message.',
                'submitLabel' => 'Send Message',
            ],
        ]);
    }

    /**
     * Handle the Direct Dispatch Terminal submission.
     *
     * Swap the `Log::info` for a `ContactDispatch::create([...])` (plus a
     * migration) or a notification/email dispatch once you're ready to
     * route these somewhere durable.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'organization' => ['nullable', 'string', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'routing' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:5000'],
            'attachment' => ['nullable', 'file', 'max:46080'],
            'consent' => ['accepted'],
        ]);

        Log::info('Contact dispatch received', collect($validated)->except('attachment')->all());

        return back();
    }
}
