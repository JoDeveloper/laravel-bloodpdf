<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F625 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
do {
$t0 = ((\abs($l1)) <= (0.5));
if ($t0) { break 1; }
$t1 = ($l4 > 31);
if ($t1) { break 1; }
$t2 = __loadI64($l2 + 264);
$t3 = __loadI32($l0 + 84);
$l6 = $t3;
$t4 = !__ltu64($l6, $t2);
if ($t4) { break 2; }
$t5 = __loadI32($l2 + 256);
$l6 = ($t5 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t6 = __loadI328U((($l6 + 1464) & 0xFFFFFFFF));
$t7 = __loadI328U($l0 + 102);
$t8 = $t6 | $t7;
if ($t8) { break 1; }
$t9 = __loadI328U($l6 + 3036);
$t10 = (($t9 & 6) === 2);
if ($t10) { break 1; }
$t11 = __loadI328U($l6 + 3087);
$t12 = $t11;
if ($t12) { break 1; }
$t13 = __loadF64($l0 + 16);
$l7 = $t13;
$t14 = F152::run(0.0, $l1 + $l7);
$l1 = $t14;
__storeF64($l0 + 16, $l1);
$l1 = $l1 - $l7;
do {
$t15 = __loadI32($l0 + 92);
$l6 = $t15;
$t16 = ($l6 === 4294967295);
if ($t16) { break 1; }
$t17 = __loadI64($l3 + 8);
$l8 = $t17;
$t18 = !__ltu64($l6, $l8);
if ($t18) { break 1; }
$t19 = __loadI32($l3);
$l9 = $t19;
$l10 = ($l9 + (__mul32($l6, 696))) & 0xFFFFFFFF;
$t20 = __loadI328U((($l10 + 112) & 0xFFFFFFFF));
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = __loadF64((($l10 + 144) & 0xFFFFFFFF));
$l7 = $t22;
$t23 = __loadF64((($l10 + 128) & 0xFFFFFFFF));
$l11 = $t23;
$t24 = __loadF64((($l10 + 120) & 0xFFFFFFFF));
$l12 = $t24;
$t25 = __loadF64((($l10 + 136) & 0xFFFFFFFF));
$t26 = F152::run(0.0, $l1 + $t25);
$l13 = $t26;
do {
$t27 = __loadI64($l3 + 16);
$t28 = ($t27 !== 0);
if ($t28) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l8);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l9);
F148::run(($l5 + 8) & 0xFFFFFFFF, $l8, $l8, 2492784401);
$t29 = __loadI32($l5 + 8);
$l9 = $t29;
$t30 = __loadI64($l5 + 16);
$l8 = $t30;
$t31 = __loadI64($l5 + 24);
__storeI64($l3 + 16, $t31);
__storeI64($l3 + 8, $l8);
__storeI32($l3 + 4, 0);
__storeI32($l3, $l9);
} while (false);
$l6 = ($l9 + (__mul32($l6, 696))) & 0xFFFFFFFF;
__storeF64((($l6 + 144) & 0xFFFFFFFF), $l7);
__storeF64((($l6 + 136) & 0xFFFFFFFF), $l13);
__storeF64((($l6 + 128) & 0xFFFFFFFF), $l11);
__storeF64((($l6 + 120) & 0xFFFFFFFF), $l12);
__storeI328((($l6 + 112) & 0xFFFFFFFF), 1);
} while (false);
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$t32 = __loadI32($l0 + 32);
$l6 = $t32;
$l4 = 0;
$t33 = __loadI64($l0 + 40);
$l14 = $t33;
$l15 = $l14;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l14 === $l8);
if ($t34) { break 2; }
$t35 = !__ltu64($l8, $l15);
if ($t35) { break 4; }
do {
$t36 = __loadI64($l0 + 48);
$t37 = ($t36 !== 0);
if ($t37) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l15);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l6);
F477::run(($l5 + 8) & 0xFFFFFFFF, $l15, $l15, 2492784401);
$t38 = __loadI32($l5 + 8);
$l6 = $t38;
$t39 = __loadI64($l5 + 16);
$l15 = $t39;
$t40 = __loadI64($l5 + 24);
__storeI64($l0 + 48, $t40);
__storeI64($l0 + 40, $l15);
__storeI32($l0 + 36, 0);
__storeI32($l0 + 32, $l6);
} while (false);
F625::run(($l6 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3, $l10);
$l8 = __add64($l8, 1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1246392200, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1246392200, 125);
throw new \RuntimeException('wasm trap: unreachable');
}
}
