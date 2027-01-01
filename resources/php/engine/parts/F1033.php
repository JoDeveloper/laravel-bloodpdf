<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1033 {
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
$l14 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
do {
if (($addr = $l1 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t1 = ($t0 <= (0.001));
if ($t1) { break 1; }
$t2 = __loadI328U((($l1 + 1464) & 0xFFFFFFFF));
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U((($l1 + 1488) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 2; }
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F508::run(($l6 + 48) & 0xFFFFFFFF, ($l1 + 1544) & 0xFFFFFFFF, $l3);
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
if (($addr = $l6 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t6;
$t7 = ($l10 !== 1);
if ($t7) { break 1; }
if (($addr = $l6 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = F1034::run($l1, \unpack('e', \pack('q', $t8))[1], $l4, $l5);
$l9 = \unpack('q', \pack('e', $t9))[1];
$l7 = 1;
} while (false);
F508::run(($l6 + 32) & 0xFFFFFFFF, ($l1 + 1568) & 0xFFFFFFFF, $l3);
$l11 = 0;
do {
if (($addr = $l6 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t10;
$t11 = ($l12 !== 1);
if ($t11) { break 1; }
if (($addr = $l6 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = F1034::run($l1, \unpack('e', \pack('q', $t12))[1], $l4, $l5);
$l8 = \unpack('q', \pack('e', $t13))[1];
$l11 = 1;
} while (false);
F508::run(($l6 + 16) & 0xFFFFFFFF, ($l1 + 1520) & 0xFFFFFFFF, $l2);
if (($addr = $l6 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = (int)(($t14 !== 1));
$l7 = ($l13) ? $l7 : 0;
do {
$t15 = $l13;
if ($t15) { break 1; }
$t16 = ($l10 !== 1);
if ($t16) { break 1; }
do {
$t17 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t23 = F509::run($t17, \unpack('e', \pack('q', $t18))[1], $t19, $t20, $t21, $t22);
$l3 = $t23;
$l14 = \unpack('e', \pack('q', $l9))[1];
$t24 = ($l3 > $l14);
if ($t24) { break 1; }
$t25 = ($l3 != $l3);
if ($t25) { break 1; }
do {
$t26 = ($l3 == $l14);
if ($t26) { break 1; }
$l14 = $l3;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ($l9 | (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
$l9 = \unpack('q', \pack('e', $l14))[1];
$l7 = 1;
} while (false);
F508::run($l6, ($l1 + 1496) & 0xFFFFFFFF, $l2);
do {
do {
do {
do {
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
$t29 = ($l12 === 1);
if ($t29) { break 2; }
$l11 = 0;
break 4;
} while (false);
$l11 = ($l7) ? 0 : $l11;
$t30 = ($l7 === 0);
if ($t30) { break 3; }
$t31 = ($l12 !== 1);
if ($t31) { break 3; }
break 2;
} while (false);
do {
$t32 = __loadI328U((($l1 + 3037) & 0xFFFFFFFF));
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t38 = F509::run($t32, \unpack('e', \pack('q', $t33))[1], $t34, $t35, $t36, $t37);
$l3 = $t38;
$l2 = \unpack('e', \pack('q', $l8))[1];
$t39 = ($l3 < $l2);
if ($t39) { break 1; }
$t40 = ($l3 != $l3);
if ($t40) { break 1; }
do {
$t41 = ($l3 == $l2);
if ($t41) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l2 = \unpack('e', \pack('q', ($l8 & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
$l8 = \unpack('q', \pack('e', $l2))[1];
$t42 = $l7;
if ($t42) { break 1; }
$l11 = 1;
break 2;
} while (false);
$l11 = 1;
$t43 = (((int)(((\unpack('e', \pack('q', $l8))[1]) < (\unpack('e', \pack('q', $l9))[1])))) === 0);
if ($t43) { break 1; }
$l8 = $l9;
} while (false);
__storeI64($l0 + 24, $l8);
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l9);
__storeI64($l0, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 64) & 0xFFFFFFFF;
}
}
