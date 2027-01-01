<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F306 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__fill($__bloodpdfEngineM, $l3, 0, 72);
__storeI64($l3 + 72, 1);
F2096::run($l0, $l1, $l2, 1, $l3);
F2151::run($l3);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
}
}
