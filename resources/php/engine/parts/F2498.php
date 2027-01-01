<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2498 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l4 = 0.0;
$l3 = 0.0;
$l4 = 0.0;
$l5 = sqrt((($l1 * $l1) + ($l2 * $l2)));
if (((((int)(($l5 > (1.0E-6)))) === 0))) { goto B5; }
$l3 = namespace\__fdiv($l2, $l5);
$l4 = namespace\__fdiv($l1, $l5);
B5:
namespace\__storeF64($l0 + 8, $l3);
namespace\__storeF64($l0, $l4);
}
}
