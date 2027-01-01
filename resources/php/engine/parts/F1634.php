<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1634 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l13 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
F1625::run(($l13 + 72) & 0xFFFFFFFF, $l1, $l2, $l3, 0, 1);
$l14 = 0.0;
F142::run(($l13 + 40) & 0xFFFFFFFF, $l4, 0.0);
F507::run(($l13 + 8) & 0xFFFFFFFF, $l4, 0.0);
if (($addr = $l13 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l13 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t0 + $t1) + $l10;
$l16 = 0.0;
do {
if (($addr = $l13 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t2;
$t3 = (((int)(($l17 >= (0.0)))) === 0);
if ($t3) { break 1; }
$l16 = $l17;
$t4 = ($l17 != (0.0));
if ($t4) { break 1; }
$l16 = 0.0;
} while (false);
$l17 = $l15 + $l9;
do {
if (($addr = $l13 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t5;
$t6 = (((int)(($l15 >= (0.0)))) === 0);
if ($t6) { break 1; }
$l14 = $l15;
$t7 = ($l15 != (0.0));
if ($t7) { break 1; }
$l14 = 0.0;
} while (false);
$l15 = 0.0;
do {
if (($addr = $l13 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $l16 + $l14;
$l14 = ($t8 - $l17) - $l16;
$t9 = (((int)(($l14 >= (0.0)))) === 0);
if ($t9) { break 1; }
$l15 = $l14;
$t10 = ($l14 != (0.0));
if ($t10) { break 1; }
$l15 = 0.0;
} while (false);
$l14 = $l15;
do {
if (($addr = $l13 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = ($t11 - $l17) - $l16;
$t12 = ($l15 > $l17);
if ($t12) { break 1; }
$l14 = $l15;
$t13 = ($l17 != $l17);
if ($t13) { break 1; }
do {
$t14 = ($l15 == $l17);
if ($t14) { break 1; }
$l14 = $l17;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$l18 = 0;
$l19 = 0;
do {
do {
do {
do {
do {
do {
do {
if (($addr = $l5 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = ($t15 + 4294967291) & 0xFFFFFFFF;
if ($t16 === 0) { break 5; } elseif ($t16 === 1) { break 1; } elseif ($t16 === 2) { break 2; } elseif ($t16 === 3) { break 3; } else { break 7; }
} while (false);
$l19 = \unpack('q', \pack('e', $l14))[1];
break 5;
} while (false);
$l17 = 0.0;
do {
$t17 = __loadI328U((($l4 + 1680) & 0xFFFFFFFF));
$t18 = __loadI328U((($l4 + 1632) & 0xFFFFFFFF));
$l16 = (($l6 - (($t17) ? $l12 : (0.0))) - (($t18) ? $l11 : (0.0))) - ($l9 + ($l10 + ($l8 + $l7)));
$t19 = (((int)(($l16 >= (0.0)))) === 0);
if ($t19) { break 1; }
$l17 = $l16;
$t20 = ($l16 != (0.0));
if ($t20) { break 1; }
$l17 = 0.0;
} while (false);
do {
$t21 = ($l15 > $l17);
if ($t21) { break 1; }
do {
$t22 = ($l15 == $l17);
if ($t22) { break 1; }
$l15 = $l17;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$t23 = ($l15 < $l14);
if ($t23) { break 3; }
$t24 = ($l14 != $l14);
if ($t24) { break 3; }
$t25 = ($l15 != $l14);
if ($t25) { break 2; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
break 3;
} while (false);
do {
$t26 = __loadI328U((($l4 + 3037) & 0xFFFFFFFF));
if (($addr = $l5) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t29 = F509::run($t26, $t27 + ($l6 * (__fdiv($t28, (100.0)))), $l7, $l8, $l9, $l10);
$l17 = $t29;
$t30 = ($l15 > $l17);
if ($t30) { break 1; }
$t31 = ($l17 != $l17);
if ($t31) { break 1; }
do {
$t32 = ($l15 == $l17);
if ($t32) { break 1; }
$l15 = $l17;
break 2;
} while (false);
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) & (\unpack('q', \pack('e', $l15))[1]))))[1];
} while (false);
$t33 = ($l15 < $l14);
if ($t33) { break 2; }
$t34 = ($l14 != $l14);
if ($t34) { break 2; }
$t35 = ($l15 != $l14);
if ($t35) { break 1; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l15))[1]))))[1];
break 2;
} while (false);
$l15 = $l14;
} while (false);
$l19 = \unpack('q', \pack('e', $l15))[1];
} while (false);
$l18 = 1;
} while (false);
__storeI64($l0 + 8, $l19);
__storeI64($l0, $l18);
$__bloodpdfEngineG0 = ($l13 + 112) & 0xFFFFFFFF;
}
}
