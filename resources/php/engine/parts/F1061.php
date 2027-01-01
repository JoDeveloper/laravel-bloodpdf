<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1061 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, 41);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, 1069684);
$t0 = F63::run(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = $t0;
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return (($l0 < 3)) ? $l0 : 3;
}
}
