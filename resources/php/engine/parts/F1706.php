<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1706 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
$t0 = __loadF64($l1 + 2752);
$t1 = ($t0 <= (0.001));
if ($t1) { break 1; }
$t2 = __loadI328U((($l1 + 1336) & 0xFFFFFFFF));
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U((($l1 + 1360) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F197::run(($l6 + 48) & 0xFFFFFFFF, ($l1 + 1416) & 0xFFFFFFFF, $l3);
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t6 = __loadI64($l6 + 48);
$l10 = $t6;
$t7 = ($l10 !== 1);
if ($t7) { break 1; }
$t8 = __loadI64($l6 + 56);
$t9 = F198::run($l1, \unpack('e', \pack('q', $t8))[1], $l4, $l5);
$l9 = \unpack('q', \pack('e', $t9))[1];
$l7 = 1;
} while (false);
F197::run(($l6 + 32) & 0xFFFFFFFF, ($l1 + 1440) & 0xFFFFFFFF, $l3);
$l11 = 0;
do {
$t10 = __loadI64($l6 + 32);
$l12 = $t10;
$t11 = ($l12 !== 1);
if ($t11) { break 1; }
$t12 = __loadI64($l6 + 40);
$t13 = F198::run($l1, \unpack('e', \pack('q', $t12))[1], $l4, $l5);
$l8 = \unpack('q', \pack('e', $t13))[1];
$l11 = 1;
} while (false);
F197::run(($l6 + 16) & 0xFFFFFFFF, ($l1 + 1392) & 0xFFFFFFFF, $l2);
$t14 = __loadI64($l6 + 16);
$l13 = (int)(($t14 !== 1));
$l7 = ($l13) ? $l7 : 0;
do {
$t15 = $l13;
if ($t15) { break 1; }
$t16 = ($l10 !== 1);
if ($t16) { break 1; }
$t17 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t18 = __loadI64($l6 + 24);
$t19 = __loadF64($l4 + 8);
$t20 = __loadF64($l4 + 24);
$t21 = __loadF64($l5 + 8);
$t22 = __loadF64($l5 + 24);
$t23 = F151::run($t17, \unpack('e', \pack('q', $t18))[1], $t19, $t20, $t21, $t22);
$t24 = F54::run(\unpack('e', \pack('q', $l9))[1], $t23);
$l9 = \unpack('q', \pack('e', $t24))[1];
$l7 = 1;
} while (false);
F197::run($l6, ($l1 + 1368) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
$t25 = __loadI64($l6);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$l11 = 1;
$t27 = ($l12 === 1);
if ($t27) { break 2; }
$l11 = 0;
break 4;
} while (false);
$l11 = ($l7) ? 0 : $l11;
$t28 = ($l7 === 0);
if ($t28) { break 3; }
$t29 = ($l12 === 1);
if ($t29) { break 2; }
break 3;
} while (false);
$t30 = __loadI328U((($l1 + 2853) & 0xFFFFFFFF));
$t31 = __loadI64($l6 + 8);
$t32 = __loadF64($l4 + 8);
$t33 = __loadF64($l4 + 24);
$t34 = __loadF64($l5 + 8);
$t35 = __loadF64($l5 + 24);
$t36 = F151::run($t30, \unpack('e', \pack('q', $t31))[1], $t32, $t33, $t34, $t35);
$t37 = F55::run(\unpack('e', \pack('q', $l8))[1], $t36);
$l8 = \unpack('q', \pack('e', $t37))[1];
$t38 = ($l7 === 0);
if ($t38) { break 2; }
} while (false);
$l8 = (((\unpack('e', \pack('q', $l8))[1]) < (\unpack('e', \pack('q', $l9))[1]))) ? $l9 : $l8;
$l11 = 1;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l9);
__storeI64($l0, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
