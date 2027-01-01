<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2756 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = ((int)(($l1 != $l1))) | ((int)(($l0 != $l0)));
if ($t0) { break 1; }
$l2 = \unpack('q', \pack('e', $l0))[1];
do {
$t1 = (((int)(($l1 > (0.0)))) === 0);
if ($t1) { break 1; }
do {
do {
$t2 = ($l1 != (INF));
if ($t2) { break 1; }
$t3 = ((\abs($l0)) == (INF));
if ($t3) { break 2; }
} while (false);
$t4 = F2755::run(__fdiv($l0, $l1));
$s0 = $t4;
return $s0;
} while (false);
$s0 = (($l2 > -1)) ? (0.7853981633974483) : (-0.7853981633974483);
return $s0;
} while (false);
$t5 = ($l1 < (0.0));
if ($t5) { break 2; }
do {
$t6 = ($l0 != (0.0));
if ($t6) { break 1; }
$l3 = (int)(($l2 > -1));
$s0 = (((\unpack('q', \pack('e', $l1))[1]) < 0)) ? (($l3) ? (3.141592653589793) : (-3.141592653589793)) : (($l3) ? (0.0) : (-0.0));
return $s0;
} while (false);
$s0 = (($l2 > -1)) ? (1.5707963267948966) : (-1.5707963267948966);
return $s0;
} while (false);
$s0 = $l0 + $l1;
return $s0;
} while (false);
do {
do {
do {
$t7 = ($l1 != (-INF));
if ($t7) { break 1; }
$t8 = ((\abs($l0)) == (INF));
if ($t8) { break 2; }
} while (false);
$t9 = F2755::run(__fdiv($l0, $l1));
$l1 = $t9;
$t10 = ($l2 > -1);
if ($t10) { break 2; }
$s0 = $l1 + (-3.141592653589793);
return $s0;
} while (false);
$s0 = (($l2 > -1)) ? (2.356194490192345) : (-2.356194490192345);
return $s0;
} while (false);
return $l1 + (3.141592653589793);
}
}
