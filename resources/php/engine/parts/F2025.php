<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2025 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
__storeI64($l2 + 24, 8);
__storeI64($l2 + 16, 312);
__storeI64($l2 + 8, $l1);
__storeI64($l2, 4777280506599853908);
$t0 = F20::run(($l0 & 0xFFFFFFFF), $l2, 32);
$l3 = $t0;
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return (int)(($l3 === 0));
}
}
