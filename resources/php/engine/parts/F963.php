<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F963 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
if (($addr = $l10) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = $t0;
$l14 = ($l13 + 8) & 0xFFFFFFFF;
if (($addr = $l10 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = $t1;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t2;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l17 = $t3;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t4;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t5;
if (($addr = $l2 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t6;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t7;
$l22 = 0;
$l23 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l14 + (__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t8 = ($l15 === $l22);
if ($t8) { break 2; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t9;
$l25 = ($l2 + 40) & 0xFFFFFFFF;
$l2 = $l25;
$t10 = ($l23 > $l24);
if ($t10) { continue 1; }
$l2 = $l25;
$t11 = ($l24 != $l24);
if ($t11) { continue 1; }
break;
}
$l23 = (($l23 == $l24)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) & (\unpack('q', \pack('e', $l23))[1]))))[1]) : $l24;
continue 2;
} while (false);
break;
}
$l26 = ($l18 + $l17) + $l16;
$l24 = $l21 + $l20;
do {
$l27 = (($l15 === 0)) ? 1298688 : $l13;
$t12 = F964::run($l27, $l15, $l4, $l9);
$l16 = $t12;
$t13 = ($l16 > $l23);
if ($t13) { break 1; }
$t14 = ($l23 != $l23);
if ($t14) { break 1; }
do {
$t15 = ($l16 == $l23);
if ($t15) { break 1; }
$l16 = $l23;
break 2;
} while (false);
$l16 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l23))[1]) & (\unpack('q', \pack('e', $l16))[1]))))[1];
} while (false);
$l18 = $l24 + $l19;
$l28 = (($l26 < (1.0))) ? (1.0) : ((($l26 != $l26)) ? (1.0) : $l26);
$l14 = ($l13 + 24) & 0xFFFFFFFF;
$l29 = $l5 + $l6;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l16;
$t16 = ($l13 === 32);
if ($t16) { break 2; }
F965::run(($l12 + 8) & 0xFFFFFFFF, $l27, $l15, $l5, $l6, $l9, $l9 + $l28);
do {
do {
if (($addr = $l12 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l23 = $t17;
if (($addr = $l12 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t18;
$t19 = ((($l23 - $l24) + (0.5)) >= $l18);
if ($t19) { break 1; }
$t20 = ($l24 != $l5);
if ($t20) { break 2; }
$t21 = ($l23 != $l29);
if ($t21) { break 2; }
} while (false);
do {
$t22 = (($l3 & 255) !== 1);
if ($t22) { break 1; }
$l5 = $l20 + $l24;
break 4;
} while (false);
$l5 = ($l23 - $l19) - $l21;
break 3;
} while (false);
$l23 = $l9 + (0.1);
$l16 = $l9 + (1000000000.0);
$l22 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l14 + (__mul32((($l22 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l15 === $l22);
if ($t23) { break 2; }
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : __add64($l22, 1));
$l25 = ($l2 + 4294967280) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $t24;
$l2 = ($l2 + 40) & 0xFFFFFFFF;
if (($addr = $l25) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l24 = $l24 + $t25;
$t26 = (((int)(($l24 > $l23))) === 0);
if ($t26) { continue 1; }
break;
}
$t27 = ($l16 < $l24);
if ($t27) { continue 2; }
$t28 = ($l24 != $l24);
if ($t28) { continue 2; }
$l16 = (($l16 == $l24)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l24))[1]) | (\unpack('q', \pack('e', $l16))[1]))))[1]) : $l24;
continue 2;
} while (false);
break;
}
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t29 = (((int)(($l16 > ($l9 + (100000000.0))))) === 0);
if ($t29) { continue 1; }
break;
}
do {
$t30 = (($l3 & 255) !== 1);
if ($t30) { break 1; }
$l5 = $l5 + $l20;
break 2;
} while (false);
$l5 = ($l29 - $l19) - $l21;
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F112::run($l0, $l1, $l5 - $t31, ($l17 + $l9) - $t32);
__storeI328($l12 + 56, $l3);
__storeF64($l12 + 48, $l26);
__storeF64($l12 + 40, $l18);
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 32, $t33 - $l17);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l12 + 24, $t34 - $l20);
F966::run($l10, ($l12 + 24) & 0xFFFFFFFF);
F926::run($l0, $l1, $l6, $l7, $l8);
F113::run($l11, $l1);
$__bloodpdfEngineG0 = ($l12 + 64) & 0xFFFFFFFF;
}
}
