<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1378 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI328U($l3);
$t1 = ($t0 === 1);
if ($t1) { break 1; }
$l5 = 0.0;
$l6 = 1.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 1.0;
break 2;
} while (false);
$t2 = __loadF64($l3 + 48);
$l9 = $t2;
$t3 = __loadF64($l3 + 40);
$l8 = $t3;
$t4 = __loadF64($l3 + 24);
$l7 = $t4;
$t5 = __loadF64($l3 + 16);
$l5 = $t5;
$t6 = __loadF64($l3 + 32);
$l6 = $t6;
$t7 = __loadF64($l3 + 8);
$l10 = $t7;
} while (false);
__storeF64($l4 + 40, $l8);
__storeF64($l4 + 16, $l5);
__storeF64($l4 + 32, $l6);
__storeF64($l4 + 8, $l10);
__storeF64($l4 + 48, $l9);
__storeF64($l4 + 24, $l7);
F1389::run(($l4 + 80) & 0xFFFFFFFF, $l1, ($l4 + 8) & 0xFFFFFFFF);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, 0);
F848::run(($l4 + 56) & 0xFFFFFFFF, 1220352, $l2);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1060547, 10);
F1428::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 80) & 0xFFFFFFFF);
F98::run(($l4 + 56) & 0xFFFFFFFF, 1067924, 4);
$t8 = F847::run($l0, ($l4 + 56) & 0xFFFFFFFF);
$l3 = $t8;
$t9 = __loadI32($l1 + 152);
$l2 = $t9;
$t10 = F74::run(($l1 + 144) & 0xFFFFFFFF, 4, 77876215);
__storeI32($t10, $l3);
$__bloodpdfEngineG0 = ($l4 + 128) & 0xFFFFFFFF;
return $l2;
}
}
