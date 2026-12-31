<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1644 {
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
$l6 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI64($l0 + 3016);
__storeI64($l6 + 200, $t0);
$t1 = __loadI64($l0 + 3008);
__storeI64($l6 + 192, $t1);
$t2 = __loadI64($l0 + 3000);
__storeI64($l6 + 184, $t2);
F442::run(($l6 + 184) & 0xFFFFFFFF);
$t3 = __loadI64($l0 + 1784);
__storeI64($l6 + 176, $t3);
$t4 = __loadI64($l0 + 1760);
__storeI64($l6 + 168, $t4);
$t5 = __loadI64($l0 + 1736);
__storeI64($l6 + 160, $t5);
$t6 = __loadI64($l0 + 1712);
__storeI64($l6 + 152, $t6);
$t7 = __loadI64($l0 + 1864);
__storeI64($l6 + 144, $t7);
$t8 = __loadI64($l0 + 1856);
__storeI64($l6 + 136, $t8);
$t9 = __loadI64($l0 + 1848);
__storeI64($l6 + 128, $t9);
$l7 = 0;
do {
$t10 = __loadI64($l0 + 1344);
$t11 = !__ltu64($l2, $t10);
if ($t11) { break 1; }
$t12 = __loadI32($l0 + 1336);
$t13 = __loadI32((($t12 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l7 = $t13;
} while (false);
do {
$t14 = __loadI64($l0 + 264);
$t15 = !__ltu64($l7, $t14);
if ($t15) { break 1; }
$l8 = ($l0 + 3000) & 0xFFFFFFFF;
$t16 = __loadI64($l0 + 2888);
$l9 = $t16;
$t17 = __loadI64($l0 + 2936);
$l10 = $t17;
$t18 = __loadI64($l0 + 2912);
$l11 = $t18;
$t19 = __loadI64($l0 + 2816);
$l12 = $t19;
$t20 = __loadI32($l0 + 3248);
$l13 = $t20;
$t21 = __loadI32($l0 + 3244);
$l14 = $t21;
do {
do {
do {
$t22 = __loadI32($l0 + 256);
$l7 = ($t22 + (__mul32($l7, 2936))) & 0xFFFFFFFF;
$t23 = __loadI328U($l7 + 336);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = __loadI328U((($l7 + 1360) & 0xFFFFFFFF));
$t26 = ($t25 === 0);
if ($t26) { break 2; }
} while (false);
__storeI328($l6 + 16, 0);
__storeI64($l6 + 8, 0);
__storeI64($l6, 0);
F1471::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, 0, 0.0, $l6);
break 2;
} while (false);
F170::run(($l6 + 24) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4, $l5, 0, 0.0);
} while (false);
$t27 = __loadI32($l0 + 3000);
$t28 = __loadI64($l0 + 3008);
$t29 = __loadI64($l0 + 3016);
F443::run($t27, $t28, $t29);
__storeI32($l0 + 3248, $l13);
__storeI32($l0 + 3244, $l14);
$t30 = __loadI64($l6 + 200);
__storeI64($l8 + 16, $t30);
$t31 = __loadI64($l6 + 192);
__storeI64($l8 + 8, $t31);
$t32 = __loadI64($l6 + 184);
__storeI64($l8, $t32);
F1645::run(($l0 + 2904) & 0xFFFFFFFF, $l11);
F1645::run(($l0 + 2928) & 0xFFFFFFFF, $l10);
F796::run(($l0 + 2880) & 0xFFFFFFFF, $l9);
F352::run(($l0 + 2808) & 0xFFFFFFFF, $l12);
F351::run(($l0 + 1632) & 0xFFFFFFFF, ($l6 + 128) & 0xFFFFFFFF);
$t33 = __loadF64($l6 + 48);
$l4 = $t33;
$t34 = __loadI32($l6 + 56);
$t35 = __loadI64($l6 + 64);
$t36 = __loadI64($l6 + 72);
F141::run($t34, $t35, $t36);
$__bloodpdfEngineG0 = ($l6 + 208) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F41::run(1627053224, 38);
throw new \RuntimeException('wasm trap: unreachable');
}
}
