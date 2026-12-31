<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F117 {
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
$l1 = __sat_s64((($l0 * (1000.0)) + ((($l0 < (0.0))) ? (-0.5) : (0.5))));
} while (false);
return $l1;
}
}
