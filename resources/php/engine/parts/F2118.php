<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2118 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
F20::run($l1, $l0, 0, 10, 0);
$t0 = __loadI64($l1);
$l2 = $t0;
$t1 = __loadI64($l1 + 8);
$l3 = $t1;
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
return (($l0 === 4611686018427387904)) ? 2 : (__add64($l3, (((int)(__ltu64(9223372036854775801, $l2))))));
}
}
