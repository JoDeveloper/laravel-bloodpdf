<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F900 {
public static function run($l0, $l1) {
$l2 = 0.0;
do {
$l2 = \abs($l1);
$t0 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l2))[1]));
if ($t0) { break 1; }
$t1 = ($l2 == (INF));
if ($t1) { break 1; }
$l0 = ((($l1 < (-1000000000.0))) ? -1024000000000 : (__sat_s64((((($l1 > (1000000000.0))) ? (1000000000.0) : $l1) * (1024.0))))) ^ $l0;
} while (false);
return __mul64($l0, 1099511628211);
}
}
