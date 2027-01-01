<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1936 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if ((!(($l5 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B5; }
$l3 = 0;
$l5 = 1;
goto B4;
B5:
F2639::run($l4, $l1, $l3, $l5, $l2);
$t3 = namespace\__loadI64($l4 + 8);
$l1 = (int)(((namespace\__loadI64($l4)) === 0));
$l3 = ($l1) ? 0 : $t3;
$l5 = $l1;
B4:
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
