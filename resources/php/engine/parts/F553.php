<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F553 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = ((((1 << (($l1 & 255) & 31)) & 0xFFFFFFFF) & 122) === 0);
if ($t0) { break 1; }
$t1 = __loadI328U($l0 + 5205);
$t2 = $t1;
if ($t2) { break 1; }
F388::run($l0);
__storeI328($l0 + 5206, 1);
} while (false);
}
}
