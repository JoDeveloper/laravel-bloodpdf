<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1376 {
public static function run($l0, $l1, $l2) {
$l3 = 0.0;
$l4 = 0;
$l3 = 1.0E-6;
do {
$l2 = $l2 - $l1;
$t0 = ($l2 < (1.0E-6));
if ($t0) { break 1; }
$l4 = \unpack('q', \pack('e', $l2))[1];
$t1 = __ltu64(9218868437227405312, ($l4 & 9223372036854775807));
if ($t1) { break 1; }
$l3 = (($l2 > (1.0E-6))) ? $l2 : (\unpack('e', \pack('q', ($l4 & 4517329193108106637)))[1]);
} while (false);
$l1 = __fdiv(($l0 - $l1), $l3);
$l2 = \floor(((((($l1 > (1.0))) ? (1.0) : $l1) * (65535.0)) + (0.5)));
return (($l1 < (0.0))) ? 0 : ((($l2 != $l2)) ? 0 : (__sat_u32((__fmin((__fmax($l2, (0.0))), (65535.0))))));
}
}
