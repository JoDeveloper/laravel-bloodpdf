<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1967 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0.0;
$l8 = 0.0;
$l7 = 0.0;
do {
do {
$t0 = (((int)(($l1 <= (0.0)))) === 0);
if ($t0) { break 1; }
$l8 = 0.0;
$t1 = ($l2 <= (0.0));
if ($t1) { break 2; }
} while (false);
do {
do {
do {
$t2 = (((int)(($l1 <= (0.0)))) === 0);
if ($t2) { break 1; }
do {
$l8 = $l2 + (1.0);
$t3 = ($l8 > $l4);
if ($t3) { break 1; }
$t4 = ($l4 != $l4);
if ($t4) { break 1; }
do {
$t5 = ($l8 == $l4);
if ($t5) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
} while (false);
$t6 = ($l6 < $l8);
if ($t6) { break 2; }
$t7 = ($l8 != $l8);
if ($t7) { break 2; }
$t8 = ($l6 != $l8);
if ($t8) { break 3; }
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
break 3;
} while (false);
do {
do {
do {
$t9 = (((int)(($l2 <= (0.0)))) === 0);
if ($t9) { break 1; }
do {
$l7 = $l1 + (1.0);
$t10 = ($l7 > $l3);
if ($t10) { break 1; }
$t11 = ($l3 != $l3);
if ($t11) { break 1; }
do {
$t12 = ($l7 == $l3);
if ($t12) { break 1; }
$l7 = $l3;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l3))[1]) & (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
$t13 = ($l5 < $l7);
if ($t13) { break 2; }
$t14 = ($l7 != $l7);
if ($t14) { break 2; }
$t15 = ($l5 != $l7);
if ($t15) { break 3; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l7))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
break 3;
} while (false);
do {
$l7 = __fdiv($l5, $l1);
$l8 = __fdiv($l6, $l2);
$t16 = ($l7 < $l8);
if ($t16) { break 1; }
$t17 = ($l8 != $l8);
if ($t17) { break 1; }
do {
$t18 = ($l7 == $l8);
if ($t18) { break 1; }
$l7 = $l8;
break 2;
} while (false);
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l7))[1]))))[1];
} while (false);
$l8 = $l2 * $l7;
$l7 = $l1 * $l7;
break 5;
} while (false);
$l7 = $l5;
} while (false);
$l8 = 0.0;
break 3;
} while (false);
$l8 = $l6;
} while (false);
$l7 = 0.0;
} while (false);
__storeF64($l0, $l7);
__storeF64($l0 + 8, $l8);
}
}
