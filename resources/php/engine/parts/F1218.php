<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1218 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F1158::run(($l3 + 176) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 206) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F141::run(($l3 + 156) & 0xFFFFFFFF, $l1, $t0);
if (($addr = $l3 + 204) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$l5 = $l4;
do {
do {
$t2 = $l4;
if ($t2) { break 1; }
$l6 = 0;
$l7 = 0;
break 2;
} while (false);
F78::run(($l3 + 96) & 0xFFFFFFFF, 0, 0, 0, 2, $l5, 0, 1522653335);
if (($addr = $l3 + 96) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t3;
if (($addr = $l3 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
} while (false);
$t5 = __loadI6432U($l3 + 192);
$l8 = $t5;
$l9 = $l5;
$l10 = $l7;
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === 0);
if ($t6) { break 2; }
$l11 = (($l8 >> 13) & 2251799813685247);
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t8 = !(($l11 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN));
if ($t8) { break 4; }
$l12 = $l8 & 8191;
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l13 = ($t9 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
if (($addr = $l13 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t11 = !(($l12 ^ \PHP_INT_MIN) < ($t10 ^ \PHP_INT_MIN));
if ($t11) { break 3; }
if (($addr = $l13) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t13 = __loadI3216U((($t12 + (((($l12 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
__storeI3216($l10, $t13);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : __add64($l9, -1));
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l10 = ($l10 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l11 = 0;
$l12 = 0;
$t14 = ($l4 === 0);
if ($t14) { break 3; }
$l16 = 0;
$l11 = 0;
$l12 = 0;
if (($addr = $l3 + 196) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t15;
$t16 = ($l10 === 4294967295);
if ($t16) { break 3; }
F78::run(($l3 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l5, 0, 1522653335);
$l9 = $l10;
if (($addr = $l3 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = $t17;
$l8 = $l5;
if (($addr = $l3 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l16 = $t18;
$l10 = $l16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t19 = (((int)(($l8 === 0))) === 0);
if ($t19) { break 1; }
$l11 = $l5;
break 5;
} while (false);
$t20 = F1326::run($l1, $l9);
__storeF64($l10, $t20);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l10 = ($l10 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(12402652, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(12402652, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
if (($addr = $l3 + 168) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l13 = $t21;
$t22 = $l13 & 4;
if ($t22) { break 1; }
$l10 = 0;
$l8 = 0;
break 2;
} while (false);
F2229::run(($l3 + 144) & 0xFFFFFFFF, $l1, ($l2 & 0xFFFFFFFF));
$l15 = 0;
$l10 = 0;
$l8 = 0;
if (($addr = $l3 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$t24 = ($t23 !== 1);
if ($t24) { break 1; }
if (($addr = $l3 + 148) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t25;
$l10 = 0;
$l9 = 0;
do {
$t26 = __loadI6416U($l3 + 152);
$l8 = $t26;
$t27 = ($l8 === 0);
if ($t27) { break 1; }
F78::run(($l3 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, $l8, 0, 1522653335);
if (($addr = $l3 + 48) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t28;
if (($addr = $l3 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t29;
} while (false);
__storeI64($l3 + 136, $l9);
__storeI64($l3 + 128, 0);
__storeI32($l3 + 124, 0);
__storeI32($l3 + 120, $l10);
$l10 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l9 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t30 = ($l8 === 0);
if ($t30) { break 2; }
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t32 = !(($l9 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN));
if ($t32) { break 4; }
if (($addr = $l1 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t34 = __loadF32((($t33 + $l10) & 0xFFFFFFFF));
$l17 = $t34;
$t35 = F74::run(($l3 + 120) & 0xFFFFFFFF, 4, 1522653335);
__storeF32($t35, $l17);
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
if (($addr = $l3 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t36;
if (($addr = $l3 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l14 = $t37;
if (($addr = $l3 + 124) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t38 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t38;
if (($addr = $l3 + 120) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l15 = $t39;
} while (false);
if (($addr = $l3 + 166) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
F2325::run(($l3 + 32) & 0xFFFFFFFF, $l1, $t40);
if (($addr = $l3 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t41;
if (($addr = $l3 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l19 = $t42;
$t43 = __loadF32($l3 + 156);
$l17 = $t43;
$t44 = __loadF32($l3 + 184);
$l20 = $t44;
if (($addr = $l3 + 164) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l4 = $t45;
F2228::run(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t46;
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l21 = $t47;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t48;
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
__storeI64($l0 + 136, $t49);
__storeI64($l0 + 128, $l9);
__storeI32($l0 + 124, $l21);
__storeI32($l0 + 120, $l1);
$t50 = __loadF32($l3 + 160);
$l22 = $t50;
$t51 = __loadF32($l3 + 188);
$l23 = $t51;
__fill($__bloodpdfEngineM, $l0, 0, 120);
__storeI32($l0 + 280, $l4);
__storeF64($l0 + 216, $l20);
__storeF64($l0 + 232, $l17);
__storeF64($l0 + 256, $l23);
__storeF64($l0 + 248, $l19);
__storeF64($l0 + 240, $l18);
__storeI64($l0 + 160, $l6);
__storeI64($l0 + 152, $l5);
__storeI32($l0 + 148, 0);
__storeI32($l0 + 144, $l7);
__storeI328($l0 + 299, 0);
__storeI328($l0 + 298, ($l13 >> (1 & 31)) & 1);
__storeI328($l0 + 297, $l13 & 1);
__storeI64($l0 + 184, $l12);
__storeI64($l0 + 176, $l11);
__storeI32($l0 + 172, 0);
__storeI32($l0 + 168, $l16);
if (($addr = $l3 + 170) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 293, $t52);
if (($addr = $l3 + 200) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t53 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 284, $t53);
if (($addr = $l3 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t54 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 224, $t54);
if (($addr = $l3 + 174) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t55 = \ord($__bloodpdfEngineM[$addr]);
$l1 = $t55;
__storeI328($l0 + 300, ($l13 >> (3 & 31)) & 1);
__storeI64($l0 + 208, $l8);
__storeI64($l0 + 200, $l14);
__storeI32($l0 + 196, $l10);
__storeI32($l0 + 192, $l15);
__storeI32($l0 + 289, 0);
__storeI328($l0 + 288, 0);
__storeI328($l0 + 303, ($l13 >> (4 & 31)) & 1);
__storeI3216($l0 + 301, 0);
__storeI64($l0 + 264, 0);
__storeF64($l0 + 272, $l22);
__storeI328($l0 + 304, $l1);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
return;
} while (false);
F48::run(761326667, 90);
throw new \RuntimeException('wasm trap: unreachable');
}
}
