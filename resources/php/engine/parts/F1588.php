<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1588 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 <= 15);
if ($t0) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 2;
} while (false);
F687::run(($l3 + 104) & 0xFFFFFFFF, $l1, 44);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = ($l3 + 24) & 0xFFFFFFFF;
$l5 = 0;
$l6 = 0;
$t1 = __loadI64($l3 + 120);
$l7 = $t1;
$t2 = __loadI64($l3 + 112);
$l8 = $t2;
$t3 = __loadI32($l3 + 104);
$l9 = $t3;
$l10 = 0;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t4 = ($l8 === $l6);
if ($t4) { break 1; }
F1266::run(($l3 + 16) & 0xFFFFFFFF, $l2, $l1);
$t5 = __loadI328U($l3 + 16);
$t6 = ($t5 === 0);
if ($t6) { break 3; }
$t7 = __loadI328U($l3 + 100);
$t8 = $t7;
if ($t8) { break 2; }
do {
$t9 = __ltu64($l10, $l11);
if ($t9) { break 1; }
$t10 = ($l10 === -1);
if ($t10) { break 6; }
F68::run($l3, $l5, $l10, $l11, 80, 1233380763);
$t11 = __loadI32($l3);
$l5 = $t11;
$t12 = __loadI64($l3 + 8);
$l11 = $t12;
} while (false);
$l6 = __add64($l6, 1);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l10 & 0xFFFFFFFF)), 80))) & 0xFFFFFFFF, $l4, 80);
$l10 = __add64($l10, 1);
continue 6;
} while (false);
F69::run($l9, $l8, $l7);
__storeI64($l0 + 16, $l11);
__storeI64($l0 + 8, $l10);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
break 6;
} while (false);
F1589::run($l4);
} while (false);
$l6 = __add64($l6, 1);
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
break;
}
F44::run(616690381, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
}
}
