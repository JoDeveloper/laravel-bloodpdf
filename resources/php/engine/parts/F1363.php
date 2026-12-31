<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1363 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, 3);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, 262230);
$t0 = F1219::run($l0, $l1, ($l2 + 8) & 0xFFFFFFFF);
$l1 = $t0;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return ($l1 & 1) ? 262230 : 301520;
}
}
