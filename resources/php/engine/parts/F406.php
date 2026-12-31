<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F406 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l1 = ($__bloodpdfEngineG0 - 6192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__fill($__bloodpdfEngineM, ($l1 + 5880) & 0xFFFFFFFF, 0, 304);
__storeI32($l1 + 6184, 1);
F181::run(($l1 + 8) & 0xFFFFFFFF);
$t0 = F168::run(($l1 + 5880) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
F181::run(($l1 + 2944) & 0xFFFFFFFF);
__storeI328($l1 + 5795, 0);
$t1 = F168::run(($l1 + 5880) & 0xFFFFFFFF, ($l1 + 2944) & 0xFFFFFFFF);
__storeI32($l1 + 6184, $t1);
__copy($__bloodpdfEngineM, $l0, ($l1 + 5880) & 0xFFFFFFFF, 312);
$__bloodpdfEngineG0 = ($l1 + 6192) & 0xFFFFFFFF;
}
}
