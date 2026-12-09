<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $categories = [
            'all' => 'All Shots (15 Types)',
            'framing' => 'Framing & Distance',
            'composition' => 'Character Composition',
            'angles' => 'Camera Angles',
        ];

        $activeCategory = $request->query('category', 'all');
        if (!array_key_exists($activeCategory, $categories)) {
            $activeCategory = 'all';
        }

        $allShots = [
            [
                'id' => 1,
                'title' => 'Extreme Close Up (ECU)',
                'tag' => 'Framing & Distance',
                'category' => 'framing',
                'date_label' => 'Plate 01 • 2 Photos',
                'caption' => 'Focuses tightly on a single facial feature such as the eyes or mouth to heighten tension and detail.',
                'notes' => 'Reference Slides 3, 19 & 25: Isolates small details (eyes, glasses, expression) that the audience would otherwise miss.',
                'images' => [
                    asset('images/album/945735115_1048294724191790_5668119007076872693_n.jpg'),
                    asset('images/album/943284815_2360720751373095_946589800254818909_n.jpg'),
                ],
            ],
            [
                'id' => 2,
                'title' => 'Close Up (CU)',
                'tag' => 'Framing & Distance',
                'category' => 'framing',
                'date_label' => 'Plate 02 • 2 Photos',
                'caption' => 'Frames the subject’s face closely to connote intimacy, emotional closeness, and dramatic intensity.',
                'notes' => 'Reference Slides 2, 3, 14, 22, 24 & 28: Connotes that the audience is right next to the character; normally used in dramatic scenes.',
                'images' => [
                    asset('images/album/943603927_1133242202674185_5491413687679001222_n.jpg'),
                    asset('images/album/943603927_1481984387472251_4744239333832615931_n.jpg'),
                ],
            ],
            [
                'id' => 3,
                'title' => 'Medium Close Up (MCU)',
                'tag' => 'Framing & Distance',
                'category' => 'framing',
                'date_label' => 'Plate 03 • 2 Photos',
                'caption' => 'Frames the subject from the chest or shoulders up, balancing facial emotion with subtle body posture.',
                'notes' => 'Reference Slides 3 & 21: Bridges the intimacy of a Close Up with the conversational context of a Mid Shot.',
                'images' => [
                    asset('images/album/943801004_1198774032724902_7230073179616889222_n.jpg'),
                    asset('images/album/946281820_1919793782735807_6779159697611135478_n.jpg'),
                ],
            ],
            [
                'id' => 4,
                'title' => 'Mid Shot (MS) / Medium Long Shot',
                'tag' => 'Framing & Distance',
                'category' => 'framing',
                'date_label' => 'Plate 04 • 2 Photos',
                'caption' => 'Approximates how you normally see someone while talking to them—not too close and not too far.',
                'notes' => 'Reference Slides 4, 15 & 23: Useful when a character is giving information rather than expressing intense emotion.',
                'images' => [
                    asset('images/album/945579236_2348555159335615_4776103447046096073_n.jpg'),
                    asset('images/album/944267914_1584227400199893_7132853359104843888_n.jpg'),
                ],
            ],
            [
                'id' => 5,
                'title' => 'Long Shot (Wide Shot)',
                'tag' => 'Framing & Distance',
                'category' => 'framing',
                'date_label' => 'Plate 05 • 2 Photos',
                'caption' => 'Places characters further back from the camera, showing that the surrounding environment is as important as the subject.',
                'notes' => 'Reference Slides 5, 16, 22, 26 & 31: Shows full body proportions within their immediate setting.',
                'images' => [
                    asset('images/album/944439186_1625862688788093_7381699740566683509_n.jpg'),
                    asset('images/album/945685042_3894530230714899_4859706020980694285_n.jpg'),
                ],
            ],
            [
                'id' => 6,
                'title' => 'Extreme Long Shot (ELS)',
                'tag' => 'Framing & Distance',
                'category' => 'framing',
                'date_label' => 'Plate 06 • 2 Photos',
                'caption' => 'Captures vast landscapes or expansive scenery where human figures appear small against the environment.',
                'notes' => 'Reference Slides 5 & 27: Emphasizes scale, isolation, and geographical context.',
                'images' => [
                    asset('images/album/943677075_1751996609843023_3463334967268072718_n.jpg'),
                    asset('images/album/945965481_1919499709394014_7434095981628742923_n.jpg'),
                ],
            ],

            // 2. CHARACTER & SCENE COMPOSITION
            [
                'id' => 7,
                'title' => 'Two Shot',
                'tag' => 'Character Composition',
                'category' => 'composition',
                'date_label' => 'Plate 07 • 2 Photos',
                'caption' => 'Features two characters present on screen, either facing each other or standing side by side.',
                'notes' => 'Reference Slides 6, 20, 23 & 30: Establishes relationship dynamics without pulling so far back that it becomes a long shot.',
                'images' => [
                    asset('images/album/945579313_1896962064631425_8377737546169876673_n.jpg'),
                    asset('images/album/946872172_1851006859453208_1389193163330266208_n.jpg'),
                ],
            ],
            [
                'id' => 8,
                'title' => 'Over the Shoulder Shot (OTS)',
                'tag' => 'Character Composition',
                'category' => 'composition',
                'date_label' => 'Plate 08 • 2 Photos',
                'caption' => 'Positioned behind one character’s shoulder while looking at another character, creating a third-person perspective.',
                'notes' => 'Reference Slides 7 & 25: Connects two speakers in dialogue without switching to a strict first-person POV.',
                'images' => [
                    asset('images/album/948786252_1453138540236530_444229262680874877_n.jpg'),
                    asset('images/album/945605175_1776067420787802_1469094660146951429_n.jpg'),
                ],
            ],
            [
                'id' => 9,
                'title' => 'Point of View Shot (POV)',
                'tag' => 'Character Composition',
                'category' => 'composition',
                'date_label' => 'Plate 09 • 2 Photos',
                'caption' => 'Shows events directly through the character’s eyes, placing the audience in a first-person perspective.',
                'notes' => 'Reference Slides 10 & 33: Puts the viewer directly inside the action or gaze of the subject.',
                'images' => [
                    asset('images/album/946109766_1157865876838655_2008566355359447170_n.jpg'),
                    asset('images/album/948589043_30773173205616372_2729779963983931647_n.jpg'),
                ],
            ],
            [
                'id' => 10,
                'title' => 'Establishing Shot',
                'tag' => 'Character Composition',
                'category' => 'composition',
                'date_label' => 'Plate 10 • 2 Photos',
                'caption' => 'An exterior location shot lasting a few seconds that precedes an interior scene to set time and place.',
                'notes' => 'Reference Slides 11 & 17: Standard narrative convention in dramas and television to orient the audience.',
                'images' => [
                    asset('images/album/950530222_3726365174188385_4536178673928187800_n.jpg'),
                    asset('images/album/942903031_4741174696206277_7628964315446162315_n.jpg'),
                ],
            ],
            [
                'id' => 11,
                'title' => 'Master Shot',
                'tag' => 'Character Composition',
                'category' => 'composition',
                'date_label' => 'Plate 11 • 2 Photos',
                'caption' => 'A wide/long continuous shot covering all actors in a group scene so the editor always has a fallback angle.',
                'notes' => 'Reference Slides 12 & 20: Captures the spatial layout and full action of every performer in the scene at once.',
                'images' => [
                    asset('images/album/945981491_1836414810895188_7380787081192011281_n.jpg'),
                    asset('images/album/948480871_3792590524236656_8191334494105420486_n.jpg'),
                ],
            ],

            // 3. CAMERA ANGLES & ELEVATION
            [
                'id' => 12,
                'title' => 'High Angle Shot',
                'tag' => 'Camera Angles',
                'category' => 'angles',
                'date_label' => 'Plate 12 • 2 Photos',
                'caption' => 'Looks down on a character from above, making them appear vulnerable, isolated, or powerless.',
                'notes' => 'Reference Slides 8 & 26: Makes the audience feel as if they are towering above the subject.',
                'images' => [
                    asset('images/album/944583771_2127269554577723_3242431152416939473_n.jpg'),
                    asset('images/album/945735110_1839102710728698_3009042496966358475_n.jpg'),
                ],
            ],
            [
                'id' => 13,
                'title' => 'Low Angle Shot',
                'tag' => 'Camera Angles',
                'category' => 'angles',
                'date_label' => 'Plate 13 • 2 Photos',
                'caption' => 'Looks up at a character from below to connote authority, intimidation, heroism, or power.',
                'notes' => 'Reference Slides 8 & 19: Elevates the subject visually against the ceiling or sky.',
                'images' => [
                    asset('images/album/943930614_4716806381923227_6783390240668083292_n.jpg'),
                    asset('images/album/946718818_2426202218205997_8761252465859593976_n.jpg'),
                ],
            ],
            [
                'id' => 14,
                'title' => 'Eye Level Shot',
                'tag' => 'Camera Angles',
                'category' => 'angles',
                'date_label' => 'Plate 14 • 2 Photos',
                'caption' => 'Positions the camera as though a human is naturally observing the scene at the actors’ head level.',
                'notes' => 'Reference Slide 9: Creates a neutral, relatable perspective without imposing power dynamics.',
                'images' => [
                    asset('images/album/945906812_1895483974938717_5597441780481558123_n.jpg'),
                    asset('images/album/948589045_2251732605765547_2280965539555053815_n.jpg'),
                ],
            ],
            [
                'id' => 15,
                'title' => 'Aerial Shot (Crane / Bird’s-Eye)',
                'tag' => 'Camera Angles',
                'category' => 'angles',
                'date_label' => 'Plate 15 • 2 Photos',
                'caption' => 'Taken from high overhead using cranes, helicopters, drones, or planes to survey the surrounding area.',
                'notes' => 'Reference Slides 13, 21 & 27: Provides a sweeping long shot of geography, crowds, or cityscapes.',
                'images' => [
                    asset('images/album/images (1).jpeg'),
                    asset('images/album/qqq.jpeg'),
                ],
            ],
        ];

        $shots = collect($allShots);
        if ($activeCategory !== 'all') {
            $shots = $shots->where('category', $activeCategory)->values();
        }

        return view('album.index', [
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'shots' => $shots,
            'totalCount' => count($allShots),
        ]);
    }
}