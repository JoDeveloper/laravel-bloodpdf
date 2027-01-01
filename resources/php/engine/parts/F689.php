<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F689 {
public static function run($l0, $l1) {
global $__bloodpdfEngineG0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = namespace\__loadI32($l1);
$l3 = (namespace\__loadI64($l1 + 16));
$l4 = (int)(($l3 < -6917529027641081856));
$t2 = namespace\__loadI64($l1 + 8);
F2672::run($l2, ($l4) ? $l1 : $t0, ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t2);
$l3 = (namespace\__loadI64($l2));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 8)));
namespace\__storeI64($l0, $l3);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
