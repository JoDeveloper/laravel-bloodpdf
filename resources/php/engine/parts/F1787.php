<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1787 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l1 + 4294967240) & 0xFFFFFFFF;
$l4 = 1.0E+18;
$l5 = -1.0E+18;
$l6 = 0;
$l7 = 0;
$l8 = -1.0E+18;
$l9 = 1.0E+18;
break 2;
} while (false);
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = $l5;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ($l3 + (__mul32((($l7 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l2 === $l7);
if ($t1) { break 4; }
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : __add64($l7, 1));
do {
$l1 = ($l1 + 56) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 1; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { continue 2; } else { break 1; }
} while (false);
break;
}
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t4;
$l5 = (($l11 > $l10)) ? $l11 : $l10;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t5;
$l8 = (($l12 > $l8)) ? $l12 : $l8;
$l4 = (($l11 < $l4)) ? $l11 : $l4;
$l9 = (($l12 < $l9)) ? $l12 : $l9;
$l6 = 1;
continue 4;
} while (false);
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t6;
$l5 = $l11;
do {
if (($addr = $l1 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t7;
$t8 = ($l11 < $l13);
if ($t8) { break 1; }
$l5 = $l11;
$t9 = ($l13 != $l13);
if ($t9) { break 1; }
$l5 = $l13;
$t10 = ($l11 != $l13);
if ($t10) { break 1; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) | (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
$l14 = $l12;
do {
$t12 = ($l12 < $l5);
if ($t12) { break 1; }
$l14 = $l12;
$t13 = ($l5 != $l5);
if ($t13) { break 1; }
do {
$t14 = ($l12 == $l5);
if ($t14) { break 1; }
$l14 = $l5;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) | (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
do {
$t15 = ($l9 < $l14);
if ($t15) { break 1; }
$t16 = ($l14 != $l14);
if ($t16) { break 1; }
do {
$t17 = ($l9 == $l14);
if ($t17) { break 1; }
$l9 = $l14;
break 2;
} while (false);
$l9 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) | (\unpack('q', \pack('e', $l9))[1]))))[1];
} while (false);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t18;
$l15 = $l14;
do {
if (($addr = $l1 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t19;
$t20 = ($l14 < $l16);
if ($t20) { break 1; }
$l15 = $l14;
$t21 = ($l16 != $l16);
if ($t21) { break 1; }
$l15 = $l16;
$t22 = ($l14 != $l16);
if ($t22) { break 1; }
$l15 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l5 = $t23;
$l17 = $l5;
do {
$t24 = ($l5 < $l15);
if ($t24) { break 1; }
$l17 = $l5;
$t25 = ($l15 != $l15);
if ($t25) { break 1; }
do {
$t26 = ($l5 == $l15);
if ($t26) { break 1; }
$l17 = $l15;
break 2;
} while (false);
$l17 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l15))[1]) | (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
do {
$t27 = ($l4 < $l17);
if ($t27) { break 1; }
$t28 = ($l17 != $l17);
if ($t28) { break 1; }
do {
$t29 = ($l4 == $l17);
if ($t29) { break 1; }
$l4 = $l17;
break 2;
} while (false);
$l4 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l17))[1]) | (\unpack('q', \pack('e', $l4))[1]))))[1];
} while (false);
do {
$t30 = ($l11 > $l13);
if ($t30) { break 1; }
$t31 = ($l13 != $l13);
if ($t31) { break 1; }
do {
$t32 = ($l11 == $l13);
if ($t32) { break 1; }
$l11 = $l13;
break 2;
} while (false);
$l11 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l11))[1]))))[1];
} while (false);
do {
$t33 = ($l12 > $l11);
if ($t33) { break 1; }
$t34 = ($l11 != $l11);
if ($t34) { break 1; }
do {
$t35 = ($l12 == $l11);
if ($t35) { break 1; }
$l12 = $l11;
break 2;
} while (false);
$l12 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l12))[1]))))[1];
} while (false);
do {
$t36 = ($l8 > $l12);
if ($t36) { break 1; }
$t37 = ($l12 != $l12);
if ($t37) { break 1; }
do {
$t38 = ($l8 == $l12);
if ($t38) { break 1; }
$l8 = $l12;
break 2;
} while (false);
$l8 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l12))[1]) & (\unpack('q', \pack('e', $l8))[1]))))[1];
} while (false);
do {
$t39 = ($l14 > $l16);
if ($t39) { break 1; }
$t40 = ($l16 != $l16);
if ($t40) { break 1; }
do {
$t41 = ($l14 == $l16);
if ($t41) { break 1; }
$l14 = $l16;
break 2;
} while (false);
$l14 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
do {
$t42 = ($l5 > $l14);
if ($t42) { break 1; }
$t43 = ($l14 != $l14);
if ($t43) { break 1; }
do {
$t44 = ($l5 == $l14);
if ($t44) { break 1; }
$l5 = $l14;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l14))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$l6 = 1;
$t45 = ($l10 > $l5);
if ($t45) { continue 1; }
$t46 = ($l5 != $l5);
if ($t46) { continue 1; }
break;
}
$l6 = 1;
$t47 = ($l10 != $l5);
if ($t47) { continue 2; }
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l5))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
continue 2;
} while (false);
break;
}
do {
$t48 = $l6 & 1;
if ($t48) { break 1; }
__storeI64($l0 + 24, 0);
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
return;
} while (false);
__storeF64($l0 + 8, $l4);
__storeF64($l0, $l9);
__storeF64($l0 + 24, $l10 - $l4);
__storeF64($l0 + 16, $l8 - $l9);
}
}
