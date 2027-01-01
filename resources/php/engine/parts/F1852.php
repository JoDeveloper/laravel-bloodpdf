<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1852 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l4 = 0.0;
do {
$l5 = sqrt(((($l0 * $l0) + ($l1 * $l1)) * (($l2 * $l2) + ($l3 * $l3))));
$t0 = ($l5 <= (1.0E-12));
if ($t0) { break 1; }
do {
do {
$t1 = F375::run(__fdiv((($l0 * $l2) + ($l1 * $l3)), $l5), -1.0, 1.0);
$l5 = $t1;
$l4 = \abs($l5);
$l6 = \unpack('q', \pack('e', $l4))[1];
$t2 = __ltu64($l6, 4607182418800017408);
if ($t2) { break 1; }
do {
$t3 = !__ltu64(9218868437227405312, $l6);
if ($t3) { break 1; }
$l4 = $l5;
break 3;
} while (false);
$l4 = (($l6 === 4607182418800017408)) ? ((($l5 > (0.0))) ? (0.0) : (3.141592653589793)) : (NAN);
break 2;
} while (false);
do {
$t4 = __ltu64(4602678819172646911, $l6);
if ($t4) { break 1; }
$l4 = 1.5707963267948966;
$t5 = __ltu64($l6, 4368491638549381120);
if ($t5) { break 2; }
$t6 = F1854::run($l5 * $l5);
$l4 = (((6.123233995736766E-17) - ($l5 * $t6)) - $l5) + (1.5707963267948966);
break 2;
} while (false);
$l7 = ((1.0) - $l4) * (0.5);
$l8 = sqrt($l7);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & -4294967296)))[1];
$t7 = F1854::run($l7);
$l7 = (__fdiv(($l7 - ($l4 * $l4)), ($l8 + $l4))) + ($l8 * $t7);
$l4 = (($l5 < (0.0))) ? ((1.5707963267948966) - (($l7 + (-6.123233995736766E-17)) + $l4)) : ($l7 + $l4);
$l4 = $l4 + $l4;
} while (false);
$l4 = ((($l0 * $l3) < ($l1 * $l2))) ? (-$l4) : $l4;
} while (false);
return $l4;
}
}
