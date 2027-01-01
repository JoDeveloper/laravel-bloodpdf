<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F648 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l1);
$t1 = __loadI64($l1 + 16);
$l3 = $t1;
$l4 = (int)(($l3 < -6917529027641081856));
$t2 = __loadI64($l1 + 8);
F2657::run($l2, ($l4) ? $l1 : $t0, ($l4) ? ((__shru64($l3, 56)) & 31) : $t2);
$t3 = __loadI64($l2);
$l3 = $t3;
$t4 = __loadI64($l2 + 8);
__storeI64($l0 + 8, $t4);
__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
