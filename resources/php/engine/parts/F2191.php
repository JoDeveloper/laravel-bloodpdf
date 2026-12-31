<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2191 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$t0 = __loadI32($l0);
$t1 = __loadI32($l1);
$t2 = ($t0 + $l4) & 0xFFFFFFFF;
$l4 = $t1;
$l6 = ($t2 + $l4) & 0xFFFFFFFF;
$t3 = __loadI32($l2);
$t4 = __loadI32($l3);
$t5 = ($l6 + $l5) & 0xFFFFFFFF;
$l5 = __rotl32(($t4 ^ $l6), 16);
$l6 = ($t3 + $l5) & 0xFFFFFFFF;
$l4 = __rotl32(($l6 ^ $l4), 20);
$l7 = ($t5 + $l4) & 0xFFFFFFFF;
__storeI32($l0, $l7);
$l0 = __rotl32(($l7 ^ $l5), 24);
__storeI32($l3, $l0);
$l0 = ($l0 + $l6) & 0xFFFFFFFF;
__storeI32($l2, $l0);
__storeI32($l1, __rotl32(($l0 ^ $l4), 25));
}
}
