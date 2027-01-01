<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1480 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t1;
if (($addr = $l6 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t2;
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t3;
$l17 = (($l13 + $l14) + $l15) + $l16;
do {
do {
$t4 = (($l9 & 255) !== 1);
if ($t4) { break 1; }
$l13 = 0.0;
do {
$l7 = $l10 - $l17;
$t5 = (((int)(($l7 >= (0.0)))) === 0);
if ($t5) { break 1; }
$l13 = $l7;
$t6 = ($l7 != (0.0));
if ($t6) { break 1; }
$l13 = 0.0;
} while (false);
$l17 = $l17 + $l13;
break 2;
} while (false);
$t7 = __loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$l18 = $t7;
$t8 = __loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$l19 = $t8;
if (($addr = $l11 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t9;
if (($addr = $l11 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t10;
F1633::run(($l12 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, ($l4 + 1448) & 0xFFFFFFFF, $l7, $l14, $l13, $l16, $l15, $l20, $l21);
do {
do {
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t11 !== 1);
if ($t12) { break 1; }
if (($addr = $l12 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = \unpack('e', \pack('q', $t13))[1];
break 2;
} while (false);
do {
if (($addr = $l4 + 2928) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l22 = $t14;
$t15 = (((int)(($l22 > (0.001)))) === 0);
if ($t15) { break 1; }
F508::run($l12, ($l4 + 1472) & 0xFFFFFFFF, $l8);
if (($addr = $l12) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = F1721::run($l4, \unpack('e', \pack('q', $t18))[1], $l8, $l5, $l6);
$l10 = $t19;
break 2;
} while (false);
$l10 = 0.0;
do {
$l23 = (($l7 - (($l19 & 255) ? $l21 : (0.0))) - (($l18 & 255) ? $l20 : (0.0))) - $l17;
$t20 = (((int)(($l23 >= (0.0)))) === 0);
if ($t20) { break 1; }
$l10 = $l23;
$t21 = ($l23 != (0.0));
if ($t21) { break 1; }
$l10 = 0.0;
} while (false);
$t22 = (((int)(($l22 > (0.001)))) === 0);
if ($t22) { break 1; }
$t23 = __loadI328U((($l4 + 1488) & 0xFFFFFFFF));
$t24 = $t23;
if ($t24) { break 1; }
F1033::run(($l12 + 32) & 0xFFFFFFFF, $l4, $l7, $l8, $l5, $l6);
if (($addr = $l12 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t25;
do {
if (($addr = $l12 + 48) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t26 !== 1);
if ($t27) { break 1; }
if (($addr = $l12 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t28;
$t29 = ($l10 < $l8);
if ($t29) { break 1; }
$t30 = ($l8 != $l8);
if ($t30) { break 1; }
do {
$t31 = ($l10 == $l8);
if ($t31) { break 1; }
$l10 = $l8;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) | (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$t32 = (($l5 & 255) !== 1);
if ($t32) { break 1; }
if (($addr = $l12 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t33;
$t34 = ($l10 > $l8);
if ($t34) { break 1; }
$t35 = ($l8 != $l8);
if ($t35) { break 1; }
do {
$t36 = ($l10 == $l8);
if ($t36) { break 1; }
$l10 = $l8;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l8))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$t37 = F1533::run($l1, $l2, $l3, $l4, $l10, $l7, $l14, $l13, $l16, $l15, $l20, $l21);
$l13 = $t37;
$l17 = $l17 + $l13;
$t38 = $l9 & 255;
if ($t38) { break 1; }
F511::run((int)((($l19 & 255) === 0)), (int)((($l18 & 255) === 0)), $l7, $l17, $l11);
} while (false);
__storeF64($l0 + 8, $l17);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
