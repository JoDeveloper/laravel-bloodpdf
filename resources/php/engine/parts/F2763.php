<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2763 {
public static function run($l0, $l1) {
$l2 = 0.0;
$l3 = 0.0;
$l4 = 0;
$l2 = 1.0;
do {
do {
$t0 = ($l0 == (1.0));
if ($t0) { break 1; }
$t1 = ($l1 == (0.0));
if ($t1) { break 1; }
do {
do {
$t2 = ((int)(($l0 != $l0))) | ((int)(($l1 != $l1)));
if ($t2) { break 1; }
$t3 = ($l1 != (1.0));
if ($t3) { break 2; }
$s0 = $l0;
return $s0;
} while (false);
$s0 = $l0 + $l1;
return $s0;
} while (false);
$l2 = 0.0;
do {
$t4 = ($l0 != (0.0));
if ($t4) { break 1; }
$l3 = INF;
do {
$t5 = ((\unpack('q', \pack('e', $l0))[1]) === 0);
if ($t5) { break 1; }
$t6 = F2764::run($l1);
$l4 = $t6 & 1;
$l2 = ($l4) ? (-0.0) : (0.0);
$l3 = ($l4) ? (-INF) : (INF);
} while (false);
$s0 = (($l1 < (0.0))) ? $l3 : $l2;
return $s0;
} while (false);
do {
$t7 = ($l0 < (0.0));
if ($t7) { break 1; }
$t8 = F2765::run($l0, $l1);
$s0 = $t8;
return $s0;
} while (false);
$t9 = ((\abs($l1)) == (INF));
if ($t9) { break 2; }
do {
$t10 = ($l0 != (-INF));
if ($t10) { break 1; }
$t11 = F2764::run($l1);
$l4 = $t11 & 1;
$s0 = (($l1 > (0.0))) ? (($l4) ? (-INF) : (INF)) : (($l4) ? (-0.0) : (0.0));
return $s0;
} while (false);
do {
$t12 = ((__ftrunc($l1)) == $l1);
if ($t12) { break 1; }
$s0 = NAN;
return $s0;
} while (false);
$t13 = F2765::run(-$l0, $l1);
$l0 = $t13;
$t14 = F2764::run($l1);
$l2 = ($t14 & 1) ? (-$l0) : $l0;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
do {
$t15 = ($l0 != (-1.0));
if ($t15) { break 1; }
$s0 = 1.0;
return $s0;
} while (false);
$t16 = F2765::run(-$l0, $l1);
return $t16;
}
}
