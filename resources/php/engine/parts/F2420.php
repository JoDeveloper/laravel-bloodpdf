<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2420 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
$l10 = 0.0;
$l11 = 0.0;
$l10 = $l3 - $l1;
$l11 = $l4 - $l2;
F2421::run($l0, $l1 + (__fdiv($l10, (3.0))), $l2 + (__fdiv($l11, (3.0))), $l5, $l6, $l7, $l8);
F2421::run($l0, $l1 + (__fdiv(($l10 + $l10), (3.0))), $l2 + (__fdiv(($l11 + $l11), (3.0))), $l5, $l6, $l7, $l8);
do {
$t0 = (($l9 & 1) === 0);
if ($t0) { break 1; }
F2421::run($l0, $l3, $l4, $l5, $l6, $l7, $l8);
} while (false);
}
}
