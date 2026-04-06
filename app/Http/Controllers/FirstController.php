<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FirstController extends Controller
{
 public function index()
{
    $fitur = [
        [
            'title' => 'High Quality Prints',
            'description' => 'Studio-quality lighting and professional DSLR cameras ensure your guests look their best.'
        ],
        [
            'title' => 'Custom Props',
            'description' => 'A huge variety of fun, quirky, and themed props tailored for your specific event.'
        ],
        [
            'title' => 'Instant Sharing',
            'description' => 'Share photos instantly via email or QR code direct from the photobooth screen.'
        ],
    ];

    return view('index', compact('fitur'));
}
public function Service()

{
    $packages = [
        [
            'name' => 'Basic Snap',
            'price' => 'Rp 1.500.000',
            'duration' => '2 hours',
            'features' => [
                'Unlimited Prints (2x6)',
                'Standard Backdrop',
                'Fun Props Set',
                'Online Gallery'
            ],
            'type' => 'basic'
        ],
        [
            'name' => 'Premium Joy',
            'price' => 'Rp 2.500.000',
            'duration' => '4 hours',
            'features' => [
                'Unlimited Premium Prints (4x6)',
                'Custom Premium Backdrop',
                'Themed High-End Props',
                'Boomerang & GIF Creation',
                'Scrapbook Station'
            ],
            'type' => 'premium'
        ],
        [
            'name' => 'Wedding VIP',
            'price' => 'Rp 4.000.000',
            'duration' => '6 hours',
            'features' => [
                'Everything in Premium',
                '360 Video Booth Included',
                'Custom Photo Template Design',
                'Instant Social Media Sharing Kiosk',
                'Idle Time (1 hour free)'
            ],
            'type' => 'vip'
        ],
    ];
    return view('service', compact('packages'));

}
}
