<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 30.01.2018
 * Time: 12:33
 */

return [
    'container' => '.slider',
    'settings'  => [
        'slick' => [
            'lazyLoad' => 'ondemand',
            'slidesToShow' => 1,
            'slidesToScroll' => 1,
            'dots' => false,
            'prevArrow' => '<a class="left carousel-control" role="button" style="z-index: 1;">
                                                                    <img src="/img/chevron-left.svg">
                                                                </a>',
            'nextArrow' => '<a class="right carousel-control" role="button" style="z-index: 1;">
                                                                    <img src="/img/chevron-right.svg">
                                                                </a>',
            'responsive' => [
                [
                    'breakpoint'=> 768,
                    'settings'=> [
                        'arrows'=> true,
                        'prevArrow' => '<a class="left carousel-control" role="button" style="z-index: 1;">
                                                                    <img src="/img/chevron-left.svg">
                                                                </a>',
                        'nextArrow' => '<a class="right carousel-control" role="button" style="z-index: 1;">
                                                                    <img src="/img/chevron-right.svg">
                                                                </a>',
                        'centerMode'=> true,
                        'centerPadding'=> 40,
                    ]
                ]
            ],
        ],
    ]
];