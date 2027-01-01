<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1591 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U(((($l1 & 15) + 1244352) & 0xFFFFFFFF));
__storeI328($l2 + 15, $t0);
$t1 = __loadI328U((((($l1 >> (4 & 31)) & 15) + 1244352) & 0xFFFFFFFF));
__storeI328($l2 + 14, $t1);
$t2 = __loadI328U((((($l1 >> (8 & 31)) & 15) + 1244352) & 0xFFFFFFFF));
__storeI328($l2 + 13, $t2);
$t3 = __loadI328U((((($l1 & 61440) >> (12 & 31)) + 1244352) & 0xFFFFFFFF));
__storeI328($l2 + 12, $t3);
F214::run($l0, ($l2 + 12) & 0xFFFFFFFF, 4);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
