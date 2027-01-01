<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2590 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F2591::run($l2, $l0, $l1);
$t0 = __loadI64($l2);
$l1 = $t0;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return (int)(($l1 === 0));
}
}
