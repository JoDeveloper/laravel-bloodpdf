<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2065 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l6 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64($l0 + 3288);
__storeI64($l6 + 200, $t0);
$t1 = __loadI64($l0 + 3280);
__storeI64($l6 + 192, $t1);
$t2 = __loadI64($l0 + 3272);
__storeI64($l6 + 184, $t2);
F957::run(($l6 + 184) & 0xFFFFFFFF);
$t3 = __loadI64($l0 + 1904);
__storeI64($l6 + 176, $t3);
$t4 = __loadI64($l0 + 1880);
__storeI64($l6 + 168, $t4);
$t5 = __loadI64($l0 + 1856);
__storeI64($l6 + 160, $t5);
$t6 = __loadI64($l0 + 1832);
__storeI64($l6 + 152, $t6);
$t7 = __loadI64($l0 + 1984);
__storeI64($l6 + 144, $t7);
$t8 = __loadI64($l0 + 1976);
__storeI64($l6 + 136, $t8);
$t9 = __loadI64($l0 + 1968);
__storeI64($l6 + 128, $t9);
$t10 = __loadI32($l0 + 3600);
$l7 = $t10;
$t11 = __loadI32($l0 + 3596);
$l8 = $t11;
$t12 = __loadI64($l0 + 3088);
$l9 = $t12;
$t13 = __loadI64($l0 + 3184);
$l10 = $t13;
$t14 = __loadI64($l0 + 3208);
$l11 = $t14;
$t15 = __loadI64($l0 + 3160);
$l12 = $t15;
$t16 = __loadI32($l0 + 3636);
$l13 = $t16;
__storeI32($l0 + 3636, $l2);
$t17 = __loadI328U($l0 + 3662);
$l14 = $t17;
__storeI328($l0 + 3662, 1);
$l15 = 0;
do {
$t18 = __loadI64($l0 + 1424);
$t19 = !__ltu64($l2, $t18);
if ($t19) { break 1; }
$t20 = __loadI32($l0 + 1416);
$t21 = __loadI32((($t20 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t21;
} while (false);
do {
$t22 = __loadI64($l0 + 264);
$t23 = !__ltu64($l15, $t22);
if ($t23) { break 1; }
$l16 = ($l0 + 3272) & 0xFFFFFFFF;
do {
do {
do {
$t24 = __loadI32($l0 + 256);
$l15 = ($t24 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t25 = __loadI328U((($l15 + 336) & 0xFFFFFFFF));
$t26 = $t25;
if ($t26) { break 1; }
$t27 = __loadI328U((($l15 + 1488) & 0xFFFFFFFF));
$t28 = ($t27 === 0);
if ($t28) { break 2; }
} while (false);
__storeI328($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
F862::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, 0, 0.0, $l6);
break 2;
} while (false);
F320::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, 0, 0.0);
} while (false);
__storeI328($l0 + 3662, $l14);
__storeI32($l0 + 3636, $l13);
$t29 = __loadI32($l0 + 3272);
$t30 = __loadI64($l0 + 3280);
$t31 = __loadI64($l0 + 3288);
F324::run($t29, $t30, $t31);
__storeI32($l0 + 3600, $l7);
__storeI32($l0 + 3596, $l8);
$t32 = __loadI64($l6 + 200);
__storeI64($l16 + 16, $t32);
$t33 = __loadI64($l6 + 192);
__storeI64($l16 + 8, $t33);
$t34 = __loadI64($l6 + 184);
__storeI64($l16, $t34);
F172::run(($l0 + 3176) & 0xFFFFFFFF, $l10);
F172::run(($l0 + 3200) & 0xFFFFFFFF, $l11);
F475::run(($l0 + 3152) & 0xFFFFFFFF, $l12);
F461::run(($l0 + 3080) & 0xFFFFFFFF, $l9);
F460::run(($l0 + 1752) & 0xFFFFFFFF, ($l6 + 128) & 0xFFFFFFFF);
$t35 = __loadF64($l6 + 48);
$l4 = $t35;
$t36 = __loadI32($l6 + 56);
$t37 = __loadI64($l6 + 64);
$t38 = __loadI64($l6 + 72);
F476::run($t36, $t37, $t38);
$__bloodpdfEngineG0 = ($l6 + 208) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(1627053224, 54);
throw new \RuntimeException('wasm trap: unreachable');
}
}
