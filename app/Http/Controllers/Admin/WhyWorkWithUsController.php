<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyWorkWithUs;
use Illuminate\Http\Request;

class WhyWorkWithUsController extends Controller
{
    public function edit()
    {
        $section = WhyWorkWithUs::first();

        if (!$section) {
            $section = WhyWorkWithUs::create([
                'section_label' => 'WHY WORK WITH US',
                'heading'       => 'Why Choose Us',
                'cards'         => $this->defaultCards(),
            ]);
        }

        $cards = is_array($section->cards) && count($section->cards) > 0
            ? $section->cards
            : $this->defaultCards();

        return view('admin.why-work-with-us.edit', compact('section', 'cards'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'section_label'       => 'required|string|max:120',
            'heading'             => 'required|string|max:200',
            'cards'               => 'nullable|array',
            'cards.*.icon'        => 'nullable|string|max:60',
            'cards.*.title'       => 'nullable|string|max:150',
            'cards.*.description' => 'nullable|string|max:400',
        ]);

        $cleanCards = [];
        foreach ($data['cards'] ?? [] as $card) {
            $title = trim($card['title'] ?? '');
            $desc  = trim($card['description'] ?? '');
            $icon  = trim($card['icon'] ?? 'award');

            if ($title !== '' || $desc !== '') {
                $cleanCards[] = [
                    'icon'        => $icon !== '' ? $icon : 'award',
                    'title'       => $title,
                    'description' => $desc,
                ];
            }
        }

        $section = WhyWorkWithUs::first();
        $payload = [
            'section_label' => trim($data['section_label']),
            'heading'       => trim($data['heading']),
            'cards'         => $cleanCards,
        ];

        if ($section) {
            $section->update($payload);
        } else {
            WhyWorkWithUs::create($payload);
        }

        return redirect()
            ->route('admin.why-work-with-us.edit')
            ->with('success', 'Why Work With Us section updated successfully.');
    }

    private function defaultCards(): array
    {
        return [
            [
                'icon'        => 'award',
                'title'       => 'Premium Quality',
                'description' => 'Robust materials engineered for longest durability.',
            ],
            [
                'icon'        => 'wrench',
                'title'       => 'Expert Installation',
                'description' => 'Trained technical engineers for hassle-free setups.',
            ],
            [
                'icon'        => 'tag',
                'title'       => 'Best Pricing',
                'description' => 'Direct manufacturer rates without middleman margins.',
            ],
            [
                'icon'        => 'headset',
                'title'       => 'Dedicated Support',
                'description' => 'Quick maintenance response & replacement parts.',
            ],
        ];
    }
}