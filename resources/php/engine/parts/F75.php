<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F75 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = $l4 & (__sub64(0, $l4));
$l7 = (__ltu64(16, $l7)) ? $l7 : 16;
F2558::run($l6, $l1, $l2, $l3, $l4, (__ltu64($l7, 64)) ? $l7 : 64, $l5);
$t0 = __loadI64($l6);
$l4 = $t0;
$t1 = __loadI64($l6 + 8);
__storeI64($l0 + 8, $t1);
__storeI64($l0, $l4);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
