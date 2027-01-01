<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F140 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l4 = $l3 + $l4;
if (((($l1 & 1) === 0))) { goto B3; }
$t1 = $l2 - $l4;
$l2 = (\floor(((($l2 * (1.3333333333333333)) * (64.0)) + (0.5)))) - (\floor(((($l4 * (1.3333333333333333)) * (64.0)) + (0.5))));
$l4 = $l2 * (0.5);
$l2 = (\floor(((((($l2 >= (0.0))) ? (\floor($l4)) : (\ceil($l4))) * (0.015625)) + (1.0E-9)))) * (0.75);
$l4 = $t1 - $l2;
goto B2;
B3:
$l4 = ($l2 - $l4) * (0.5);
$l2 = $l4;
B2:
namespace\__storeF64($l0 + 8, $l4);
namespace\__storeF64($l0, $l2);
}
}
