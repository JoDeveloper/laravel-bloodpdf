<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2629 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
__storeI64($l6 + 8, $l3);
$l7 = $l4 & 255;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t0 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t0) { break 1; }
do {
$l8 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l9 = $t1;
$t2 = ($l9 !== 34);
if ($t2) { break 1; }
$l10 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l11 = 0;
break 11;
} while (false);
$l10 = 0;
$l11 = 2;
$t3 = ($l9 < 32);
if ($t3) { break 10; }
$t4 = ($l9 !== 92);
if ($t4) { break 2; }
__storeI328($l5, 1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t5) { continue 5; }
do {
$l9 = ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l9) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t6 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $t6;
$t7 = ($l8 === 92);
if ($t7) { break 1; }
$t8 = ($l8 === 34);
if ($t8) { continue 6; }
$t9 = F2623::run($l1, $l2, $l3);
$l3 = $t9;
break 5;
} while (false);
do {
$l12 = (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3));
$t10 = ((1 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN));
if ($t10) { break 1; }
$l11 = ($l4 & 255) ? 1 : 2;
break 12;
} while (false);
do {
do {
do {
$t11 = __loadI328U((($l9 + 1) & 0xFFFFFFFF));
$l9 = $t11;
$t12 = ($l9 + 4294967186) & 0xFFFFFFFF;
if ($t12 === 0) { break 2; } elseif ($t12 === 1) { break 14; } elseif ($t12 === 2) { break 14; } elseif ($t12 === 3) { break 14; } elseif ($t12 === 4) { break 2; } elseif ($t12 === 5) { break 14; } elseif ($t12 === 6) { break 2; } elseif ($t12 === 7) { break 3; } else { break 1; }
} while (false);
do {
$t13 = ($l9 + 4294967198) & 0xFFFFFFFF;
if ($t13 === 0) { break 2; } elseif ($t13 === 1) { break 14; } elseif ($t13 === 2) { break 14; } elseif ($t13 === 3) { break 14; } elseif ($t13 === 4) { break 2; } else { break 1; }
} while (false);
$t14 = ($l9 === 34);
if ($t14) { break 1; }
$t15 = ($l9 === 47);
if ($t15) { break 1; }
$t16 = ($l9 !== 92);
if ($t16) { break 13; }
} while (false);
$l3 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
__storeI64($l6 + 8, $l3);
continue 2;
} while (false);
do {
$t17 = ($l7 === 0);
if ($t17) { break 1; }
do {
do {
$t18 = F2602::run($l1, $l2, ($l6 + 8) & 0xFFFFFFFF, $l2, 1);
$t19 = (($t18 & 0xFFFFFFFF)) & 255;
if ($t19 === 0) { break 1; } elseif ($t19 === 1) { break 2; } else { break 14; }
} while (false);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t20;
continue 3;
} while (false);
$l11 = 1;
break 12;
} while (false);
$t21 = (($l12 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN));
if ($t21) { break 11; }
do {
$t22 = F2604::run($l1, $l2, (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2)));
$t23 = ($t22 !== 4294967295);
if ($t23) { break 1; }
$l11 = 2;
break 12;
} while (false);
$l3 = (\is_int($v64 = $l3 + 6) ? $v64 : __add64($l3, 6));
__storeI64($l6 + 8, $l3);
continue 1;
}
} while (false);
$l11 = ($l4 & 255) ? 1 : 2;
$l10 = 0;
break 9;
} while (false);
do {
$t24 = F2619::run($l1, $l2, $l3);
$l12 = $t24;
$t25 = (($l12 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t25) { break 1; }
$t26 = (($l4 & 255) === 0);
if ($t26) { break 9; }
$l2 = (\is_int($v64 = $l2 - $l3) ? $v64 : __sub64($l2, $l3));
$l3 = (\is_int($v64 = $l2 + -1) ? $v64 : __add64($l2, -1));
$t27 = __loadI328S((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t27;
$t28 = (($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > __s32(4294967295));
if ($t28) { break 7; }
do {
$t29 = (((($l9 + 62) & 0xFFFFFFFF) & 255) < 51);
if ($t29) { break 1; }
$t30 = ($l2 === 1);
if ($t30) { break 8; }
$t31 = ($l9 > 4294967231);
if ($t31) { break 8; }
do {
$l3 = (\is_int($v64 = $l2 + -2) ? $v64 : __add64($l2, -2));
$t32 = __loadI328S((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t32;
$t33 = (($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < __s32(4294967232));
if ($t33) { break 1; }
$t34 = (((($l1 + 32) & 0xFFFFFFFF) & 255) > 20);
if ($t34) { break 9; }
$t35 = ($l9 < ((($l1 === 4294967264)) ? 4294967200 : ((($l1 === 4294967280)) ? 4294967184 : 4294967168)));
if ($t35) { break 9; }
$t36 = ($l9 > ((($l1 === 4294967277)) ? 4294967199 : ((($l1 === 4294967284)) ? 4294967183 : 4294967231)));
if ($t36) { break 9; }
break 2;
} while (false);
$l3 = 2;
$t37 = (($l2 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN));
if ($t37) { break 1; }
$l3 = (\is_int($v64 = $l2 + -3) ? $v64 : __add64($l2, -3));
$t38 = __loadI328U((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t38;
$t39 = (((($l9 + 16) & 0xFFFFFFFF) & 255) > 4);
if ($t39) { break 8; }
$l9 = $l9 & 255;
$t40 = ($l1 < ((($l9 === 240)) ? 4294967184 : 4294967168));
if ($t40) { break 8; }
$t41 = ($l1 > ((($l9 === 244)) ? 4294967183 : 4294967231));
if ($t41) { break 8; }
} while (false);
$t42 = (($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t42) { break 4; }
break 8;
} while (false);
$t43 = __loadI328U((($l1 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l9 = $t43;
$t44 = ($l9 < 32);
if ($t44) { break 8; }
$t45 = (($l12 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t45) { break 4; }
$t46 = F2626::run($l8, (\is_int($v64 = $l12 - $l3) ? $v64 : __sub64($l12, $l3)));
$t47 = (($t46 & 1) === 0);
if ($t47) { break 8; }
$t48 = ($l9 === 34);
if ($t48) { break 5; }
$l3 = $l12;
} while (false);
__storeI64($l6 + 8, $l3);
continue 1;
}
} while (false);
F48::run(29500490, 179);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(29500490, 195);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = (\is_int($v64 = $l12 + 1) ? $v64 : __add64($l12, 1));
$l11 = 0;
break 3;
} while (false);
$l3 = $l2;
} while (false);
$t49 = F2626::run($l8, $l3);
$l11 = ($t49 & 1) ? 1 : 2;
} while (false);
__storeI64($l0 + 8, $l10);
__storeI64($l0, $l11);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
