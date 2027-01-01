<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2152 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2643::run($l4, $l2, $l3);
$t0 = namespace\__loadI64($l4);
$t1 = namespace\__loadI64($l4 + 8);
F2154::run($l0, $l1, $t0, $t1);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
}
}
