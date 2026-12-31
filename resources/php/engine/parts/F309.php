<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F309 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F120::run($l2, $l1);
$t0 = __loadI32($l2);
$t1 = __loadI64($l2 + 8);
F1829::run($l0, $t0, $t1);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
}
}
