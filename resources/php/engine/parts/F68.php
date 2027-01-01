<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F68 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
if ($l0 >= 0 && $l0 <= $__bloodpdfEngineN - 24 && $l1 >= 0 && $l1 <= 0x7FFFFFFF) {
    [, $ptr, $len, $cap] = \unpack('P3', $__bloodpdfEngineM, $l0);
    if ($len >= 0 && $len < $cap && $cap <= 0xFFFFFFFF) {
        __storeI32($l0 + 8, $len + 1);
        return (($ptr & 0xFFFFFFFF) + $len * $l1) & 0xFFFFFFFF;
    }
}
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI32($l0);
$l4 = $t0;
do {
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$t2 = __loadI64($l0 + 16);
$l6 = $t2;
$t3 = __ltu64($l5, $l6);
if ($t3) { break 1; }
F69::run($l3, $l4, $l5, $l6, $l1, $l2);
$t4 = __loadI32($l3);
$l4 = $t4;
$t5 = __loadI64($l3 + 8);
$l2 = $t5;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l2);
__storeI32($l0, $l4);
} while (false);
__storeI64($l0 + 8, __add64($l5, 1));
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return ($l4 + (((__mul64($l5, $l1)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
}
}
