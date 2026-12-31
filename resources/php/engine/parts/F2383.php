<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2383 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = __loadI64($l1 + 8);
$l2 = $t0;
$t1 = __loadI32($l1);
$l3 = $t1;
$t2 = __loadI64($l1 + 16);
$l4 = $t2;
__storeI32($l0 + 4, 0);
__storeI64($l0 + 16, (($l4 === 0)) ? 0 : -5764607523034234880);
$l5 = (int)(($l4 < -6917529027641081856));
__storeI32($l0, ($l5) ? $l1 : $l3);
__storeI64($l0 + 8, ($l5) ? ((__shru64($l4, 56)) & 31) : $l2);
}
}
