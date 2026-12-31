<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1951 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2088::run($l4, $l2);
$t0 = __loadI64($l4);
$t1 = __loadI64($l4 + 8);
$t2 = __loadI64($l4 + 16);
$t3 = __loadI64($l4 + 24);
$l2 = $t3;
F1954::run($l4, $t0, $t1, $t2, $l2, __add64($l2, $l3), 3, 0);
$t4 = __loadI64($l4);
$l2 = $t4;
$l5 = $l1 & 1;
$t5 = __loadI64($l4 + 8);
$l3 = $t5;
$t6 = __loadI64($l4 + 16);
$t7 = ($l5) ? (($l2 << (8 & 63)) | 45) : $l2;
$t8 = ($l5) ? (($l3 << (8 & 63)) | (__shru64($l2, 56))) : $l3;
$l2 = $t6;
$t9 = __loadI64($l4 + 24);
F1347::run($l0, $t7, $t8, ($l5) ? (($l2 << (8 & 63)) | (__shru64($l3, 56))) : $l2, __add64($t9, ($l1 & 1)));
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
}
}
