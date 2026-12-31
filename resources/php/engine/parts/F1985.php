<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1985 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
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
do {
$l5 = __sub64($l3, $l2);
$t0 = __ltu64($l3, $l5);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 16);
$l6 = $t1;
$t2 = __loadI64($l1 + 8);
$l7 = $t2;
$t3 = __loadI32($l1);
$l8 = $t3;
do {
do {
$l9 = __add64($l5, -2);
$t4 = __ltu64(3, $l9);
if ($t4) { break 1; }
do {
do {
$t5 = ($l9 & 0xFFFFFFFF);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 2; } else { break 1; }
} while (false);
$l9 = (__shru64($l6, 56)) & 31;
$l10 = (int)(($l6 < -6917529027641081856));
$l11 = ($l10) ? $l9 : $l7;
$t6 = !__ltu64($l2, $l11);
if ($t6) { break 5; }
$l10 = ($l10) ? $l1 : $l8;
$t7 = __loadI328U((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t8 = ($t7 !== 116);
if ($t8) { break 3; }
$l12 = __add64($l2, 1);
$t9 = !__ltu64($l12, $l11);
if ($t9) { break 6; }
do {
do {
do {
$t10 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l10 = $t10;
$t11 = ($l10 + 4294967196) & 0xFFFFFFFF;
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 6; } elseif ($t11 === 2) { break 6; } elseif ($t11 === 3) { break 6; } elseif ($t11 === 4) { break 3; } else { break 2; }
} while (false);
$t12 = __loadI3216U($l0 + 538);
$l1 = $t12;
break 17;
} while (false);
$t13 = ($l10 !== 114);
if ($t13) { break 4; }
$t14 = __loadI3216U($l0 + 542);
$l1 = $t14;
break 16;
} while (false);
$t15 = __loadI3216U($l0 + 540);
$l1 = $t15;
break 15;
} while (false);
$l9 = (__shru64($l6, 56)) & 31;
$l10 = (int)(($l6 < -6917529027641081856));
$l11 = ($l10) ? $l9 : $l7;
$t16 = !__ltu64($l2, $l11);
if ($t16) { break 6; }
$l10 = ($l10) ? $l1 : $l8;
$t17 = __loadI328U((($l10 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t18 = ($t17 !== 99);
if ($t18) { break 2; }
$l12 = __add64($l2, 1);
$t19 = !__ltu64($l12, $l11);
if ($t19) { break 7; }
$t20 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t21 = ($t20 !== 108);
if ($t21) { break 2; }
$l12 = __add64($l2, 2);
$t22 = !__ltu64($l12, $l11);
if ($t22) { break 8; }
$t23 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t24 = ($t23 !== 97);
if ($t24) { break 2; }
$l12 = __add64($l2, 3);
$t25 = !__ltu64($l12, $l11);
if ($t25) { break 9; }
$t26 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t27 = ($t26 !== 115);
if ($t27) { break 2; }
$l12 = __add64($l2, 4);
$t28 = !__ltu64($l12, $l11);
if ($t28) { break 10; }
$t29 = __loadI328U((($l10 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t30 = ($t29 !== 115);
if ($t30) { break 2; }
$t31 = __loadI3216U($l0 + 544);
$l1 = $t31;
break 14;
} while (false);
$l9 = (__shru64($l6, 56)) & 31;
} while (false);
$t32 = __ltu64($l3, $l2);
if ($t32) { break 9; }
$l10 = (int)(($l6 < -6917529027641081856));
$l6 = ($l10) ? $l9 : $l7;
$t33 = __ltu64($l6, $l3);
if ($t33) { break 9; }
$l1 = ($l10) ? $l1 : $l8;
do {
$t34 = ($l2 === $l6);
if ($t34) { break 1; }
$t35 = __loadI328S((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t36 = (__s32($t35) <= __s32(4294967231));
if ($t36) { break 11; }
} while (false);
do {
$t37 = ($l3 === $l6);
if ($t37) { break 1; }
$t38 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t39 = (__s32($t38) <= __s32(4294967231));
if ($t39) { break 12; }
} while (false);
__storeI64($l4 + 48, -5764607523034234880);
__storeI64($l4 + 40, $l5);
__storeI32($l4 + 36, 0);
$l1 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
__storeI32($l4 + 32, $l1);
do {
$l8 = ($l0 + 144) & 0xFFFFFFFF;
$t40 = F492::run($l8, ($l4 + 32) & 0xFFFFFFFF);
$l2 = $t40;
$t41 = (($l2 & 255) !== 1);
if ($t41) { break 1; }
$l1 = ((__shru64($l2, 32)) & 0xFFFFFFFF);
break 13;
} while (false);
F1986::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, 2504745795);
$t42 = __loadI64($l4 + 24);
$l2 = $t42;
__storeI64($l4 + 72, $l2);
$t43 = __loadI64($l4 + 16);
__storeI64($l4 + 64, $t43);
$t44 = __loadI64($l4 + 8);
__storeI64($l4 + 56, $t44);
$t45 = F1315::run(($l0 + 400) & 0xFFFFFFFF, ($l0 + 424) & 0xFFFFFFFF, $l8, ($l4 + 56) & 0xFFFFFFFF);
$l1 = $t45;
$t46 = ($l2 < 1);
if ($t46) { break 12; }
F61::run(($l4 + 56) & 0xFFFFFFFF);
break 12;
} while (false);
F38::run(1252372897, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 59);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 64);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1252372897, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1252372897, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1252372897, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l1;
}
}
