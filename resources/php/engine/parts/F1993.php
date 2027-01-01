<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1993 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l4 = $l2;
do {
$t0 = ($l2 > $l3);
if ($t0) { break 1; }
$l4 = $l2;
$t1 = ($l3 != $l3);
if ($t1) { break 1; }
$l4 = $l3;
$t2 = ($l2 != $l3);
if ($t2) { break 1; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
$l5 = $l1;
do {
$t3 = ($l1 > $l4);
if ($t3) { break 1; }
$l5 = $l1;
$t4 = ($l4 != $l4);
if ($t4) { break 1; }
do {
$t5 = ($l1 == $l4);
if ($t5) { break 1; }
$l5 = $l4;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
$l4 = $l2;
do {
$l6 = (int)(($l2 < $l3));
$t6 = $l6;
if ($t6) { break 1; }
$l4 = $l2;
$t7 = ($l3 != $l3);
if ($t7) { break 1; }
$l4 = $l3;
$t8 = ($l2 != $l3);
if ($t8) { break 1; }
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) | (\unpack('q', \pack('e', $l2))[1]))))[1];
} while (false);
$l7 = $l1;
do {
$t9 = ($l1 < $l4);
if ($t9) { break 1; }
$l7 = $l1;
$t10 = ($l4 != $l4);
if ($t10) { break 1; }
do {
$t11 = ($l1 == $l4);
if ($t11) { break 1; }
$l7 = $l4;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) | (\unpack('q', \pack('e', $l1))[1]))))[1];
} while (false);
$l8 = $l5 + $l7;
$l9 = $l8 * (0.5);
$l4 = 0.0;
$l10 = 0.0;
do {
$l11 = $l5 - $l7;
$t12 = ($l11 <= (1.0E-10));
if ($t12) { break 1; }
$l4 = (($l9 > (0.5))) ? (((2.0) - $l5) - $l7) : $l8;
do {
do {
$t13 = ($l5 != $l1);
if ($t13) { break 1; }
$l3 = (($l6) ? (6.0) : (0.0)) + (__fdiv(($l2 - $l3), $l11));
break 2;
} while (false);
do {
$t14 = ($l5 != $l2);
if ($t14) { break 1; }
$l3 = (__fdiv(($l3 - $l1), $l11)) + (2.0);
break 2;
} while (false);
$l3 = (__fdiv(($l1 - $l2), $l11)) + (4.0);
} while (false);
$l10 = __fdiv($l11, $l4);
$t15 = F22::run($l3 * (60.0), 360.0);
$l4 = $t15;
$t16 = (((int)(($l4 < (0.0)))) === 0);
if ($t16) { break 1; }
$l4 = $l4 + (360.0);
$t17 = ($l4 != (360.0));
if ($t17) { break 1; }
$l4 = 0.0;
} while (false);
__storeF64($l0 + 16, $l9);
__storeF64($l0, $l4);
__storeF64($l0 + 8, $l10);
}
}
