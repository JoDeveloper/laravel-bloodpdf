<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1755 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI328U(((($l1 & 15) + 1244096) & 0xFFFFFFFF));
__storeI328($l2 + 15, $t0);
$t1 = __loadI328U((((($l1 & 240) >> (4 & 31)) + 1244096) & 0xFFFFFFFF));
__storeI328($l2 + 14, $t1);
F214::run($l0, ($l2 + 14) & 0xFFFFFFFF, 2);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
