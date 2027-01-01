<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1792 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
do {
$t0 = __loadI328U($l0);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI32((($l0 + 40) & 0xFFFFFFFF));
$t3 = __loadI64((($l0 + 48) & 0xFFFFFFFF));
$t4 = __loadI64((($l0 + 56) & 0xFFFFFFFF));
F476::run($t2, $t3, $t4);
F3070::run(($l0 + 120) & 0xFFFFFFFF);
$t5 = __loadI32($l0 + 144);
$t6 = __loadI64($l0 + 152);
$t7 = __loadI64($l0 + 160);
F1674::run($t5, $t6, $t7);
$t8 = __loadI32($l0 + 168);
$t9 = __loadI64($l0 + 176);
$t10 = __loadI64($l0 + 184);
F1674::run($t8, $t9, $t10);
} while (false);
}
}
