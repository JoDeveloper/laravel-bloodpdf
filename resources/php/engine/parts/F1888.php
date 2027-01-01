<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1888 {
public static function run($l0, $l1, $l2, $l3) {
$l4 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l4 = 0.0;
$l5 = sqrt(((($l0 * $l0) + ($l1 * $l1)) * (($l2 * $l2) + ($l3 * $l3))));
if ((($l5 <= (1.0E-12)))) { goto B5; }
$l5 = (namespace\f374(namespace\__fdiv((($l0 * $l2) + ($l1 * $l3)), $l5), -1.0, 1.0));
$l4 = \abs($l5);
$l6 = \unpack('q', \pack('e', $l4))[1];
if ((namespace\__ltu64($l6, 4607182418800017408))) { goto B10; }
if ((!namespace\__ltu64(9218868437227405312, $l6))) { goto B17; }
$l4 = $l5;
goto B9;
B17:
$l4 = (($l6 === 4607182418800017408)) ? ((($l5 > (0.0))) ? (0.0) : (3.141592653589793)) : (NAN);
goto B9;
B10:
if ((namespace\__ltu64(4602678819172646911, $l6))) { goto B26; }
$l4 = 1.5707963267948966;
if ((namespace\__ltu64($l6, 4368491638549381120))) { goto B9; }
$t6 = F1890::run($l5 * $l5);
$l4 = (((6.123233995736766E-17) - ($l5 * $t6)) - $l5) + (1.5707963267948966);
goto B9;
B26:
$l7 = ((1.0) - $l4) * (0.5);
$l8 = sqrt($l7);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & -4294967296)))[1];
$t7 = F1890::run($l7);
$l7 = (namespace\__fdiv(($l7 - ($l4 * $l4)), ($l8 + $l4))) + ($l8 * $t7);
$l4 = (($l5 < (0.0))) ? ((1.5707963267948966) - (($l7 + (-6.123233995736766E-17)) + $l4)) : ($l7 + $l4);
$l4 = $l4 + $l4;
B9:
$l4 = ((($l0 * $l3) < ($l1 * $l2))) ? (-$l4) : $l4;
B5:
return $l4;
}
}
