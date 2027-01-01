<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1181 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 9392) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F500::run(($l2 + 6264) & 0xFFFFFFFF, $l0, $l1);
F966::run(($l2 + 3136) & 0xFFFFFFFF, ($l2 + 6264) & 0xFFFFFFFF);
__storeI328($l2 + 6171, 0);
$t0 = F1976::run(($l2 + 6264) & 0xFFFFFFFF, $l1, ($l2 + 3136) & 0xFFFFFFFF);
$l1 = $t0;
F807::run(($l2 + 6264) & 0xFFFFFFFF);
__storeI32($l2 + 6124, $l1);
__copy($__bloodpdfEngineM, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 3136) & 0xFFFFFFFF, 3128);
$t1 = F139::run($l0, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t1;
$__bloodpdfEngineG0 = ($l2 + 9392) & 0xFFFFFFFF;
return $l1;
}
}
