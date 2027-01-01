<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1288 {
public static function run($l0, $l1, $l2, $l3) {
$l2 = (($l2 <= (0.0))) ? $l2 : ((\ceil((($l2 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
$l3 = (1 << (($l3 & 255) & 31)) & 0xFFFFFFFF;
$t0 = $l3 & 25;
if ($t0) { break 1; }
do {
$t1 = $l3 & 36;
if ($t1) { break 1; }
$t2 = (((int)(($l1 > $l2))) === 0);
if ($t2) { break 2; }
$t3 = F619::run(($l1 - $l2) * (0.5));
$s0 = $l0 + $t3;
return $s0;
} while (false);
$l0 = (($l1 > $l2)) ? ($l0 + ($l1 - $l2)) : $l0;
} while (false);
return $l0;
}
}
