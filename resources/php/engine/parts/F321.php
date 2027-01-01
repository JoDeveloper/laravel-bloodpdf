<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F321 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l5 = ($__bloodpdfEngineG0 - 656) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = ($l1 + 1472) & 0xFFFFFFFF;
F485::run($l5, $l6, $l3);
$l7 = 0;
do {
do {
do {
do {
$t0 = __loadI64($l5);
$l8 = $t0;
$t1 = (($l8 & 255) !== 1);
if ($t1) { break 1; }
$l7 = $l8 & -4294967295;
$t2 = F486::run($l6, ((__shru64($l8, 32)) & 0xFFFFFFFF), 1247768);
$l8 = ($t2 & 1) ? $l7 : 0;
$t3 = (((int)((($l8 & 1) === 0))) === 0);
if ($t3) { break 2; }
$l7 = $l8;
} while (false);
$t4 = __loadI64($l1 + 264);
$t5 = __loadI32($l4 + 84);
$l3 = $t5;
$t6 = __ltu64($l3, $t4);
if ($t6) { break 2; }
F48::run(1241537793, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
do {
$t7 = __loadI64($l1 + 1424);
$l8 = __shru64($l8, 32);
$t8 = !__ltu64($l8, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l1 + 1416);
$t10 = __loadI32((($t9 + (((($l8 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t10;
} while (false);
$t11 = __loadI64($l1 + 264);
$t12 = !__ltu64($l3, $t11);
if ($t12) { break 2; }
} while (false);
$t13 = __loadI32($l1 + 256);
$t14 = __loadI328U((((($t13 + (__mul32($l3, 3128))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF));
$l9 = $t14;
$t15 = __loadI32($l4 + 88);
F111::run(($l5 + 624) & 0xFFFFFFFF, $t15, ($l1 + 2000) & 0xFFFFFFFF);
do {
$t16 = __loadI64($l1 + 3184);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 3176) & 0xFFFFFFFF;
__storeI64($l5 + 616, 0);
__storeI64($l5 + 608, 0);
__storeI64($l5 + 600, 0);
$l6 = ($l5 + 24) & 0xFFFFFFFF;
$l8 = 1;
$t18 = __loadF64($l5 + 624);
$l10 = $t18;
$t19 = __loadF64($l5 + 648);
$l11 = $t19;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t20 = ($l8 === 0);
if ($t20) { break 2; }
F487::run(($l5 + 16) & 0xFFFFFFFF, $l3);
do {
$t21 = __loadI328U($l5 + 16);
$t22 = $t21;
if ($t22) { break 1; }
__copy($__bloodpdfEngineM, ($l5 + 464) & 0xFFFFFFFF, $l6, 136);
do {
$t23 = __loadI328U($l5 + 597);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = __loadF64($l5 + 552);
__storeF64($l5 + 552, $t25 + $l11);
$t26 = __loadF64($l5 + 560);
__storeF64($l5 + 560, $t26 + $l10);
} while (false);
F488::run(($l5 + 600) & 0xFFFFFFFF, ($l5 + 464) & 0xFFFFFFFF);
} while (false);
$t27 = __loadI64($l1 + 3184);
$l8 = $t27;
continue 1;
}
} while (false);
$t28 = __loadI64($l1 + 3048);
__storeI64($l5 + 456, $t28);
$t29 = __loadI64($l1 + 3040);
__storeI64($l5 + 448, $t29);
$t30 = __loadI64($l1 + 3032);
__storeI64($l5 + 440, $t30);
$t31 = __loadI64($l1 + 3024);
__storeI64($l5 + 432, $t31);
F489::run($l1, $l2, ($l5 + 600) & 0xFFFFFFFF, ($l5 + 432) & 0xFFFFFFFF, (int)((($l9 & 255) !== 0)), 0, 16, ($l4 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t32 = __loadI64($l1 + 3208);
$l12 = $t32;
$t33 = ($l12 === 0);
if ($t33) { break 1; }
__storeI64($l1 + 3208, 0);
$t34 = __loadI32($l1 + 3200);
$l4 = $t34;
__storeI64($l1 + 3200, 0);
$t35 = __loadI64($l1 + 3216);
$l13 = $t35;
__storeI64($l1 + 3216, 0);
$t36 = __loadF64($l5 + 624);
$l10 = $t36;
$t37 = __loadF64($l5 + 648);
$l11 = $t37;
$l6 = (int)((($l9 & 255) !== 0));
$l8 = $l12;
$l3 = $l4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l8 === 0);
if ($t38) { break 2; }
__copy($__bloodpdfEngineM, ($l5 + 160) & 0xFFFFFFFF, $l3, 136);
do {
$t39 = ($l13 !== 0);
if ($t39) { break 1; }
F490::run(($l5 + 160) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + 296) & 0xFFFFFFFF, ($l5 + 160) & 0xFFFFFFFF, 136);
do {
$t40 = __loadI328U($l5 + 429);
$t41 = ($t40 !== 1);
if ($t41) { break 1; }
$t42 = __loadF64($l5 + 384);
__storeF64($l5 + 384, $t42 + $l11);
$t43 = __loadF64($l5 + 392);
__storeF64($l5 + 392, $t43 + $l10);
} while (false);
F491::run($l1, $l2, ($l5 + 296) & 0xFFFFFFFF, $l6);
$l8 = __add64($l8, -1);
$l3 = ($l3 + 136) & 0xFFFFFFFF;
F173::run(($l5 + 296) & 0xFFFFFFFF);
continue 1;
}
} while (false);
$t44 = __loadI64(0 + 1298136);
$l8 = $t44;
$l14 = $l8 & 4294967295;
__storeI64(0 + 1298136, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l8 & -4294967296));
F323::run($l4, ($l4) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298136, $l8);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l7);
$__bloodpdfEngineG0 = ($l5 + 656) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1241537793, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
