<?php

use Plugins\plandalf\Markup;

require __DIR__ . '/Markup.php';

$verify = function (bool $result): void {
    if (!$result) {
        throw new RuntimeException('Failed at ' . debug_backtrace()[0]['line']);
    }
};

$verify(Markup::host('webflow-review-studio.plandalf.dev'));
foreach (['plandalf.dev', 'shop.plandalf.dev.evil', 'https://x.plandalf.dev', '-.plandalf.dev', null] as $bad) {
    $verify(!Markup::host($bad));
}
foreach (['', 'bad link', '<script>', 'https://example.org/', 'a" b'] as $bad) {
    $verify(Markup::render('buy', ['link' => $bad]) === '');
    $verify(Markup::render('timer', ['timer' => $bad]) === '');
}
$html = Markup::render('buy', [
    'link' => 'https://example.org/c/abc-123/?q=x',
    'class' => '"><img>',
    'label' => '<script>',
    'timer' => '<img>',
    'frame' => 'bogus',
], 'test');
$verify(!str_contains($html, '<img') && !str_contains($html, '<script'));
$verify(str_contains($html, 'present="abc-123"') && str_contains($html, 'mode="test"'));
$verify(str_contains($html, 'frame="modal"') && !str_contains($html, 'apply-promo'));
foreach (Markup::SHOW as $value => $label) {
    $verify(str_contains(Markup::render('timer', ['timer' => 'a', 'frame' => $value]), 'frame="' . $value . '"'));
}
$choices = ['frame' => Markup::OPEN, 'align' => Markup::ALIGN, 'size' => Markup::SIZE, 'mode' => Markup::MODES];
foreach ($choices as $key => $options) {
    foreach ($options as $value => $label) {
        $verify(str_contains(Markup::render('buy', ['link' => 'a', $key => $value]), $value));
    }
}
echo "Markup checks passed\n";
