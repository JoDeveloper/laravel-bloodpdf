<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1687 {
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
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l6 === $l8);
if ($t0) { break 8; }
$t1 = __loadI64($l4 + 8);
$l9 = $t1;
$t2 = !__ltu64($l5, $l9);
if ($t2) { break 8; }
$t3 = __loadI32($l7);
$l10 = $t3;
$t4 = ($l10 === 0);
if ($t4) { break 8; }
__storeI32($l7, ($l10 + 4294967295) & 0xFFFFFFFF);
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
F41::run(1406183195, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = F1686::run($l0, $l1, $l2, $l4, $l5, $l6, $l7);
$s0 = $t8;
return $s0;
} while (false);
$t9 = __loadI64($l0 + 152);
$l12 = $t9;
$t10 = __ltu64($l2, $l12);
if ($t10) { break 2; }
F41::run(1406183195, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t11 = __loadI64($l0 + 152);
$l12 = $t11;
$t12 = __ltu64($l2, $l12);
if ($t12) { break 1; }
F41::run(1406183195, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$t13 = __loadI32($l0 + 144);
$l13 = $t13;
$t14 = __loadI32((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 8);
$l3 = $t14;
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l3;
$t15 = ($l2 === 4294967295);
if ($t15) { break 11; }
$t16 = __loadI32($l7);
$l16 = $t16;
$t17 = ($l16 === 0);
if ($t17) { break 11; }
do {
$t18 = !__ltu64($l2, $l12);
if ($t18) { break 1; }
$l10 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t19 = __loadI32($l10 + 8);
$l3 = $t19;
$t20 = __loadI328U($l10 + 26);
$t21 = ($t20 !== 1);
if ($t21) { continue 2; }
__storeI32($l7, ($l16 + 4294967295) & 0xFFFFFFFF);
$t22 = __loadI32($l4);
$t23 = F162::run($l0, $l1, $l2, ($t22 + $l15) & 0xFFFFFFFF, $l6, $l7);
$t24 = (($t23 & 1) === 0);
if ($t24) { continue 2; }
$t25 = ($l11 === $l9);
if ($t25) { break 11; }
$t26 = __loadI64($l4 + 32);
$t27 = !__ltu64($l5, $t26);
if ($t27) { break 3; }
$l10 = 1;
$t28 = __loadI32($l4 + 24);
$t29 = __loadI328U((($t28 + $l14) & 0xFFFFFFFF));
$t30 = F1687::run($l0, $l1, $l2, $t29, $l4, $l11, $l6, $l7);
$t31 = (($t30 & 1) === 0);
if ($t31) { continue 2; }
break 8;
} while (false);
break;
}
F41::run(1406183195, 214);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1406183195, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = __loadI32($l0 + 144);
$l3 = $t32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t33 = __loadI32((($l3 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 8);
$l2 = $t33;
$t34 = ($l2 === 4294967295);
if ($t34) { break 10; }
$t35 = !__ltu64($l2, $l12);
if ($t35) { break 2; }
$t36 = __loadI328U((($l3 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 26);
$t37 = ($t36 !== 1);
if ($t37) { continue 1; }
break;
}
$t38 = __loadI32($l4);
$l3 = ($l5 & 0xFFFFFFFF);
$l6 = __add64($l6, 1);
$t39 = F162::run($l0, $l1, $l2, ($t38 + (($l3 << (7 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l6, $l7);
$l10 = $t39;
$t40 = (($l10 & 1) === 0);
if ($t40) { break 5; }
$t41 = ($l11 === $l9);
if ($t41) { break 5; }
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
F41::run(1406183195, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1406183195, 185);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = __add64($l6, 1);
$t46 = __loadI32($l0 + 144);
$l13 = $t46;
$t47 = __loadI32((($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4);
$l3 = $t47;
$l14 = ($l5 & 0xFFFFFFFF);
$l15 = ($l14 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l3;
$t48 = ($l2 === 4294967295);
if ($t48) { break 6; }
$t49 = __loadI32($l7);
$l16 = $t49;
$t50 = ($l16 === 0);
if ($t50) { break 6; }
$t51 = !__ltu64($l2, $l12);
if ($t51) { break 3; }
$l10 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t52 = __loadI32($l10 + 8);
$l3 = $t52;
$t53 = __loadI328U($l10 + 26);
$t54 = ($t53 !== 1);
if ($t54) { continue 1; }
__storeI32($l7, ($l16 + 4294967295) & 0xFFFFFFFF);
$t55 = __loadI32($l4);
$t56 = F162::run($l0, $l1, $l2, ($t55 + $l15) & 0xFFFFFFFF, $l6, $l7);
$t57 = (($t56 & 1) === 0);
if ($t57) { continue 1; }
$t58 = ($l11 === $l9);
if ($t58) { break 5; }
$t59 = __loadI64($l4 + 32);
$t60 = !__ltu64($l5, $t59);
if ($t60) { break 4; }
$l10 = 1;
$t61 = __loadI32($l4 + 24);
$t62 = __loadI328U((($t61 + $l14) & 0xFFFFFFFF));
$t63 = F1687::run($l0, $l1, $l2, $t62, $l4, $l11, $l6, $l7);
$t64 = (($t63 & 1) === 0);
if ($t64) { continue 1; }
break;
}
} while (false);
$s0 = $l10;
return $s0;
} while (false);
F41::run(1406183195, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1406183195, 91);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = 1;
return $s0;
} while (false);
return 0;
}
}
