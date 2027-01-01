<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1120 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 352) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__storeI64($l7 + 336, 0);
__storeI328($l7 + 351, 0);
__storeI64($l7 + 328, 0);
__storeF64($l7 + 320, $l5);
__storeF64($l7 + 312, $l6);
__fill($__bloodpdfEngineM, ((($l7 + 264) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 0, 40);
__storeI64($l7 + 288, 4607182418800017408);
__storeI64($l7 + 264, 4607182418800017408);
__storeI64($l7 + 240, 0);
__storeI64($l7 + 248, 0);
__storeI64($l7 + 256, 0);
$l8 = ((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? $l3 : $l2;
$l4 = ((($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l3;
$l9 = ((($l7 + 144) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l10 = ((($l7 + 48) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l11 = ((($l7 + 80) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
$l12 = ((($l7 + 112) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === $l4);
if ($t0) { break 1; }
$t1 = ($l3 !== $l8);
if ($t1) { break 2; }
F48::run(1726564150, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
if (($addr = $l7 + 256) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = __loadI6432U($l7 + 240);
F85::run($t4);
} while (false);
$l13 = 0.0;
if (($addr = $l7 + 351) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 2; }
$l14 = 0.0;
break 3;
} while (false);
$l15 = ($l3 & 0xFFFFFFFF);
$l16 = 8;
$l2 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
$l3 = $l2;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$l17 = ($l1 + ((($l15 * 624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l17) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 + 4294967294) & 0xFFFFFFFF;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 4; } elseif ($t8 === 2) { continue 17; } elseif ($t8 === 3) { continue 17; } elseif ($t8 === 4) { continue 17; } elseif ($t8 === 5) { continue 17; } elseif ($t8 === 6) { continue 17; } elseif ($t8 === 7) { continue 17; } elseif ($t8 === 8) { continue 17; } elseif ($t8 === 9) { break 5; } elseif ($t8 === 10) { continue 17; } elseif ($t8 === 11) { continue 17; } elseif ($t8 === 12) { continue 17; } elseif ($t8 === 13) { break 7; } elseif ($t8 === 14) { break 8; } elseif ($t8 === 15) { break 9; } elseif ($t8 === 16) { break 10; } elseif ($t8 === 17) { break 7; } elseif ($t8 === 18) { break 7; } elseif ($t8 === 19) { break 7; } elseif ($t8 === 20) { break 1; } elseif ($t8 === 21) { break 1; } elseif ($t8 === 22) { break 2; } elseif ($t8 === 23) { break 11; } elseif ($t8 === 24) { break 6; } else { continue 17; }
} while (false);
if (($addr = $l17 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t9;
if (($addr = $l17 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t10;
if (($addr = $l17 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t11;
if (($addr = $l17 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t12;
$l20 = $l19;
do {
if (($addr = $l17 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t13;
$t14 = ($l19 < $l21);
if ($t14) { break 1; }
$l20 = $l19;
$t15 = ($l21 != $l21);
if ($t15) { break 1; }
$l20 = $l21;
$t16 = ($l19 != $l21);
if ($t16) { break 1; }
$l20 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) | (\unpack('q', \pack('e', $l19))[1]))))[1];
} while (false);
$l22 = $l18 + (4.0);
$l18 = $l14;
do {
$t17 = ($l14 < $l13);
if ($t17) { break 1; }
$l18 = $l14;
$t18 = ($l13 != $l13);
if ($t18) { break 1; }
$l18 = $l13;
$t19 = ($l14 != $l13);
if ($t19) { break 1; }
$l18 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) | (\unpack('q', \pack('e', $l14))[1]))))[1];
} while (false);
__storeF64($l7 + 216, $l18);
__storeF64($l7 + 208, $l20);
__storeF64($l7 + 232, \abs(($l13 - $l14)));
__storeF64($l7 + 224, \abs(($l21 - $l19)));
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 208) & 0xFFFFFFFF, $l22);
break 15;
} while (false);
if (($addr = $l17 + 576) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t20 + (4.0);
if (($addr = $l17 + 528) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t21;
if (($addr = $l17 + 536) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l3 === 0);
if ($t23) { break 15; }
$t24 = __loadF64((($l15 + 16) & 0xFFFFFFFF));
$l13 = $t24;
$t25 = __loadF64((($l15 + 8) & 0xFFFFFFFF));
$l14 = $t25;
do {
do {
do {
do {
if (($addr = $l15) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27 === 0) { break 1; } elseif ($t27 === 1) { break 1; } elseif ($t27 === 2) { break 2; } elseif ($t27 === 3) { break 4; } else { break 1; }
} while (false);
__storeF64($l7 + 152, $l13);
__storeF64($l7 + 144, $l14);
$l16 = ($l7 + 144) & 0xFFFFFFFF;
$l17 = $l9;
break 2;
} while (false);
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeF64($l7 + 120, $l13);
__storeF64($l7 + 112, $l14);
$t28 = __loadF64((($l15 + 40) & 0xFFFFFFFF));
$l13 = $t28;
$t29 = __loadF64((($l15 + 48) & 0xFFFFFFFF));
$l14 = $t29;
$t30 = __loadF64((($l15 + 24) & 0xFFFFFFFF));
$l19 = $t30;
$t31 = __loadF64((($l15 + 32) & 0xFFFFFFFF));
$l20 = $t31;
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 112) & 0xFFFFFFFF, $l21);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeF64($l7 + 88, $l20);
__storeF64($l7 + 80, $l19);
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 80) & 0xFFFFFFFF, $l21);
__storeF64($l7 + 56, $l14);
__storeF64($l7 + 48, $l13);
$l16 = ($l7 + 48) & 0xFFFFFFFF;
$l17 = $l10;
} while (false);
__storeI64($l17 + 8, 0);
__storeI64($l17, 0);
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, $l16, $l21);
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l15 = ($l15 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = F74::run(($l7 + 240) & 0xFFFFFFFF, 48, 3453128301);
__copy($__bloodpdfEngineM, $t32, ($l7 + 264) & 0xFFFFFFFF, 48);
break 13;
} while (false);
if (($addr = $l7 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t33;
$t34 = (((int)(($l3 === 0))) === 0);
if ($t34) { break 10; }
$l13 = 0.0;
$l20 = 1.0;
$l19 = 0.0;
$l21 = 0.0;
$l14 = 0.0;
$l18 = 1.0;
break 11;
} while (false);
F1429::run($l7, ($l7 + 264) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + 264) & 0xFFFFFFFF, $l7, 48);
break 11;
} while (false);
$l16 = 16;
} while (false);
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + $l16) & 0xFFFFFFFF, 4.0);
break 9;
} while (false);
if (($addr = $l17 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, ($t35 * (3.0)) + (4.0));
break 8;
} while (false);
if (($addr = $l17 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, ($t36 * (3.0)) + (4.0));
break 7;
} while (false);
if (($addr = $l17 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l17 + 8) & 0xFFFFFFFF, $t37 + (4.0));
break 6;
} while (false);
do {
do {
if (($addr = $l17 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t38;
$t39 = ($l13 < (12.0));
if ($t39) { break 1; }
$t40 = ($l13 != $l13);
if ($t40) { break 1; }
$t41 = ($l13 != (12.0));
if ($t41) { break 2; }
} while (false);
$l13 = 12.0;
} while (false);
__storeF64($l7 + 200, $l13 * (2.5));
if (($addr = $l17 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 192, ($l13 + $l13) + $t42);
if (($addr = $l17 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 184, $t43 + ($l13 * (-1.5)));
if (($addr = $l17 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l7 + 176, $t44 - $l13);
F2011::run(($l7 + 264) & 0xFFFFFFFF, $l6, ($l7 + 351) & 0xFFFFFFFF, ($l7 + 336) & 0xFFFFFFFF, ($l7 + 328) & 0xFFFFFFFF, ($l7 + 320) & 0xFFFFFFFF, ($l7 + 312) & 0xFFFFFFFF, ($l7 + 176) & 0xFFFFFFFF, 4.0);
break 5;
} while (false);
if (($addr = $l7 + 328) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t45 + (-8.0);
$l15 = (int)(($l14 <= (0.0)));
if (($addr = $l7 + 336) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t46 + (-8.0);
$l17 = (int)(($l21 <= (0.0)));
do {
if (($addr = $l7 + 320) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t47 + (8.0);
$t48 = ($l5 > $l13);
if ($t48) { break 1; }
$t49 = ($l13 != $l13);
if ($t49) { break 1; }
do {
$t50 = ($l5 == $l13);
if ($t50) { break 1; }
$l5 = $l13;
break 2;
} while (false);
$l5 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l13))[1]) & (\unpack('q', \pack('e', $l5))[1]))))[1];
} while (false);
$l14 = ($l15) ? $l14 : (0.0);
$l13 = ($l17) ? $l21 : (0.0);
if (($addr = $l7 + 312) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t51 + (8.0);
$t52 = ($l6 > $l21);
if ($t52) { break 1; }
$t53 = ($l21 != $l21);
if ($t53) { break 1; }
do {
$t54 = ($l6 == $l21);
if ($t54) { break 1; }
$l6 = $l21;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l21))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l5);
__storeF64($l0 + 8, $l14);
__storeF64($l0, $l13);
$__bloodpdfEngineG0 = ($l7 + 352) & 0xFFFFFFFF;
return;
} while (false);
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
__storeI64($l7 + 248, $l3);
if (($addr = $l7 + 240) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t55 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = ($t55 + (__mul32((($l3 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
if (($addr = $l15 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t56 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $t56;
if (($addr = $l15 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t57 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t57;
if (($addr = $l15 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t58 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l21 = $t58;
if (($addr = $l15 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t59 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t59;
if (($addr = $l15 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t60 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l20 = $t60;
if (($addr = $l15) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t61 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t61;
} while (false);
__storeF64($l7 + 296, $l14);
__storeF64($l7 + 272, $l19);
__storeF64($l7 + 288, $l20);
__storeF64($l7 + 264, $l18);
__storeF64($l7 + 304, $l13);
__storeF64($l7 + 280, $l21);
} while (false);
$l3 = $l2;
continue 1;
}
}
}
