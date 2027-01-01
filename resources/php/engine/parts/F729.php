<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F729 {
public static function run($l0, $l1) {
$l2 = 0.0;
do {
$l2 = \abs($l1);
$t0 = ($l2 < (100000000.0));
if ($t0) { break 1; }
do {
do {
$t1 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l2))[1]));
if ($t1) { break 1; }
$t2 = ($l2 != (INF));
if ($t2) { break 2; }
} while (false);
F99::run($l0, 48);
return;
} while (false);
F902::run($l0, $l1, 1000.0, 1000, 100, 1);
return;
} while (false);
F1630::run($l0, __sat_s64((($l1 * (1000.0)) + ((($l1 < (0.0))) ? (-0.5) : (0.5)))));
}
}
