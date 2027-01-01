<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1427 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
$l8 = 0;
$l8 = 1;
do {
$t0 = __ltu64($l7, 2);
if ($t0) { break 1; }
$t1 = F152::run($l3, $l4);
$l8 = (($t1 <= (4.0))) ? ((__ltu64($l7, 4)) ? $l7 : 4) : $l7;
} while (false);
F1426::run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l8);
}
}
