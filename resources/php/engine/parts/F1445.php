<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1445 {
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
$t2 = F157::run(($l0 * (10000.0)) + ((($l0 < (0.0))) ? (-0.5) : (0.5)), 400000000000000.0);
$t3 = F152::run(-400000000000000.0, $t2);
$l1 = __sat_s64($t3);
} while (false);
return $l1;
}
}
