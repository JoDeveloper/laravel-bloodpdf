<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1950 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$l3 = __add64($l0, -1023);
$t0 = __ltu64(52, $l3);
if ($t0) { break 1; }
$t1 = (((int)(((($l1 << (12 & 63)) << ($l3 & 63)) === 0))) === 0);
if ($t1) { break 1; }
$l2 = __shru64(($l1 | 4503599627370496), (__sub64(1075, $l0)));
} while (false);
return $l2;
}
}
