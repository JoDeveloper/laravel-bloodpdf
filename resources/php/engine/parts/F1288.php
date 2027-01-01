<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1288 {
public static function run($l0, $l1, $l2, $l3) {
$l2 = (($l2 <= (0.0))) ? $l2 : ((\ceil((($l2 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
$l3 = (1 << (($l3 & 255) & 31)) & 0xFFFFFFFF;
if (($l3 & 25)) { goto B1; }
if (($l3 & 36)) { goto B5; }
if (((((int)(($l1 > $l2))) === 0))) { goto B1; }
$t3 = F678::run(($l1 - $l2) * (0.5));
$s0 = $l0 + $t3;
return $s0;
B5:
$l0 = (($l1 > $l2)) ? ($l0 + ($l1 - $l2)) : $l0;
B1:
return $l0;
}
}
