<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2023 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l6 = $l6 & 1;
$l10 = ($l6) ? $l5 : $l2;
$l11 = ($l6) ? 1 : $l4;
F2227::run($l9, (($l5 === 0)) ? ((($l11 === 0)) ? ((__ltu64(1, $l10)) ? $l10 : 1) : 1) : $l5, $l11);
$t0 = __loadI64($l9 + 8);
$l5 = $t0;
$t1 = F2005::run($l1, $l3, __mul64((($l6) ? 1 : $l2), $l4), $l5, $l11, $l7, $l8);
$l2 = $t1;
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, (__ltu64($l10, $l5)) ? $l10 : $l5);
__storeI64($l0, $l2);
$__bloodpdfEngineG0 = ($l9 + 16) & 0xFFFFFFFF;
}
}
