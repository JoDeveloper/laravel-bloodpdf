<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F552 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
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
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l0 + 4728) & 0xFFFFFFFF;
$l6 = ($l0 + 4056) & 0xFFFFFFFF;
$t0 = __loadI64($l1 + 16);
$l7 = $t0;
$l8 = $l3 & 1;
$t1 = __loadI64($l1 + 8);
$l9 = $t1;
$l10 = $l9;
$t2 = __loadI32($l1);
$l11 = $t2;
$l3 = $l11;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l10 === 0);
if ($t3) { break 2; }
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, $l3, 104);
do {
$t4 = ($l7 !== 0);
if ($t4) { break 1; }
F140::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l4 + 112) & 0xFFFFFFFF, ($l4 + 8) & 0xFFFFFFFF, 104);
$t5 = __loadI64($l0 + 4440);
$t6 = __loadI32($l4 + 200);
$l1 = $t6;
$t7 = !__ltu64($l1, $t5);
if ($t7) { break 3; }
$t8 = __loadI32($l0 + 4432);
$l1 = ($t8 + (__mul32($l1, 96))) & 0xFFFFFFFF;
$t9 = __loadF64($l1 + 16);
$l12 = $t9;
$t10 = __loadF64($l1);
$l13 = $t10;
$l13 = (($l13 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l13))[1]) & 9223372036854775807))) ? (0.0) : $l13) : (0.0);
$t11 = __loadF64($l4 + 136);
$l14 = $t11;
do {
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = F350::run($l0);
$t14 = (((int)((($l13 + $l14) > ($t13 + (0.5))))) === 0);
if ($t14) { break 1; }
$t15 = __loadI328U($l0 + 5205);
$t16 = $t15 & 1;
if ($t16) { break 1; }
F388::run($l0);
} while (false);
$t17 = __loadI32($l0 + 5168);
$l1 = $t17;
$t18 = F358::run($l0);
$t19 = F359::run($l0);
$t20 = __loadF64($l0 + 5112);
$t21 = __loadF64($l4 + 120);
F360::run(($l4 + 112) & 0xFFFFFFFF, $l2 + $t18, ($l13 + ($t19 + $t20)) - $t21, $l6, $l5);
F361::run($l0, ($l4 + 112) & 0xFFFFFFFF, $l1);
$t22 = __loadI64($l0 + 4760);
$l15 = $t22;
$t23 = !__ltu64($l1, $l15);
if ($t23) { break 4; }
$l12 = (($l12 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l12))[1]) & 9223372036854775807))) ? (0.0) : $l12) : (0.0);
$t24 = __loadI32($l0 + 4752);
$l16 = $t24;
do {
$t25 = __loadI64($l0 + 4768);
$t26 = ($t25 !== 0);
if ($t26) { break 1; }
__storeI64($l4 + 216, 0);
__storeI64($l4 + 232, 0);
__storeI64($l4 + 224, $l15);
__storeI32($l4 + 216, $l16);
F363::run(($l4 + 216) & 0xFFFFFFFF, $l15, $l15, 1829422419);
$t27 = __loadI32($l4 + 216);
$l16 = $t27;
__storeI32($l0 + 4752, $l16);
$t28 = __loadI64($l4 + 224);
__storeI64($l0 + 4760, $t28);
$t29 = __loadI64($l4 + 232);
__storeI64($l0 + 4768, $t29);
} while (false);
F272::run(((($l16 + (__mul32($l1, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l4 + 112) & 0xFFFFFFFF);
$t30 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l12 + ($l14 + ($l13 + $t30)));
do {
$t31 = (((int)(($l14 > (0.0)))) === 0);
if ($t31) { break 1; }
__storeI328($l0 + 5205, 0);
} while (false);
$l10 = __add64($l10, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = __loadI64(0 + 437080);
$l10 = $t32;
$l15 = $l10 & 4294967295;
__storeI64(0 + 437080, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l10 & -4294967296));
F142::run($l11, ($l11) ? ((($l7 === 0)) ? $l9 : 0) : $l9, $l7);
__storeI6432(0 + 437080, $l10);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
return;
} while (false);
F41::run(914711209, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(914711209, 80);
throw new \RuntimeException('wasm trap: unreachable');
}
}
