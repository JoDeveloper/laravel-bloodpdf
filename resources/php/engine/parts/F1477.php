<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1477 {
public static function run($l0) {
$l1 = 0;
$l2 = 0.0;
$l1 = 0;
do {
$l2 = \abs($l0);
$t0 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l2))[1]));
if ($t0) { break 1; }
$t1 = ($l2 == (INF));
if ($t1) { break 1; }
$l2 = -400000000000000.0;
do {
$l0 = ($l0 * (10000.0)) + ((($l0 < (0.0))) ? (-0.5) : (0.5));
$l0 = (($l0 < (400000000000000.0))) ? $l0 : (400000000000000.0);
$t2 = ($l0 < (-400000000000000.0));
if ($t2) { break 1; }
$l2 = $l0;
$t3 = ($l0 != (-400000000000000.0));
if ($t3) { break 1; }
$l2 = -400000000000000.0;
} while (false);
$l1 = __sat_s64($l2);
} while (false);
return $l1;
}
}
