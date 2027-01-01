<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2659 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F2662::run($l3, $l0, $l1, $l2);
$t0 = __loadI64($l3);
$l2 = $t0;
$t1 = __loadI64($l3 + 8);
$l1 = $t1;
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return (($l2 === 0)) ? $l1 : 0;
}
}
