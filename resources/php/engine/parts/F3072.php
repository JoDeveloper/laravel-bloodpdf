<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3072 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$t0 = __loadI32($l0 + 80);
$t1 = __loadI64($l0 + 88);
$t2 = __loadI64($l0 + 96);
F3131::run($t0, $t1, $t2);
F1909::run(($l0 + 104) & 0xFFFFFFFF);
$t3 = __loadI32($l0 + 128);
$t4 = __loadI64($l0 + 136);
$t5 = __loadI64($l0 + 144);
F2521::run($t3, $t4, $t5);
do {
$t6 = __loadI64($l0 + 168);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$t8 = __loadI6432U($l0 + 152);
F85::run($t8);
} while (false);
$t9 = __loadI32($l0 + 176);
$t10 = __loadI64($l0 + 184);
$t11 = __loadI64($l0 + 192);
F663::run($t9, $t10, $t11);
F2151::run($l0);
}
}
