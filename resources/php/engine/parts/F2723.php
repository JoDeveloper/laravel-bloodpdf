<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2723 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64((((((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1276888) & 0xFFFFFFFF));
F20::run($l2, __sub64($t0, (((int)(__ltu64((__add64($l1, -398)), -56))))), 0, $l0, 0);
$t1 = __loadI64($l2 + 8);
$l1 = $t1;
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}
}
