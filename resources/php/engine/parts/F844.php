<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F844 {
public static function run($l0, $l1) {
$l2 = 0.0;
do {
$l2 = \abs($l1);
$t0 = __ltu64(9218868437227405312, (\unpack('q', \pack('e', $l2))[1]));
if ($t0) { break 1; }
$t1 = ($l2 == (INF));
if ($t1) { break 1; }
$t2 = F372::run($l1, -1000000000.0, 1000000000.0);
$l0 = (__sat_s64(($t2 * (1024.0)))) ^ $l0;
} while (false);
return (\is_int($v64 = $l0 * 1099511628211) ? $v64 : __mul64($l0, 1099511628211));
}
}
