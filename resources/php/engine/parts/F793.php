<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F793 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = F377::run($l0);
$t1 = F350::run($l0);
$l4 = $t1;
do {
do {
do {
do {
do {
$t2 = __loadI64($l0 + 5048);
$t3 = (((int)(($t2 === 0))) === 0);
if ($t3) { break 1; }
$l5 = 0.0;
break 2;
} while (false);
$t4 = __loadI64($l0 + 4760);
$t5 = __loadI32($l0 + 5168);
$l6 = $t5;
$t6 = !__ltu64($l6, $t4);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 4752);
$l6 = ($t7 + (__mul32($l6, 896))) & 0xFFFFFFFF;
$t8 = __loadF64($l6 + 872);
$t9 = __loadF64($l6 + 880);
$t10 = __loadI64($l6 + 744);
F808::run(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $t8, $t9, $t10);
$l5 = 0.0;
$t11 = __loadF64($l3 + 8);
$t12 = __loadF64($l6 + 872);
$l7 = $t11 - $t12;
$t13 = ($l7 < (0.0));
if ($t13) { break 1; }
$t14 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l7))[1]) & 9223372036854775807));
if ($t14) { break 1; }
$l5 = (($l7 > (0.0))) ? $l7 : (0.0);
} while (false);
do {
$t15 = __loadF64($l1 + 24);
$t16 = (((int)((($l5 + $t15) > ($l4 + (0.5))))) === 0);
if ($t16) { break 1; }
$t17 = __loadI328U($l0 + 5205);
$t18 = $t17 & 1;
if ($t18) { break 1; }
F388::run($l0);
} while (false);
$t19 = __loadI32($l0 + 5168);
$l6 = $t19;
$t20 = F358::run($l0);
$t21 = F359::run($l0);
$t22 = __loadF64($l0 + 5112);
$t23 = __loadF64($l1 + 8);
F360::run($l1, $l2 + $t20, ($t21 + $t22) - $t23, ($l0 + 4056) & 0xFFFFFFFF, ($l0 + 4728) & 0xFFFFFFFF);
F361::run($l0, $l1, $l6);
$t24 = __loadI64($l0 + 4760);
$l8 = $t24;
$l9 = $l6;
$t25 = !__ltu64($l9, $l8);
if ($t25) { break 2; }
$t26 = __loadF64($l1 + 24);
$l5 = $t26;
$t27 = __loadI32($l0 + 4752);
$l10 = $t27;
do {
$t28 = __loadI64($l0 + 4768);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
__storeI64($l3 + 40, 0);
__storeI64($l3 + 56, 0);
__storeI64($l3 + 48, $l8);
__storeI32($l3 + 40, $l10);
F363::run(($l3 + 40) & 0xFFFFFFFF, $l8, $l8, 3802157223);
$t30 = __loadI32($l3 + 40);
$l10 = $t30;
__storeI32($l0 + 4752, $l10);
$t31 = __loadI64($l3 + 48);
__storeI64($l0 + 4760, $t31);
$t32 = __loadI64($l3 + 56);
__storeI64($l0 + 4768, $t32);
} while (false);
F272::run(((($l10 + (__mul32($l6, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l1);
$t33 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l5 + $t33);
do {
do {
$t34 = ($l5 > (0.0));
if ($t34) { break 1; }
$t35 = __loadI64($l0 + 4760);
$t36 = !__ltu64($l9, $t35);
if ($t36) { break 5; }
$t37 = __loadI32($l0 + 4752);
$t38 = __loadI64((($t37 + (__mul32($l6, 896))) & 0xFFFFFFFF) + 600);
$t39 = ($t38 === 0);
if ($t39) { break 2; }
} while (false);
__storeI328($l0 + 5205, 0);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1901078611, 15);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1901078611, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1901078611, 117);
throw new \RuntimeException('wasm trap: unreachable');
}
}
