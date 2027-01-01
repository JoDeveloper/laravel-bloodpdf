<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1160 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l11 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l11;
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$l12 = 0.0;
$l13 = 0;
do {
$t2 = $l9 & 1;
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 256);
$l9 = ($t3 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
F511::run(($l11 + 8) & 0xFFFFFFFF, ($l9 + 1448) & 0xFFFFFFFF, $l7);
$t4 = __loadI64($l11 + 8);
$t5 = ($t4 !== 0);
if ($t5) { break 1; }
F142::run(($l11 + 192) & 0xFFFFFFFF, $l9, $l7);
F143::run(($l11 + 160) & 0xFFFFFFFF, $l9);
F510::run(($l11 + 128) & 0xFFFFFFFF, $l9, $l7);
$t6 = __loadF64($l11 + 216);
$l14 = $t6;
$t7 = __loadF64($l11 + 200);
$l15 = $t7;
$t8 = __loadF64($l11 + 184);
$l16 = $t8;
$t9 = __loadF64($l11 + 168);
$l17 = $t9;
$l12 = (($l14 + $l15) + $l16) + $l17;
$t10 = __loadF64($l11 + 152);
$t11 = __loadF64($l11 + 136);
$t12 = F152::run(0.0, (($l7 - $t10) - $t11) - $l12);
$t13 = F513::run($l9, $t12, $l7, $l15, $l14, $l17, $l16);
$l12 = $l12 + $t13;
$l13 = 1;
} while (false);
$t14 = __loadI64($l1 + 1624);
$t15 = !__ltu64($l4, $t14);
if ($t15) { break 2; }
$t16 = __loadI32($l1 + 1616);
$t17 = __loadI32((((($t16 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1067::run(($l11 + 24) & 0xFFFFFFFF, $l1, $l2, $l3, $t17, $l5, $l7, $l8, $l6, $l13, $l12, 0, 0.0);
do {
$t18 = $l10 & 1;
if ($t18) { break 1; }
__storeI328($l11 + 126, 2);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l11 + 24) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l11 + 224) & 0xFFFFFFFF;
return;
} while (false);
F48::run(908251414, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(908251414, 64);
throw new \RuntimeException('wasm trap: unreachable');
}
}
