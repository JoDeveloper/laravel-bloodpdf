<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F535 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$t0 = __loadI64($l0 + 464);
$l6 = $t0;
$l7 = ($l0 + 344) & 0xFFFFFFFF;
$l8 = $l1;
F528::run($l7, $l8);
do {
do {
$t1 = __loadI64($l0 + 264);
$l9 = __add64($l6, $t1);
$t2 = __ltu64($l9, $l6);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 352);
$l6 = $t3;
$t4 = !__ltu64($l8, $l6);
if ($t4) { break 2; }
$l10 = ($l0 + 240) & 0xFFFFFFFF;
$t5 = __loadI32($l0 + 344);
$l11 = $t5;
do {
$t6 = __loadI64($l0 + 360);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l5 + 120, 0);
__storeI64($l5 + 136, 0);
__storeI64($l5 + 128, $l6);
__storeI32($l5 + 120, $l11);
F529::run(($l5 + 120) & 0xFFFFFFFF, $l6, $l6, 3716112065);
$t8 = __loadI32($l5 + 120);
$l11 = $t8;
__storeI32($l7, $l11);
$t9 = __loadI64($l5 + 128);
__storeI64($l7 + 8, $t9);
$t10 = __loadI64($l5 + 136);
__storeI64($l7 + 16, $t10);
} while (false);
__storeI64((($l11 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
F93::run($l10, $l8);
__storeI64($l5 + 112, 0);
__storeI64($l5 + 104, 9);
__storeI32($l5 + 100, 0);
__storeI32($l5 + 96, 278834);
F89::run($l10, ($l5 + 96) & 0xFFFFFFFF);
do {
$t11 = (($l4 & 1) === 0);
if ($t11) { break 1; }
__storeI64($l5 + 88, 0);
__storeI64($l5 + 80, 21);
__storeI32($l5 + 76, 0);
__storeI32($l5 + 72, 271300);
F89::run($l10, ($l5 + 72) & 0xFFFFFFFF);
} while (false);
__storeI64($l5 + 64, 0);
__storeI64($l5 + 56, 9);
__storeI32($l5 + 52, 0);
__storeI32($l5 + 48, 305091);
F89::run($l10, ($l5 + 48) & 0xFFFFFFFF);
F93::run($l10, $l3);
__storeI64($l5 + 40, 0);
__storeI64($l5 + 32, 11);
__storeI32($l5 + 28, 0);
__storeI32($l5 + 24, 306788);
F89::run($l10, ($l5 + 24) & 0xFFFFFFFF);
F90::run($l10, $l2, $l3);
__storeI64($l5 + 16, 0);
__storeI64($l5 + 8, 18);
__storeI32($l5 + 4, 0);
__storeI32($l5, 306813);
F89::run($l10, $l5);
$__bloodpdfEngineG0 = ($l5 + 144) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1858056032, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1858056032, 7);
throw new \RuntimeException('wasm trap: unreachable');
}
}
