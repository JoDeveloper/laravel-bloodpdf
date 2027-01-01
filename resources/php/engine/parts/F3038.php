<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3038 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32((($l0 + 32) & 0xFFFFFFFF));
$t1 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t2 = __loadI64((($l0 + 48) & 0xFFFFFFFF));
F476::run($t0, $t1, $t2);
F3070::run(($l0 + 104) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 128);
$t4 = __loadI64($l0 + 136);
$t5 = __loadI64($l0 + 144);
F1674::run($t3, $t4, $t5);
$t6 = __loadI32($l0 + 152);
$t7 = __loadI64($l0 + 160);
$t8 = __loadI64($l0 + 168);
F1674::run($t6, $t7, $t8);
}
}
