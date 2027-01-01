<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2148 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2635::run($l4, $l2);
$t0 = namespace\__loadI64($l4);
$t1 = namespace\__loadI64($l4 + 8);
$t2 = namespace\__loadI64($l4 + 16);
$l2 = (namespace\__loadI64($l4 + 24));
F2153::run($l4, $t0, $t1, $t2, $l2, (\is_int($v64 = $l2 + $l3) ? $v64 : namespace\__add64($l2, $l3)), 3, 0);
$l2 = (namespace\__loadI64($l4));
$l5 = $l1 & 1;
$l3 = (namespace\__loadI64($l4 + 8));
$t6 = namespace\__loadI64($l4 + 16);
$t7 = ($l5) ? (($l2 << (8 & 63)) | 45) : $l2;
$t8 = ($l5) ? (($l3 << (8 & 63)) | ((($l2 >> 56) & 255))) : $l3;
$l2 = $t6;
$t9 = namespace\__loadI64($l4 + 24);
F2154::run($l0, $t7, $t8, ($l5) ? (($l2 << (8 & 63)) | ((($l3 >> 56) & 255))) : $l2, namespace\__add64($t9, ($l1 & 1)));
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
