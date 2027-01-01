<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1574 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l8 = (__ltu64(129, $l6)) ? $l6 : 129;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l6 === $l8);
if ($t0) { break 5; }
$t1 = __loadI64($l4 + 8);
$l9 = $t1;
$t2 = !__ltu64($l5, $l9);
if ($t2) { break 5; }
$t3 = __loadI32($l7);
$l10 = $t3;
$t4 = ($l10 === 0);
if ($t4) { break 5; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
__storeI32($l7, $l10);
$l11 = __add64($l5, 1);
do {
do {
do {
do {
do {
$t5 = $l3 & 255;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 1; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } else { break 2; }
} while (false);
$t6 = __loadI64($l0 + 152);
$l12 = $t6;
$t7 = __ltu64($l2, $l12);
if ($t7) { break 7; }
F48::run(1406183195, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = F1578::run($l0, $l1, $l2, $l4, $l5, $l6, $l7);
$s0 = $t8;
return $s0;
} while (false);
$t9 = __loadI64($l0 + 152);
$l12 = $t9;
$t10 = __ltu64($l2, $l12);
if ($t10) { break 2; }
F48::run(1406183195, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = __loadI64($l0 + 152);
$l12 = $t11;
$t12 = __ltu64($l2, $l12);
if ($t12) { break 1; }
F48::run(1406183195, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$t13 = __loadI32($l0 + 144);
$l13 = $t13;
$t14 = __loadI32((((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = $t14;
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l2 === 4294967295);
if ($t15) { break 8; }
$t16 = ($l10 === 0);
if ($t16) { break 8; }
do {
$t17 = !__ltu64($l2, $l12);
if ($t17) { break 1; }
$l3 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t18 = __loadI32($l3 + 8);
$l16 = $t18;
do {
$t19 = __loadI328U($l3 + 26);
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
$t21 = __loadI32($l4);
$t22 = F1566::run($l0, $l1, $l2, ($t21 + $l15) & 0xFFFFFFFF, $l6, $l7);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
$t24 = ($l11 === $l9);
if ($t24) { break 9; }
$t25 = __loadI64($l4 + 32);
$t26 = !__ltu64($l5, $t25);
if ($t26) { break 4; }
$l10 = 1;
$t27 = __loadI32($l4 + 24);
$t28 = __loadI328U((($t27 + $l14) & 0xFFFFFFFF));
$t29 = F1574::run($l0, $l1, $l2, $t28, $l4, $l11, $l6, $l7);
$t30 = $t29 & 1;
if ($t30) { break 11; }
} while (false);
$t31 = __loadI32($l7);
$l10 = $t31;
$l2 = $l16;
continue 2;
} while (false);
break;
}
F48::run(1406183195, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1406183195, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = __loadI32($l0 + 144);
$l10 = $t32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = __loadI32((((($l10 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l2 = $t33;
$t34 = ($l2 === 4294967295);
if ($t34) { break 7; }
$t35 = !__ltu64($l2, $l12);
if ($t35) { break 2; }
$t36 = __loadI328U((((($l10 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t37 = ($t36 !== 1);
if ($t37) { continue 1; }
break;
}
$t38 = __loadI32($l4);
$l3 = ($l5 & 0xFFFFFFFF);
$l6 = __add64($l6, 1);
$t39 = F1566::run($l0, $l1, $l2, ($t38 + (($l3 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6, $l7);
$l10 = $t39;
$t40 = (($l10 & 1) === 0);
if ($t40) { break 7; }
$t41 = ($l11 === $l9);
if ($t41) { break 7; }
$t42 = __loadI64($l4 + 32);
$t43 = !__ltu64($l5, $t42);
if ($t43) { break 3; }
$t44 = __loadI32($l4 + 24);
$t45 = __loadI328U((($t44 + $l3) & 0xFFFFFFFF));
$l3 = $t45;
$l5 = $l11;
continue 2;
} while (false);
break;
}
F48::run(1406183195, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1406183195, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$t46 = __loadI32($l0 + 144);
$l13 = $t46;
$t47 = __loadI32((((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l2 = $t47;
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t48 = ($l2 === 4294967295);
if ($t48) { break 4; }
$t49 = ($l10 === 0);
if ($t49) { break 4; }
do {
$t50 = !__ltu64($l2, $l12);
if ($t50) { break 1; }
$l3 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t51 = __loadI32($l3 + 8);
$l16 = $t51;
do {
$t52 = __loadI328U($l3 + 26);
$t53 = ($t52 !== 1);
if ($t53) { break 1; }
__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
$t54 = __loadI32($l4);
$t55 = F1566::run($l0, $l1, $l2, ($t54 + $l15) & 0xFFFFFFFF, $l6, $l7);
$t56 = (($t55 & 1) === 0);
if ($t56) { break 1; }
$t57 = ($l11 === $l9);
if ($t57) { break 5; }
$t58 = __loadI64($l4 + 32);
$t59 = !__ltu64($l5, $t58);
if ($t59) { break 4; }
$l10 = 1;
$t60 = __loadI32($l4 + 24);
$t61 = __loadI328U((($t60 + $l14) & 0xFFFFFFFF));
$t62 = F1574::run($l0, $l1, $l2, $t61, $l4, $l11, $l6, $l7);
$t63 = $t62 & 1;
if ($t63) { break 7; }
} while (false);
$t64 = __loadI32($l7);
$l10 = $t64;
$l2 = $l16;
continue 2;
} while (false);
break;
}
F48::run(1406183195, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1406183195, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 1;
return $s0;
} while (false);
$l10 = 0;
} while (false);
return $l10;
}
}
