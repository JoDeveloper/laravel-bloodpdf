<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F519 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l1 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
do {
$t0 = __loadI64($l0 + 88);
$l2 = $t0;
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$l3 = ($l0 + 344) & 0xFFFFFFFF;
$l4 = ($l0 + 240) & 0xFFFFFFFF;
$t2 = __loadI64($l0 + 464);
$l5 = $t2;
__storeI64($l0 + 88, 0);
$t3 = __loadI32($l0 + 80);
$l6 = $t3;
__storeI64($l0 + 80, 0);
$t4 = __loadI64($l0 + 96);
$l7 = $t4;
__storeI64($l0 + 96, 0);
$l8 = $l2;
$l9 = $l6;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 0);
if ($t5) { break 2; }
$t6 = __loadI64($l9 + 24);
__storeI64($l1 + 80, $t6);
$t7 = __loadI64($l9 + 16);
__storeI64($l1 + 72, $t7);
$t8 = __loadI64($l9 + 8);
__storeI64($l1 + 64, $t8);
$t9 = __loadI64($l9);
__storeI64($l1 + 56, $t9);
do {
$t10 = ($l7 !== 0);
if ($t10) { break 1; }
F663::run(($l1 + 56) & 0xFFFFFFFF);
} while (false);
$t11 = __loadI32($l1 + 80);
$l10 = $t11;
$l11 = $l10;
F528::run($l3, $l11);
$t12 = __loadI64($l0 + 264);
$l12 = __add64($l5, $t12);
$t13 = __ltu64($l12, $l5);
if ($t13) { break 4; }
$t14 = __loadI64($l0 + 352);
$l13 = $t14;
$t15 = !__ltu64($l11, $l13);
if ($t15) { break 5; }
$t16 = __loadI32($l0 + 344);
$l14 = $t16;
do {
$t17 = __loadI64($l0 + 360);
$t18 = ($t17 !== 0);
if ($t18) { break 1; }
__storeI64($l1 + 88, 0);
__storeI64($l1 + 104, 0);
__storeI64($l1 + 96, $l13);
__storeI32($l1 + 88, $l14);
F529::run(($l1 + 88) & 0xFFFFFFFF, $l13, $l13, 110145545);
$t19 = __loadI32($l1 + 88);
$l14 = $t19;
__storeI32($l3, $l14);
$t20 = __loadI64($l1 + 96);
__storeI64($l3 + 8, $t20);
$t21 = __loadI64($l1 + 104);
__storeI64($l3 + 16, $t21);
} while (false);
__storeI64((($l14 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l12);
F93::run($l4, $l11);
__storeI64($l1 + 48, 0);
__storeI64($l1 + 40, 7);
__storeI32($l1 + 36, 0);
__storeI32($l1 + 32, 306854);
F89::run($l4, ($l1 + 32) & 0xFFFFFFFF);
$t22 = __loadI32($l1 + 56);
$t23 = __loadI64($l1 + 64);
$l11 = $t23;
F90::run($l4, (($l11 === 0)) ? 437376 : $t22, $l11);
F118::run(($l1 + 56) & 0xFFFFFFFF);
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 8);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, 306845);
F89::run($l4, ($l1 + 8) & 0xFFFFFFFF);
$l8 = __add64($l8, -1);
$l9 = ($l9 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t24 = __loadI64(0 + 437080);
$l8 = $t24;
$l11 = $l8 & 4294967295;
__storeI64(0 + 437080, ((($l11 === 4294967295)) ? 4294967295 : (__add64($l11, 1))) | ($l8 & -4294967296));
F664::run($l6, ($l6) ? ((($l7 === 0)) ? $l2 : 0) : $l2, $l7);
__storeI6432(0 + 437080, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l1 + 112) & 0xFFFFFFFF;
return;
} while (false);
F38::run(55072772, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(55072772, 22);
throw new \RuntimeException('wasm trap: unreachable');
}
}
