<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1657 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadI32($l0);
$l8 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l9 = $t1;
$t2 = __loadI64($l0 + 16);
$l10 = $t2;
$t3 = __ltu64($l9, $l10);
if ($t3) { break 1; }
F68::run($l7, $l8, $l9, $l10, 584, 1183696977);
$t4 = __loadI32($l7);
$l8 = $t4;
$t5 = __loadI64($l7 + 8);
$l10 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l10);
__storeI32($l0, $l8);
} while (false);
__storeI64($l0 + 8, __add64($l9, 1));
$l0 = ($l8 + (__mul32((($l9 & 0xFFFFFFFF)), 584))) & 0xFFFFFFFF;
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI64($l0 + 88, 0);
__storeF64($l0 + 64, $l5);
__storeF64($l0 + 56, $l5);
__storeF64($l0 + 48, $l5);
__storeF64($l0 + 40, $l5);
__storeF64($l0 + 32, $l4);
__storeF64($l0 + 24, $l3);
__storeF64($l0 + 16, $l2);
__storeF64($l0 + 8, $l1);
__storeI328($l0, 16);
__storeI64($l0 + 96, 0);
__storeI328($l0 + 120, 2);
__storeI64($l0 + 112, 4604930618986332160);
__storeI32($l0 + 104, $l6);
$__bloodpdfEngineG0 = ($l7 + 16) & 0xFFFFFFFF;
}
}
