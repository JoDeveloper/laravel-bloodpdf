<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2130 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
__storeI328($l0 + 32, 1);
$t0 = __loadI328U($l1 + 3);
__storeF64($l0 + 24, __fdiv(((float)$t0), (255.0)));
$t1 = __loadI328U($l1 + 2);
__storeF64($l0 + 16, __fdiv(((float)$t1), (255.0)));
$t2 = __loadI328U($l1 + 1);
__storeF64($l0 + 8, __fdiv(((float)$t2), (255.0)));
$t3 = __loadI328U($l1);
__storeF64($l0, __fdiv(((float)$t3), (255.0)));
}
}
