<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F783 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
$l4 = 0;
do {
$t0 = __loadI64($l1 + 8);
$l5 = $t0;
$t1 = ($l5 === 0);
if ($t1) { break 1; }
F138::run(($l2 + 16) & 0xFFFFFFFF, 0, 0, 0, 112, $l5, 0, 1787710321);
$t2 = __loadI32($l2 + 16);
$l3 = $t2;
$t3 = __loadI64($l2 + 32);
$l4 = $t3;
} while (false);
$t4 = __loadI64($l1 + 16);
$l6 = $t4;
$l7 = 8;
$t5 = __loadI32($l1);
$l8 = $t5;
$l1 = $l8;
$l9 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l5 === $l9);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, ($l2 + 40) & 0xFFFFFFFF, $l1, 104);
do {
$t7 = ($l6 !== 0);
if ($t7) { break 1; }
F140::run(($l2 + 40) & 0xFFFFFFFF);
} while (false);
do {
$t8 = __ltu64($l9, $l4);
if ($t8) { break 1; }
$t9 = ($l9 === -1);
if ($t9) { break 4; }
F68::run($l2, $l3, $l9, $l4, 112, 1787710321);
$t10 = __loadI32($l2);
$l3 = $t10;
$t11 = __loadI64($l2 + 8);
$l4 = $t11;
} while (false);
$l10 = ($l3 + $l7) & 0xFFFFFFFF;
__storeI328((($l10 + 4294967288) & 0xFFFFFFFF), 1);
__copy($__bloodpdfEngineM, $l10, ($l2 + 40) & 0xFFFFFFFF, 104);
$l9 = __add64($l9, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l7 = ($l7 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI64(0 + 437080);
$l9 = $t12;
$l11 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l9 & -4294967296));
F142::run($l8, ($l8) ? ((($l6 === 0)) ? $l5 : 0) : $l5, $l6);
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l5);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l3);
__storeI6432(0 + 437080, $l9);
$__bloodpdfEngineG0 = ($l2 + 144) & 0xFFFFFFFF;
return;
} while (false);
F44::run(893855160, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
